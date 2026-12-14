<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Issue;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    private function canManageProject(Issue $issue): bool
    {
        $user = Auth::user();
        $user->loadMissing('role');

        return $user->role?->role_name === 'Administrator'
            || $issue->project->manager_id === $user->id;
    }

    private function canViewIssue(Issue $issue): bool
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

        $query = Task::with([
            'issue.project',
            'assignee',
        ])->latest();

        if ($user->role?->role_name === 'Contractor') {
            $query->where('assigned_to', $user->id);
        } elseif ($user->role?->role_name !== 'Administrator') {
            $query->whereHas('issue.project', function ($projectQuery) use ($user) {
                $projectQuery->where('manager_id', $user->id)
                    ->orWhereHas('members', function ($memberQuery) use ($user) {
                        $memberQuery->where('users.id', $user->id);
                    });
            });
        }

        $tasks = $query->paginate(10);

        return view('tasks.index', compact('tasks'));
    }

    public function create(Issue $issue)
    {
        $issue->loadMissing('project');

        abort_unless($this->canManageProject($issue), 403);

        $contractors = User::whereHas('role', function ($query) {
            $query->where('role_name', 'Contractor');
        })->orderBy('name')->get();

        return view('tasks.create', compact('issue', 'contractors'));
    }

    public function store(Request $request, Issue $issue)
    {
        $issue->loadMissing('project');

        abort_unless($this->canManageProject($issue), 403);

        $validated = $request->validate([
            'task_title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assigned_to' => ['required', 'exists:users,id'],
            'deadline' => ['nullable', 'date'],
        ]);

        $contractor = User::with('role')->findOrFail($validated['assigned_to']);

        if ($contractor->role?->role_name !== 'Contractor') {
            return back()
                ->withErrors(['assigned_to' => 'Please select a contractor account.'])
                ->withInput();
        }

        $validated['issue_id'] = $issue->id;
        $validated['status'] = 'pending';

        $task = Task::create($validated);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'task_assigned',
            'entity_type' => 'Task',
            'entity_id' => $task->id,
            'description' => 'Assigned task "' . $task->task_title
                . '" to ' . $contractor->name,
            'metadata' => [
                'issue_id' => $issue->id,
                'assigned_to' => $contractor->id,
                'deadline' => $task->deadline?->format('Y-m-d'),
            ],
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task assigned successfully.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $task->loadMissing('issue.project');

        $user = Auth::user();
        $user->loadMissing('role');

        $role = $user->role?->role_name;

        $isAssignedContractor = $role === 'Contractor'
            && $task->assigned_to === $user->id;

        $canManage = $this->canManageProject($task->issue);

        $canVerify = $role === 'Site Supervisor'
            && $this->canViewIssue($task->issue);

        abort_unless(
            $isAssignedContractor || $canManage || $canVerify,
            403
        );

        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,in_progress,pending_verification,completed',
            ],
        ]);

        if ($isAssignedContractor && !in_array(
            $validated['status'],
            ['in_progress', 'pending_verification']
        )) {
            return back()->withErrors([
                'status' => 'Contractors can set tasks to In Progress or Pending Verification.',
            ]);
        }

        $oldStatus = $task->status;
        $newStatus = $validated['status'];

        $task->status = $newStatus;
        $task->completed_at = $newStatus === 'completed' ? now() : null;
        $task->save();

        if ($oldStatus !== $newStatus) {
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'task_status_updated',
                'entity_type' => 'Task',
                'entity_id' => $task->id,
                'description' => 'Changed task "' . $task->task_title
                    . '" from ' . str_replace('_', ' ', $oldStatus)
                    . ' to ' . str_replace('_', ' ', $newStatus),
                'metadata' => [
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'issue_id' => $task->issue_id,
                ],
            ]);
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task progress updated successfully.');
    }
}
