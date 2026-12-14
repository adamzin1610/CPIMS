
@extends('layouts.app')

@section('title', 'Create Project | C-PIMS')

@section('content')
<style>
    .project-page {
        max-width: 850px;
        margin: 35px auto;
        padding: 0 20px;
    }

    .project-form {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 12px;
        padding: 32px;
        box-shadow: 0 4px 15px rgba(23,59,87,0.05);
    }

    .page-heading {
        color: #173b57;
        font-size: 26px;
        margin-bottom: 8px;
    }

    .page-description {
        color: #64748b;
        line-height: 1.6;
        margin-bottom: 28px;
    }

    .form-group {
        margin-bottom: 21px;
    }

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
        font-size: 14px;
        font-family: Arial, sans-serif;
        background: #fff;
    }

    .form-control:focus {
        outline: 2px solid #d5e9e5;
        border-color: #287a70;
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 28px;
    }

    .submit-button, .cancel-button {
        display: inline-block;
        padding: 12px 21px;
        border-radius: 7px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .submit-button {
        border: 0;
        background: #173b57;
        color: white;
    }

    .submit-button:hover {
        background: #287a70;
    }

    .cancel-button {
        background: #edf2f7;
        color: #334155;
    }

    .error-box {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 22px;
    }

    .validation-error {
        color: #dc2626;
        font-size: 13px;
        margin-top: 6px;
    }

    .required-note {
        color: #64748b;
        font-size: 12px;
        margin-top: 5px;
    }

    @media(max-width: 600px) {
        .project-form {
            padding: 23px 18px;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .page-heading {
            font-size: 23px;
        }
    }
</style>

<div class="project-page">
    <div class="project-form">
        <h1 class="page-heading">Create New Project</h1>

        <p class="page-description">
            Register a construction project by entering its basic information,
            location, schedule and current status.
        </p>

        @if($errors->any())
            <div class="error-box">
                <strong>Please correct the following errors:</strong>
                <ul style="margin:10px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('projects.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="project_name">Project Name *</label>
                <input
                    type="text"
                    id="project_name"
                    name="project_name"
                    class="form-control"
                    value="{{ old('project_name') }}"
                    placeholder="Example: Green Heights Residence"
                    required
                >
                @error('project_name')
                    <p class="validation-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Project Description</label>
                <textarea
                    id="description"
                    name="description"
                    class="form-control"
                    placeholder="Enter the project description and scope..."
                >{{ old('description') }}</textarea>
                @error('description')
                    <p class="validation-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="location">Project Location *</label>
                <input
                    type="text"
                    id="location"
                    name="location"
                    class="form-control"
                    value="{{ old('location') }}"
                    placeholder="Example: Kuala Lumpur"
                    required
                >
                @error('location')
                    <p class="validation-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="start_date">Start Date</label>
                    <input
                        type="date"
                        id="start_date"
                        name="start_date"
                        class="form-control"
                        value="{{ old('start_date') }}"
                    >
                    @error('start_date')
                        <p class="validation-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="end_date">End Date</label>
                    <input
                        type="date"
                        id="end_date"
                        name="end_date"
                        class="form-control"
                        value="{{ old('end_date') }}"
                    >
                    @error('end_date')
                        <p class="validation-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="status">Project Status *</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="planning" {{ old('status', 'planning') === 'planning' ? 'selected' : '' }}>
                        Planning
                    </option>
                    <option value="in_progress" {{ old('status') === 'in_progress' ? 'selected' : '' }}>
                        In Progress
                    </option>
                    <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>
                        Completed
                    </option>
                    <option value="on_hold" {{ old('status') === 'on_hold' ? 'selected' : '' }}>
                        On Hold
                    </option>
                </select>
                @error('status')
                    <p class="validation-error">{{ $message }}</p>
                @enderror
            </div>

            <p class="required-note">* Required fields</p>

            <div class="form-actions">
                <button type="submit" class="submit-button">
                    Save Project
                </button>

                <a href="{{ route('projects.index') }}" class="cancel-button">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
