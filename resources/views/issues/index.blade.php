
@extends('layouts.app')

@section('title', 'Issues & Defects | C-PIMS')

@section('content')

<style>
    .issue-page { width:90%; max-width:1200px; margin:35px auto; }
    .issue-header { display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:25px; }
    .issue-header h1 { color:#173b57; font-size:27px; }
    .issue-header p { color:#64748b; margin-top:7px; }
    .issue-btn { display:inline-block; padding:11px 18px; background:#173b57; color:white; text-decoration:none; border-radius:6px; font-size:14px; font-weight:bold; }
    .issue-btn:hover { background:#287a70; }
    .issue-table-wrap { overflow-x:auto; background:white; border:1px solid #e5eaf0; border-radius:10px; box-shadow:0 3px 12px rgba(0,0,0,.04); }
    .issue-table { width:100%; border-collapse:collapse; min-width:780px; }
    .issue-table th, .issue-table td { padding:15px; text-align:left; border-bottom:1px solid #e5eaf0; font-size:14px; }
    .issue-table th { background:#f1f5f9; color:#173b57; }
    .issue-table td { color:#475569; }
    .issue-table tbody tr:hover { background:#f8fafc; }
    .issue-table tr:last-child td { border-bottom:0; }
    .issue-title { color:#173b57; font-weight:bold; }
    .issue-location { color:#64748b; font-size:12px; margin-top:4px; }
    .issue-badge { display:inline-block; padding:5px 10px; border-radius:20px; font-size:12px; font-weight:bold; text-transform:capitalize; }
    .low { background:#dcfce7; color:#166534; }
    .medium { background:#fef3c7; color:#92400e; }
    .high { background:#ffedd5; color:#c2410c; }
    .critical { background:#fee2e2; color:#b91c1c; }
    .status { background:#dbeafe; color:#1e40af; }
    .success-message { background:#dcfce7; color:#166534; padding:13px 16px; border-radius:7px; margin-bottom:18px; }
    .empty-message { padding:40px 20px; text-align:center; color:#64748b; }
    .empty-message strong { display:block; color:#173b57; margin-bottom:6px; }
    .pagination { margin-top:20px; }
    .view-link { color:#176b87; text-decoration:none; font-weight:bold; }
    .view-link:hover { color:#287a70; text-decoration:underline; }
    @media(max-width:600px) {
        .issue-page { width:94%; margin:22px auto; }
        .issue-header h1 { font-size:23px; }
    }
</style>

<div class="issue-page">

    <div class="issue-header">
        <div>
            <h1>Issues & Defects</h1>
            <p>View and monitor reported construction issues.</p>
        </div>

        @if(in_array(auth()->user()->role?->role_name, ['Administrator', 'Project Manager', 'Site Supervisor']))
            <a href="{{ route('issues.create') }}" class="issue-btn">
                + Report New Issue
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <div class="issue-table-wrap">

        <table class="issue-table">
            <thead>
                <tr>
                    <th>Issue</th>
                    <th>Project</th>
                    <th>Reported By</th>
                    <th>Severity</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($issues as $issue)
                    <tr>
                        <td>
                            <div class="issue-title">{{ $issue->title }}</div>
                            <div class="issue-location">
                                {{ $issue->location_reference ?: 'No location specified' }}
                            </div>
                        </td>

                        <td>{{ $issue->project->project_name }}</td>

                        <td>{{ $issue->reporter->name }}</td>

                        <td>
                            <span class="issue-badge {{ $issue->severity }}">
                                {{ $issue->severity }}
                            </span>
                        </td>

                        <td>
                            <span class="issue-badge status">
                                {{ str_replace('_', ' ', $issue->status) }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('issues.show', $issue) }}" class="view-link">
                                View Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-message">
                            <strong>No Issues Reported</strong>
                            No construction issues are currently available for your account.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <div class="pagination">
        {{ $issues->links() }}
    </div>

</div>

@endsection