<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Issue;
use App\Models\Task;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function projectQuery($user, string $role)
    {
        $query = Project::query();

        if ($role === 'Administrator') {
            return $query;
        }

        if ($role === 'Project Manager') {
            return $query->where(function ($q) use ($user) {
                $q->where('manager_id', $user->id)
                    ->orWhereHas('members', function ($memberQuery) use ($user) {
                        $memberQuery->where('users.id', $user->id);
                    });
            });
        }

        if ($role === 'Site Supervisor') {
            return $query->whereHas('members', function ($memberQuery) use ($user) {
                $memberQuery->where('users.id', $user->id);
            });
        }

        if ($role === 'Contractor') {
            return $query->whereHas('issues.tasks', function ($taskQuery) use ($user) {
                $taskQuery->where('assigned_to', $user->id);
            });
        }

        abort(403);
    }

    private function issueQuery($user, string $role, $projectIds)
    {
        $query = Issue::query();

        if ($role === 'Administrator') {
            return $query;
        }

        return $query->where(function ($q) use ($user, $projectIds) {
            if ($projectIds->isNotEmpty()) {
                $q->whereIn('project_id', $projectIds);
            }

            $q->orWhere('reported_by', $user->id)
                ->orWhereHas('tasks', function ($taskQuery) use ($user) {
                    $taskQuery->where('assigned_to', $user->id);
                });
        });
    }

    private function taskQuery($user, string $role, $issueIds)
    {
        $query = Task::query();

        if ($role === 'Administrator') {
            return $query;
        }

        return $query->where(function ($q) use ($user, $issueIds) {
            if ($issueIds->isNotEmpty()) {
                $q->whereIn('issue_id', $issueIds);
            }

            $q->orWhere('assigned_to', $user->id);
        });
    }

    private function getReportData($user)
    {
        $user->loadMissing('role');

        $role = $user->role?->role_name;

        if (!$role) {
            abort(403, 'Your account has no assigned role.');
        }

        $projects = $this->projectQuery($user, $role);
        $projectIds = (clone $projects)->pluck('id');

        $issues = $this->issueQuery($user, $role, $projectIds);
        $issueIds = (clone $issues)->pluck('id');

        $tasks = $this->taskQuery($user, $role, $issueIds);

        return [
            'projects' => $projects->with('manager')->latest()->get(),
            'issues' => $issues->with(['project', 'reporter'])->latest()->get(),
            'tasks' => $tasks->with(['issue.project', 'assignee'])->latest()->get(),
        ];
    }

    public function index(Request $request)
    {
        $data = $this->getReportData($request->user());

        return view('reports.index', $data);
    }

    public function export(Request $request)
    {
        $data = $this->getReportData($request->user());

        $fileName = 'cpims-report-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $file = fopen('php://output', 'w');

            // CSV heading
            fputcsv($file, [
                'Record Type',
                'Project',
                'Title',
                'Status',
                'Severity',
                'Assigned To / Reported By',
                'Last Updated',
            ]);

            foreach ($data['projects'] as $project) {
                fputcsv($file, [
                    'Project',
                    $project->project_name,
                    $project->description,
                    $project->status,
                    '',
                    $project->manager?->name ?? '',
                    $project->updated_at?->format('Y-m-d H:i:s'),
                ]);
            }

            foreach ($data['issues'] as $issue) {
                fputcsv($file, [
                    'Issue',
                    $issue->project?->project_name ?? '',
                    $issue->title,
                    $issue->status,
                    $issue->severity,
                    $issue->reporter?->name ?? '',
                    $issue->updated_at?->format('Y-m-d H:i:s'),
                ]);
            }

            foreach ($data['tasks'] as $task) {
                fputcsv($file, [
                    'Task',
                    $task->issue?->project?->project_name ?? '',
                    $task->task_title,
                    $task->status,
                    '',
                    $task->assignee?->name ?? '',
                    $task->updated_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
