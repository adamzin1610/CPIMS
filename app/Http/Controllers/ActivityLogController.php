<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Issue;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $user->loadMissing('role');

        $role = $user->role?->role_name;

        if ($role === 'Administrator') {
            $logs = ActivityLog::with('user')
                ->latest()
                ->paginate(20);

            return view('activity-logs.index', compact('logs'));
        }

        $issueIds = Issue::query()
            ->where(function ($query) use ($user) {
                $query->where('reported_by', $user->id)
                    ->orWhereHas('project', function ($projectQuery) use ($user) {
                        $projectQuery->where('manager_id', $user->id)
                            ->orWhereHas('members', function ($memberQuery) use ($user) {
                                $memberQuery->where('users.id', $user->id);
                            });
                    })
                    ->orWhereHas('tasks', function ($taskQuery) use ($user) {
                        $taskQuery->where('assigned_to', $user->id);
                    });
            })
            ->pluck('id');

        $taskIds = Task::whereIn('issue_id', $issueIds)
            ->pluck('id');

        $logs = ActivityLog::with('user')
            ->where(function ($query) use ($issueIds, $taskIds) {
                $query->where(function ($issueQuery) use ($issueIds) {
                    $issueQuery->where('entity_type', 'Issue')
                        ->whereIn('entity_id', $issueIds);
                })->orWhere(function ($taskQuery) use ($taskIds) {
                    $taskQuery->where('entity_type', 'Task')
                        ->whereIn('entity_id', $taskIds);
                });
            })
            ->latest()
            ->paginate(20);

        return view('activity-logs.index', compact('logs'));
    }
}
