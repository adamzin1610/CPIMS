<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Issue;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IssueController extends Controller
{
    private function canAccessIssue(Issue $issue): bool
    {
        $user = Auth::user();
        $user->loadMissing('role');

        if ($user->role?->role_name === 'Administrator') {
            return true;
        }

        if (
            $issue->project->manager_id === $user->id
            || $issue->reported_by === $user->id
        ) {
            return true;
        }

        if ($issue->project->members()
            ->where('users.id', $user->id)
            ->exists()) {
            return true;
        }

        return $issue->tasks()
            ->where('assigned_to', $user->id)
            ->exists();
    }

    public function index()
    {
        $user = Auth::user();
        $user->loadMissing('role');

        $query = Issue::with(['project', 'reporter'])->latest();

        if ($user->role?->role_name !== 'Administrator') {
            $query->where(function ($issueQuery) use ($user) {
                $issueQuery->where('reported_by', $user->id)
                    ->orWhereHas('project', function ($projectQuery) use ($user) {
                        $projectQuery->where('manager_id', $user->id)
                            ->orWhereHas('members', function ($memberQuery) use ($user) {
                                $memberQuery->where('users.id', $user->id);
                            });
                    })
                    ->orWhereHas('tasks', function ($taskQuery) use ($user) {
                        $taskQuery->where('assigned_to', $user->id);
                    });
            });
        }

        $issues = $query->paginate(10);

        return view('issues.index', compact('issues'));
    }

    public function create()
    {
        $user = Auth::user();
        $user->loadMissing('role');

        $projects = Project::query()
            ->when(
                $user->role?->role_name !== 'Administrator',
                function ($query) use ($user) {
                    $query->where('manager_id', $user->id)
                        ->orWhereHas('members', function ($memberQuery) use ($user) {
                            $memberQuery->where('users.id', $user->id);
                        });
                }
            )
            ->orderBy('project_name')
            ->get();

        return view('issues.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location_reference' => ['nullable', 'string', 'max:255'],
            'severity' => ['required', 'in:low,medium,high,critical'],
        ]);

        $user = Auth::user();
        $user->loadMissing('role');

        $project = Project::findOrFail($validated['project_id']);

        $hasAccess = $user->role?->role_name === 'Administrator'
            || $project->manager_id === $user->id
            || $project->members()
                ->where('users.id', $user->id)
                ->exists();

        abort_unless($hasAccess, 403);

        $validated['reported_by'] = $user->id;
        $validated['status'] = 'open';

        $issue = Issue::create($validated);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'issue_reported',
            'entity_type' => 'Issue',
            'entity_id' => $issue->id,
            'description' => 'Reported a new issue: ' . $issue->title,
            'metadata' => [
                'project_id' => $project->id,
                'severity' => $issue->severity,
            ],
        ]);

        return redirect()
            ->route('issues.show', $issue)
            ->with('success', 'Issue reported successfully.');
    }

    public function show(Issue $issue)
    {
        $issue->loadMissing('project');

        abort_unless($this->canAccessIssue($issue), 403);

        $issue->load([
            'project',
            'reporter',
            'tasks.assignee',
            'attachments',
            'comments.user',
        ]);

        return view('issues.show', compact('issue'));
    }
}
