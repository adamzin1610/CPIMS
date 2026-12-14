
@extends('layouts.app')

@section('title', 'Task Management | C-PIMS')

@section('content')

<style>
    .task-page { width:90%; max-width:1200px; margin:35px auto; }
    .task-header { margin-bottom:25px; }
    .task-header h1 { color:#173b57; font-size:27px; }
    .task-header p { color:#64748b; margin-top:7px; }
    .task-table-wrap { overflow-x:auto; background:white; border:1px solid #e5eaf0; border-radius:10px; box-shadow:0 3px 12px rgba(0,0,0,.04); }
    .task-table { width:100%; min-width:850px; border-collapse:collapse; }
    .task-table th, .task-table td { padding:15px; text-align:left; border-bottom:1px solid #e5eaf0; font-size:14px; }
    .task-table th { background:#f1f5f9; color:#173b57; }
    .task-table td { color:#475569; }
    .task-table tbody tr:hover { background:#f8fafc; }
    .task-table tr:last-child td { border-bottom:0; }
    .task-name { color:#173b57; font-weight:bold; }
    .task-description { font-size:12px; color:#64748b; margin-top:4px; }
    .task-badge { display:inline-block; padding:6px 10px; border-radius:20px; font-size:12px; font-weight:bold; text-transform:capitalize; }
    .pending { background:#f1f5f9; color:#475569; }
    .in_progress { background:#dbeafe; color:#1d4ed8; }
    .pending_verification { background:#fef3c7; color:#92400e; }
    .completed { background:#dcfce7; color:#166534; }
    .status-form { display:flex; gap:7px; align-items:center; }
    .status-form select { padding:8px; border:1px solid #cbd5e1; border-radius:6px; background:white; max-width:145px; }
    .status-form button { padding:8px 12px; background:#173b57; color:white; border:0; border-radius:6px; cursor:pointer; }
    .status-form button:hover { background:#287a70; }
    .success-message { background:#dcfce7; color:#166534; padding:13px 16px; border-radius:7px; margin-bottom:18px; }
    .error-message { background:#fee2e2; color:#b91c1c; padding:13px 16px; border-radius:7px; font-size:13px; margin-bottom:18px; }
    .empty-message { padding:40px 20px; text-align:center; color:#64748b; }
    .pagination { margin-top:20px; }
    .issue-link { color:#176b87; text-decoration:none; font-weight:bold; }
    .issue-link:hover { text-decoration:underline; }
    @media(max-width:600px) {
        .task-page { width:94%; margin:22px auto; }
        .task-header h1 { font-size:23px; }
    }
</style>

<div class="task-page">

    <div class="task-header">
        <h1>Task Management</h1>
        <p>Monitor assigned corrective tasks and construction work progress.</p>
    </div>

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error-message">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="task-table-wrap">

        <table class="task-table">
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Related Issue</th>
                    <th>Project</th>
                    <th>Assigned Contractor</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Update Progress</th>
                </tr>
            </thead>

            <tbody>
                @forelse($tasks as $task)
                    @php
                        $role = auth()->user()->role?->role_name;

                        $isAssignedContractor = $role === 'Contractor'
                            && $task->assigned_to === auth()->id();

                        $canManage = in_array($role, ['Administrator', 'Project Manager']);
                        $canVerify = $role === 'Site Supervisor';
                    @endphp

                    <tr>
                        <td>
                            <div class="task-name">{{ $task->task_title }}</div>

                            @if($task->description)
                                <div class="task-description">
                                    {{ \Illuminate\Support\Str::limit($task->description, 65) }}
                                </div>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('issues.show', $task->issue) }}" class="issue-link">
                                {{ $task->issue->title }}
                            </a>
                        </td>

                        <td>{{ $task->issue->project->project_name }}</td>

                        <td>{{ $task->assignee?->name ?? 'Not assigned' }}</td>

                        <td>
                            {{ $task->deadline
                                ? \Carbon\Carbon::parse($task->deadline)->format('d M Y')
                                : 'Not set' }}
                        </td>

                        <td>
                            <span class="task-badge {{ $task->status }}">
                                {{ str_replace('_', ' ', $task->status) }}
                            </span>
                        </td>

                        <td>
                            @if($isAssignedContractor || $canManage || $canVerify)

                                <form class="status-form"
                                      action="{{ route('tasks.updateStatus', $task) }}"
                                      method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <select name="status" required>
                                        @if($isAssignedContractor)
                                            <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>
                                                In Progress
                                            </option>

                                            <option value="pending_verification" {{ $task->status === 'pending_verification' ? 'selected' : '' }}>
                                                Pending Verification
                                            </option>
                                        @else
                                            <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>
                                                Pending
                                            </option>

                                            <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>
                                                In Progress
                                            </option>

                                            <option value="pending_verification" {{ $task->status === 'pending_verification' ? 'selected' : '' }}>
                                                Pending Verification
                                            </option>

                                            <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>
                                                Completed
                                            </option>
                                        @endif
                                    </select>

                                    <button type="submit">Save</button>
                                </form>

                            @else
                                <span style="color:#64748b;">View only</span>
                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="empty-message">
                            No tasks have been assigned yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <div class="pagination" style="margin-top:20px;">
        {{ $tasks->links() }}
    </div>

</div>

@endsection
