
@extends('layouts.app')

@section('title', 'Issue Details | C-PIMS')

@section('content')
<style>
    .detail-page {
        max-width: 1100px;
        margin: 35px auto;
        padding: 0 20px;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .detail-header h1 {
        color: #173b57;
        font-size: 27px;
        margin-bottom: 7px;
    }

    .subtitle {
        color: #64748b;
        font-size: 14px;
    }

    .back-link {
        background: #edf2f7;
        color: #334155;
        padding: 11px 16px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .detail-box {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 11px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(23,59,87,.04);
    }

    .detail-box h2 {
        color: #173b57;
        font-size: 19px;
        margin: 0 0 20px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .detail-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .detail-value {
        color: #263238;
        font-weight: 600;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .description {
        color: #475569;
        line-height: 1.7;
        white-space: pre-line;
    }

    .badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .low { background: #dcfce7; color: #166534; }
    .medium { background: #fef3c7; color: #92400e; }
    .high { background: #ffedd5; color: #c2410c; }
    .critical { background: #fee2e2; color: #b91c1c; }

    .status {
        background: #dbeafe;
        color: #1e40af;
    }

    .task-status {
        background: #f1f5f9;
        color: #334155;
    }

    .success-message {
        background: #dcfce7;
        color: #166534;
        padding: 13px;
        border-radius: 8px;
        margin-bottom: 18px;
    }

    .error-message {
        background: #fef2f2;
        color: #991b1b;
        padding: 13px;
        border-radius: 8px;
        margin-bottom: 18px;
    }

    .related-item {
        padding: 15px 0;
        border-bottom: 1px solid #e5eaf0;
    }

    .related-item:last-child { border-bottom: 0; }

    .empty-text {
        color: #64748b;
        font-size: 14px;
    }

    .assign-btn, .comment-btn {
        display: inline-block;
        background: #173b57;
        color: white;
        padding: 10px 15px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        border: 0;
        cursor: pointer;
    }

    .assign-btn:hover, .comment-btn:hover {
        background: #287a70;
    }

    .comment-form textarea {
        width: 100%;
        min-height: 110px;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        box-sizing: border-box;
        resize: vertical;
        font-family: Arial, sans-serif;
        font-size: 14px;
    }

    .comment-form textarea:focus {
        outline: 2px solid #d5e9e5;
        border-color: #287a70;
    }

    .comment-form button { margin-top: 12px; }

    .activity-link {
        color: #176b66;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
    }

    .activity-link:hover { text-decoration: underline; }

    @media(max-width: 600px) {
        .detail-page { padding: 0 14px; }
        .detail-box { padding: 19px; }
        .detail-grid { grid-template-columns: 1fr; gap: 17px; }
        .detail-header h1 { font-size: 23px; }
    }
</style>

<div class="detail-page">

    <div class="detail-header">
        <div>
            <h1>Issue Details</h1>
            <p class="subtitle">Issue reference #{{ $issue->id }}</p>
        </div>

        <a href="{{ route('issues.index') }}" class="back-link">
            Back to Issues
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error-message">
            <strong>Please check the following:</strong>
            <ul style="margin:8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="detail-box">
        <h2>{{ $issue->title }}</h2>

        <div class="detail-grid">
            <div>
                <p class="detail-label">Project</p>
                <p class="detail-value">{{ $issue->project->project_name }}</p>
            </div>

            <div>
                <p class="detail-label">Reported By</p>
                <p class="detail-value">{{ $issue->reporter->name }}</p>
            </div>

            <div>
                <p class="detail-label">Severity</p>
                <span class="badge {{ $issue->severity }}">
                    {{ $issue->severity }}
                </span>
            </div>

            <div>
                <p class="detail-label">Current Status</p>
                <span class="badge status">
                    {{ str_replace('_', ' ', $issue->status) }}
                </span>
            </div>

            <div>
                <p class="detail-label">Location</p>
                <p class="detail-value">
                    {{ $issue->location_reference ?: 'Not specified' }}
                </p>
            </div>

            <div>
                <p class="detail-label">Date Reported</p>
                <p class="detail-value">
                    {{ $issue->created_at->format('d M Y, h:i A') }}
                </p>
            </div>
        </div>

        <hr style="border:0; border-top:1px solid #e5eaf0; margin:24px 0;">

        <p class="detail-label">Issue Description</p>
        <div class="description">{{ $issue->description }}</div>
    </div>

    <div class="detail-box">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
            <h2 style="margin-bottom:0;">Assigned Tasks</h2>

            @if(in_array(auth()->user()->role?->role_name, ['Administrator', 'Project Manager'])
                && ($issue->project->manager_id === auth()->id()
                    || auth()->user()->role?->role_name === 'Administrator'))
                <a href="{{ route('tasks.create', $issue) }}" class="assign-btn">
                    + Assign Task
                </a>
            @endif
        </div>

        @forelse($issue->tasks as $task)
            <div class="related-item">
                <strong style="color:#173b57;">
                    {{ $task->task_title }}
                </strong>

                <div class="detail-label" style="margin-top:8px;">
                    Contractor: {{ $task->assignee?->name ?? 'Not assigned' }}
                </div>

                <div style="margin-top:7px;">
                    <span class="badge task-status">
                        {{ str_replace('_', ' ', $task->status) }}
                    </span>
                </div>

                @if($task->deadline)
                    <p class="detail-label" style="margin-top:9px;">
                        Deadline:
                        {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                    </p>
                @endif

                @if($task->description)
                    <p style="margin-top:9px; color:#475569; line-height:1.6;">
                        {{ $task->description }}
                    </p>
                @endif
            </div>
        @empty
            <p class="empty-text" style="margin-top:18px;">
                No tasks have been assigned yet.
            </p>
        @endforelse
    </div>

    <div class="detail-box">
        <h2>Comments and Discussion</h2>

        @forelse($issue->comments as $comment)
            <div class="related-item">
                <strong style="color:#173b57;">
                    {{ $comment->user->name }}
                </strong>

                <p class="detail-label" style="margin-top:6px;">
                    {{ $comment->created_at->format('d M Y, h:i A') }}
                </p>

                <p style="margin-top:9px; color:#334155; white-space:pre-line; line-height:1.6;">
                    {{ $comment->comment_text }}
                </p>
            </div>
        @empty
            <p class="empty-text" style="margin-bottom:18px;">
                No comments have been added yet.
            </p>
        @endforelse

        <hr style="border:0; border-top:1px solid #e5eaf0; margin:22px 0;">

        <form class="comment-form"
              action="{{ route('comments.store', $issue) }}"
              method="POST">
            @csrf

            <label for="comment_text"
                   style="display:block; font-weight:600; color:#334155; margin-bottom:9px;">
                Add a Comment
            </label>

            <textarea
                name="comment_text"
                id="comment_text"
                maxlength="2000"
                placeholder="Write an update, question or response about this issue..."
                required
            >{{ old('comment_text') }}</textarea>

            <button type="submit" class="comment-btn">
                Post Comment
            </button>
        </form>
    </div>

    <div class="detail-box">
        <h2>System Activity</h2>

        <p class="empty-text" style="margin-bottom:14px;">
            View recorded issue reports, task assignments, progress updates and comments.
        </p>

        <a href="{{ route('activity-logs.index') }}" class="activity-link">
            View Activity History
        </a>
    </div>

</div>
@endsection
