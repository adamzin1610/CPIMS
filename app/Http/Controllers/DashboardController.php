<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Issue;
use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin(Request $request)
    {
        return $this->showDashboard($request, 'Administrator');
    }

    public function manager(Request $request)
    {
        return $this->showDashboard($request, 'Project Manager');
    }

    public function supervisor(Request $request)
    {
        return $this->showDashboard($request, 'Site Supervisor');
    }

    public function contractor(Request $request)
    {
        return $this->showDashboard($request, 'Contractor');
    }

    private function showDashboard(Request $request, string $role)
    {
        $user = $request->user();

        $projects = $this->projectQuery($user, $role);
        $projectIds = (clone $projects)->pluck('id');

        $issues = $this->issueQuery($user, $role, $projectIds);
        $issueIds = (clone $issues)->pluck('id');

        $tasks = $this->taskQuery($user, $role, $issueIds);

        $totalProjects = (clone $projects)->count();
        $totalIssues = (clone $issues)->count();
        $totalTasks = (clone $tasks)->count();

        $openIssues = (clone $issues)
            ->whereNotIn('status', ['resolved', 'closed'])
            ->count();

        $completedTasks = (clone $tasks)
            ->where('status', 'completed')
            ->count();

        $issueStatusCounts = (clone $issues)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $taskStatusCounts = (clone $tasks)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentIssues = (clone $issues)
            ->with(['project', 'reporter'])
            ->latest()
            ->take(5)
            ->get();

        $recentTasks = (clone $tasks)
            ->with(['issue.project', 'assignee'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', [
            'role' => $role,
            'totalProjects' => $totalProjects,
            'totalIssues' => $totalIssues,
            'openIssues' => $openIssues,
            'totalTasks' => $totalTasks,
            'completedTasks' => $completedTasks,
            'recentIssues' => $recentIssues,
            'recentTasks' => $recentTasks,
            'issueChartLabels' => $issueStatusCounts->keys()->values(),
            'issueChartData' => $issueStatusCounts->values(),
            'taskChartLabels' => $taskStatusCounts->keys()->values(),
            'taskChartData' => $taskStatusCounts->values(),
        ]);
    }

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
}
