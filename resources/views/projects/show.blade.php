
@extends('layouts.app')

@section('title', 'Project Details | C-PIMS')

@section('content')
<style>
    .project-details-page {
        max-width: 1150px;
        margin: 35px auto;
        padding: 0 20px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-header h1 {
        color: #173b57;
        font-size: 27px;
        margin-bottom: 7px;
    }

    .page-subtitle {
        color: #64748b;
        font-size: 14px;
    }

    .header-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .action-button {
        display: inline-block;
        padding: 11px 16px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .edit-button {
        background: #173b57;
        color: white;
    }

    .back-button {
        background: #e9eff5;
        color: #334155;
    }

    .section-box {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 11px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(23,59,87,0.04);
    }

    .section-heading {
        color: #173b57;
        font-size: 19px;
        margin-bottom: 20px;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 23px;
    }

    .detail-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .detail-value {
        color: #263238;
        font-weight: 600;
        font-size: 15px;
        overflow-wrap: anywhere;
    }

    .description {
        color: #475569;
        line-height: 1.7;
        white-space: pre-line;
        margin-top: 23px;
        padding-top: 20px;
        border-top: 1px solid #e5eaf0;
    }

    .status {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status.in_progress {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status.completed {
        background: #dcfce7;
        color: #166534;
    }

    .status.on_hold {
        background: #fef3c7;
        color: #92400e;
    }

    .status.planning {
        background: #ede9fe;
        color: #6d28d9;
    }

    .member-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 13px;
    }

    .member-item {
        background: #f5f8fb;
        border: 1px solid #e5eaf0;
        padding: 16px;
        border-radius: 8px;
    }

    .member-item strong {
        display: block;
        color: #173b57;
        margin-bottom: 6px;
    }

    .member-item span {
        color: #64748b;
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .member-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 18px;
    }

    .member-topbar .section-heading { margin-bottom: 0; }

    .member-form {
        display: flex;
        align-items: end;
        flex-wrap: wrap;
        gap: 12px;
        padding: 18px;
        margin-bottom: 20px;
        background: #f5f8fb;
        border: 1px solid #e5eaf0;
        border-radius: 9px;
    }

    .member-form-group { flex: 1; min-width: 230px; }

    .member-form label {
        display: block;
        margin-bottom: 7px;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .member-form select {
        width: 100%;
        min-height: 42px;
        padding: 9px 11px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: white;
        color: #263238;
        font-size: 14px;
    }

    .member-submit, .member-remove {
        border: 0;
        border-radius: 6px;
        padding: 11px 14px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .member-submit { background: #176b66; color: white; }
    .member-remove { margin-top: 12px; background: #fee2e2; color: #b91c1c; }
    .member-role {
        display: inline-block;
        margin-top: 8px;
        padding: 4px 8px;
        border-radius: 14px;
        background: #e0f2fe;
        color: #075985;
        font-size: 11px;
        font-weight: 600;
    }
    .form-error { margin-top: 7px; color: #b91c1c; font-size: 12px; }

    .table-wrapper {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .data-table th,
    .data-table td {
        padding: 14px;
        border-bottom: 1px solid #e5eaf0;
        text-align: left;
        font-size: 14px;
    }

    .data-table th {
        background: #f3f7fa;
        color: #173b57;
        font-weight: 600;
    }

    .data-table tbody tr:hover {
        background: #f8fafc;
    }

    .issue-link {
        color: #176b66;
        font-weight: 600;
        text-decoration: none;
    }

    .issue-link:hover {
        text-decoration: underline;
    }

    .severity {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .severity.low {
        background: #dcfce7;
        color: #166534;
    }

    .severity.medium {
        background: #fef3c7;
        color: #92400e;
    }

    .severity.high {
        background: #ffedd5;
        color: #c2410c;
    }

    .severity.critical {
        background: #fee2e2;
        color: #b91c1c;
    }

    .empty-message {
        color: #64748b;
        padding: 18px 0;
    }

    @media(max-width: 600px) {
        .project-details-page {
            padding: 0 14px;
        }

        .section-box {
            padding: 19px;
        }

        .page-header h1 {
            font-size: 23px;
        }
    }
</style>

<div class="project-details-page">

    <div class="page-header">
        <div>
            <h1>{{ $project->project_name }}</h1>
            <p class="page-subtitle">
                Construction project information and progress overview.
            </p>
        </div>

        <div class="header-actions">
            @if(in_array(auth()->user()->role?->role_name, ['Administrator', 'Project Manager']))
                <a href="{{ route('projects.edit', $project) }}" class="action-button edit-button">
                    Edit Project
                </a>
            @endif

            <a href="{{ route('projects.index') }}" class="action-button back-button">
                Back to Projects
            </a>
        </div>
    </div>

    <div class="section-box">
        <h2 class="section-heading">Project Information</h2>

        <div class="details-grid">
            <div>
                <p class="detail-label">Project Name</p>
                <p class="detail-value">{{ $project->project_name }}</p>
            </div>

            <div>
                <p class="detail-label">Location</p>
                <p class="detail-value">{{ $project->location }}</p>
            </div>

            <div>
                <p class="detail-label">Project Manager</p>
                <p class="detail-value">
                    {{ $project->manager?->name ?? 'Not assigned' }}
                </p>
            </div>

            <div>
                <p class="detail-label">Project Status</p>
                <span class="status {{ $project->status }}">
                    {{ str_replace('_', ' ', $project->status) }}
                </span>
            </div>

            <div>
                <p class="detail-label">Start Date</p>
                <p class="detail-value">
                    {{ $project->start_date
                        ? \Carbon\Carbon::parse($project->start_date)->format('d M Y')
                        : 'Not specified' }}
                </p>
            </div>

            <div>
                <p class="detail-label">End Date</p>
                <p class="detail-value">
                    {{ $project->end_date
                        ? \Carbon\Carbon::parse($project->end_date)->format('d M Y')
                        : 'Not specified' }}
                </p>
            </div>
        </div>

        <div class="description">
            <strong>Project Description</strong>
            <p style="margin-top:8px;">
                {{ $project->description ?: 'No project description provided.' }}
            </p>
        </div>
    </div>

    <div class="section-box">
        <div class="member-topbar">
            <h2 class="section-heading">Project Members</h2>
            <span class="page-subtitle">{{ $project->members->count() }} assigned member(s)</span>
        </div>

        @if($canManageMembers)
            <form method="POST" action="{{ route('projects.members.store', $project) }}" class="member-form">
                @csrf
                <div class="member-form-group">
                    <label for="user_id">Select a team member</label>
                    <select name="user_id" id="user_id" required>
                        <option value="">Choose a Site Supervisor or Contractor</option>
                        @foreach($availableMembers as $availableMember)
                            <option value="{{ $availableMember->id }}"
                                {{ old('user_id') == $availableMember->id ? 'selected' : '' }}>
                                {{ $availableMember->name }} ({{ $availableMember->role?->role_name }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="member-submit">+ Assign Member</button>
            </form>

            @if($availableMembers->isEmpty())
                <p class="empty-message">There are no additional Site Supervisors or Contractors available to assign.</p>
            @endif
        @endif

        @if($project->members->count() > 0)
            <div class="member-list">
                @foreach($project->members as $member)
                    <div class="member-item">
                        <strong>{{ $member->name }}</strong>
                        <span>{{ $member->email }}</span>
                        <br>
                        <span class="member-role">{{ $member->role?->role_name ?? 'No role assigned' }}</span>

                        @if($canManageMembers)
                            <form method="POST"
                                  action="{{ route('projects.members.destroy', [$project, $member]) }}"
                                  onsubmit="return confirm('Remove this member from the project?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="member-remove">Remove Member</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p class="empty-message">No project members have been assigned yet.</p>
        @endif
    </div>

    <div class="section-box">
        <h2 class="section-heading">Reported Issues</h2>

        @if($project->issues->count() > 0)
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Issue Title</th>
                            <th>Location</th>
                            <th>Severity</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($project->issues as $issue)
                            <tr>
                                <td>
                                    <strong>{{ $issue->title }}</strong>
                                </td>

                                <td>
                                    {{ $issue->location_reference ?: 'Not specified' }}
                                </td>

                                <td>
                                    <span class="severity {{ $issue->severity }}">
                                        {{ $issue->severity }}
                                    </span>
                                </td>

                                <td>
                                    {{ str_replace('_', ' ', ucfirst($issue->status)) }}
                                </td>

                                <td>
                                    <a href="{{ route('issues.show', $issue) }}" class="issue-link">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="empty-message">
                No issues have been reported for this project yet.
            </p>
        @endif
    </div>

</div>
@endsection
