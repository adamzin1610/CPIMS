
@extends('layouts.app')

@section('title', 'Projects | C-PIMS')

@section('content')

<style>
    .page-container { width:90%; max-width:1200px; margin:35px auto; }
    .page-header { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:25px; }
    .page-header h1 { color:#173b57; font-size:27px; }
    .page-header p { color:#64748b; margin-top:7px; }
    .primary-button { display:inline-block; background:#173b57; color:white; padding:11px 17px; border-radius:6px; text-decoration:none; font-size:14px; font-weight:bold; }
    .primary-button:hover { background:#287a70; }
    .table-container { background:white; border:1px solid #e5eaf0; border-radius:10px; overflow-x:auto; box-shadow:0 3px 12px rgba(0,0,0,.04); }
    .project-table { width:100%; border-collapse:collapse; min-width:780px; }
    .project-table th, .project-table td { padding:15px; text-align:left; border-bottom:1px solid #e5eaf0; font-size:14px; }
    .project-table th { background:#f1f5f9; color:#173b57; font-weight:bold; }
    .project-table td { color:#475569; }
    .project-table tbody tr:hover { background:#f8fafc; }
    .project-table tbody tr:last-child td { border-bottom:0; }
    .project-name { color:#173b57; font-weight:bold; }
    .status { display:inline-block; padding:6px 10px; border-radius:20px; font-size:12px; text-transform:capitalize; font-weight:bold; background:#e2e8f0; color:#334155; }
    .status.in_progress { background:#dbeafe; color:#1d4ed8; }
    .status.completed { background:#dcfce7; color:#166534; }
    .status.on_hold { background:#fef3c7; color:#92400e; }
    .status.planning { background:#ede9fe; color:#6d28d9; }
    .action-link { color:#176b87; text-decoration:none; font-weight:bold; margin-right:10px; }
    .action-link:hover { color:#287a70; text-decoration:underline; }
    .empty-state { text-align:center; padding:50px 20px; color:#64748b; }
    .empty-state h3 { color:#173b57; margin-bottom:8px; }
    .pagination { margin-top:20px; }
    @media(max-width:600px) {
        .page-container { width:94%; margin:22px auto; }
        .page-header h1 { font-size:23px; }
    }
</style>

<div class="page-container">

    <div class="page-header">
        <div>
            <h1>Construction Projects</h1>
            <p>View and manage your construction projects.</p>
        </div>

        @if(in_array(auth()->user()->role?->role_name, ['Administrator', 'Project Manager']))
            <a href="{{ route('projects.create') }}" class="primary-button">
                + Create Project
            </a>
        @endif
    </div>

    <div class="table-container">

        @if($projects->count() > 0)

            <table class="project-table">
                <thead>
                    <tr>
                        <th>Project Name</th>
                        <th>Location</th>
                        <th>Project Manager</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($projects as $project)
                        <tr>
                            <td>
                                <span class="project-name">
                                    {{ $project->project_name }}
                                </span>
                            </td>

                            <td>{{ $project->location }}</td>

                            <td>{{ $project->manager?->name ?? 'Not assigned' }}</td>

                            <td>
                                {{ $project->start_date
                                    ? \Carbon\Carbon::parse($project->start_date)->format('d M Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $project->end_date
                                    ? \Carbon\Carbon::parse($project->end_date)->format('d M Y')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="status {{ $project->status }}">
                                    {{ str_replace('_', ' ', $project->status) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('projects.show', $project) }}" class="action-link">
                                    View
                                </a>

                                @if(in_array(auth()->user()->role?->role_name, ['Administrator', 'Project Manager']))
                                    <a href="{{ route('projects.edit', $project) }}" class="action-link">
                                        Edit
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @else

            <div class="empty-state">
                <h3>No Projects Available</h3>
                <p>There are currently no projects available for your account.</p>
            </div>

        @endif

    </div>

    <div class="pagination">
        {{ $projects->links() }}
    </div>

</div>

@endsection
