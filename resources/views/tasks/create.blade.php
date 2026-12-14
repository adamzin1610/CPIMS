
@extends('layouts.app')

@section('title', 'Assign New Task | C-PIMS')

@section('content')
<style>
    .task-page {
        max-width: 850px;
        margin: 35px auto;
        padding: 0 20px;
    }

    .task-form-box {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(23,59,87,.05);
    }

    .page-heading {
        color: #173b57;
        font-size: 26px;
        margin-bottom: 8px;
    }

    .page-description {
        color: #64748b;
        line-height: 1.6;
        margin-bottom: 23px;
    }

    .issue-info {
        background: #f3f7fa;
        border: 1px solid #dce6ed;
        padding: 17px;
        border-radius: 8px;
        margin-bottom: 25px;
        line-height: 1.8;
        color: #334155;
        font-size: 14px;
    }

    .issue-info strong { color: #173b57; }

    .form-group { margin-bottom: 21px; }

    .form-group label {
        display: block;
        color: #334155;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        box-sizing: border-box;
        padding: 12px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: white;
        font-size: 14px;
        font-family: Arial, sans-serif;
    }

    .form-control:focus {
        outline: 2px solid #d5e9e5;
        border-color: #287a70;
    }

    textarea.form-control {
        min-height: 115px;
        resize: vertical;
    }

    .error-message {
        color: #dc2626;
        font-size: 13px;
        margin-top: 6px;
    }

    .warning-box {
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
        padding: 15px;
        border-radius: 8px;
        line-height: 1.6;
    }

    .form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 27px;
    }

    .submit-btn, .cancel-btn {
        display: inline-block;
        padding: 12px 20px;
        border-radius: 7px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .submit-btn {
        background: #173b57;
        color: white;
        border: 0;
    }

    .submit-btn:hover { background: #287a70; }

    .cancel-btn {
        background: #edf2f7;
        color: #334155;
    }

    @media(max-width: 600px) {
        .task-form-box { padding: 22px 18px; }
        .page-heading { font-size: 23px; }
    }
</style>

<div class="task-page">
    <div class="task-form-box">
        <h1 class="page-heading">Assign New Task</h1>

        <p class="page-description">
            Create a corrective task and assign it to a contractor to resolve
            the reported construction issue.
        </p>

        <div class="issue-info">
            <strong>Related Issue:</strong> {{ $issue->title }}<br>
            <strong>Project:</strong> {{ $issue->project->project_name }}<br>
            <strong>Severity:</strong> {{ ucfirst($issue->severity) }}
        </div>

        @if($errors->any())
            <div class="warning-box" style="margin-bottom:20px;">
                <strong>Please correct the following errors:</strong>
                <ul style="margin:8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($contractors->isEmpty())
            <div class="warning-box">
                <strong>No contractors available.</strong><br>
                Please check that at least one user has the Contractor role
                before assigning this task.
            </div>
        @else
            <form action="{{ route('tasks.store', $issue) }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="task_title">Task Title *</label>

                    <input
                        type="text"
                        name="task_title"
                        id="task_title"
                        class="form-control"
                        value="{{ old('task_title') }}"
                        placeholder="Example: Repair wall cracks"
                        required
                    >

                    @error('task_title')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Task Description</label>

                    <textarea
                        name="description"
                        id="description"
                        class="form-control"
                        placeholder="Explain the corrective work required..."
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="assigned_to">Assign Contractor *</label>

                    <select
                        name="assigned_to"
                        id="assigned_to"
                        class="form-control"
                        required
                    >
                        <option value="">Select a contractor</option>

                        @foreach($contractors as $contractor)
                            <option
                                value="{{ $contractor->id }}"
                                {{ old('assigned_to') == $contractor->id ? 'selected' : '' }}
                            >
                                {{ $contractor->name }} ({{ $contractor->email }})
                            </option>
                        @endforeach
                    </select>

                    @error('assigned_to')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deadline">Deadline</label>

                    <input
                        type="date"
                        name="deadline"
                        id="deadline"
                        class="form-control"
                        value="{{ old('deadline') }}"
                        min="{{ now()->format('Y-m-d') }}"
                    >

                    @error('deadline')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="submit-btn">
                        Assign Task
                    </button>

                    <a href="{{ route('issues.show', $issue) }}" class="cancel-btn">
                        Cancel
                    </a>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
