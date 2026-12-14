
@extends('layouts.app')

@section('title', 'Report New Issue | C-PIMS')

@section('content')
<style>
    .issue-page {
        max-width: 850px;
        margin: 35px auto;
        padding: 0 20px;
    }

    .issue-form-box {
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
        margin-bottom: 27px;
    }

    .form-group { margin-bottom: 21px; }

    .form-group label {
        display: block;
        color: #334155;
        font-size: 14px;
        font-weight: 600;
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
        min-height: 130px;
        resize: vertical;
    }

    .error-message {
        color: #dc2626;
        font-size: 13px;
        margin-top: 6px;
    }

    .error-box {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 14px;
        border-radius: 8px;
        margin-bottom: 22px;
    }

    .no-project {
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
        padding: 16px;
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

    .required-note {
        color: #64748b;
        font-size: 12px;
    }

    @media(max-width: 600px) {
        .issue-form-box { padding: 22px 18px; }
        .page-heading { font-size: 23px; }
    }
</style>

<div class="issue-page">
    <div class="issue-form-box">
        <h1 class="page-heading">Report New Issue</h1>

        <p class="page-description">
            Record a construction defect or site issue so that it can be
            reviewed, assigned and monitored until resolution.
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

        @if($projects->isEmpty())
            <div class="no-project">
                <strong>No projects available.</strong><br>
                You do not have access to any projects. Please contact your
                administrator or project manager.
            </div>
        @else
            <form action="{{ route('issues.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="project_id">Project *</label>

                    <select name="project_id" id="project_id" class="form-control" required>
                        <option value="">Select a project</option>

                        @foreach($projects as $project)
                            <option value="{{ $project->id }}"
                                {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                {{ $project->project_name }}
                            </option>
                        @endforeach
                    </select>

                    @error('project_id')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="title">Issue Title *</label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        class="form-control"
                        value="{{ old('title') }}"
                        placeholder="Example: Wall cracks in Unit A-12"
                        required
                    >

                    @error('title')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Issue Description *</label>

                    <textarea
                        name="description"
                        id="description"
                        class="form-control"
                        placeholder="Describe the defect, its condition and any relevant details..."
                        required
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="location_reference">Location / Floor / Room</label>

                    <input
                        type="text"
                        name="location_reference"
                        id="location_reference"
                        class="form-control"
                        value="{{ old('location_reference') }}"
                        placeholder="Example: Level 3, Unit A-12"
                    >

                    @error('location_reference')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="severity">Severity *</label>

                    <select name="severity" id="severity" class="form-control" required>
                        <option value="low" {{ old('severity') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('severity', 'medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('severity') == 'high' ? 'selected' : '' }}>High</option>
                        <option value="critical" {{ old('severity') == 'critical' ? 'selected' : '' }}>Critical</option>
                    </select>

                    @error('severity')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <p class="required-note">* Required fields</p>

                <div class="form-actions">
                    <button type="submit" class="submit-btn">Submit Issue</button>

                    <a href="{{ route('issues.index') }}" class="cancel-btn">
                        Cancel
                    </a>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
