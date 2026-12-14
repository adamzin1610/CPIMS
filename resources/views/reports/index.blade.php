
@extends('layouts.app')

@section('title', 'Reports | C-PIMS')

@section('content')
<style>
    .reports-container {
        width: 92%;
        max-width: 1200px;
        margin: 35px auto;
    }

    .reports-header {
        background: linear-gradient(135deg, #173b57, #287a70);
        color: white;
        padding: 32px;
        border-radius: 13px;
        margin-bottom: 25px;
        box-shadow: 0 5px 18px rgba(23,59,87,.10);
    }

    .reports-header h1 {
        font-size: 27px;
        margin-bottom: 10px;
    }

    .reports-header p {
        color: #e5f0f2;
        line-height: 1.7;
        max-width: 750px;
    }

    .report-section {
        background: white;
        padding: 25px;
        border: 1px solid #e5eaf0;
        border-radius: 11px;
        margin-bottom: 23px;
        box-shadow: 0 3px 12px rgba(23,59,87,.04);
    }

    .report-section h2 {
        color: #173b57;
        margin-bottom: 17px;
        font-size: 19px;
    }

    .report-description {
        color: #64748b;
        line-height: 1.7;
        font-size: 14px;
    }

    .export-button {
        display: inline-block;
        background: #287a70;
        color: white;
        padding: 12px 18px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        margin-top: 17px;
        transition: background .2s;
    }

    .export-button:hover {
        background: #173b57;
    }

    .table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 17px;
    }

    .record-count {
        background: #e8f0f5;
        color: #173b57;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
        font-size: 14px;
    }

    .report-table th,
    .report-table td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #e5eaf0;
    }

    .report-table th {
        background: #f3f7fa;
        color: #173b57;
        font-weight: 600;
        white-space: nowrap;
    }

    .report-table tbody tr:hover {
        background: #f8fafc;
    }

    .status-label {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        background: #e8f0f5;
        color: #173b57;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .severity-label {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .severity-low {
        background: #dcfce7;
        color: #166534;
    }

    .severity-medium {
        background: #fef3c7;
        color: #92400e;
    }

    .severity-high {
        background: #ffedd5;
        color: #c2410c;
    }

    .severity-critical {
        background: #fee2e2;
        color: #b91c1c;
    }

    .empty-row {
        color: #64748b;
        text-align: center !important;
        padding: 22px !important;
    }

    @media(max-width: 600px) {
        .reports-container {
            width: 94%;
            margin: 22px auto;
        }

        .reports-header {
            padding: 25px 21px;
        }

        .reports-header h1 {
            font-size: 23px;
        }

        .report-section {
            padding: 19px;
        }
    }
</style>

<div class="reports-container">

    <section class="reports-header">
        <h1>Project Reports</h1>

        <p>
            Review the construction project records, reported issues
            and corrective tasks available to your account.
            Download the records for further review when required.
        </p>
    </section>

    <div class="report-section">
        <h2>Export Report Data</h2>

        <p class="report-description">
            Download the available project, issue and task records
            as a CSV file. You can open this file using Microsoft Excel
            or another spreadsheet application.
        </p>

        <a href="{{ route('reports.export') }}" class="export-button">
            Download CSV Report
        </a>
    </div>

    <div class="report-section">
        <div class="table-heading">
            <h2 style="margin-bottom:0;">Project Records</h2>
            <span class="record-count">{{ $projects->count() }} Records</span>
        </div>

        <div class="table-wrapper">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Project Name</th>
                        <th>Location</th>
                        <th>Manager</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td><strong>{{ $project->project_name }}</strong></td>
                            <td>{{ $project->location }}</td>
                            <td>{{ $project->manager?->name ?? 'Not Assigned' }}</td>
                            <td>
                                <span class="status-label">
                                    {{ str_replace('_', ' ', $project->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-row">
                                No project records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="report-section">
        <div class="table-heading">
            <h2 style="margin-bottom:0;">Issue Records</h2>
            <span class="record-count">{{ $issues->count() }} Records</span>
        </div>

        <div class="table-wrapper">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Issue Title</th>
                        <th>Project</th>
                        <th>Severity</th>
                        <th>Status</th>
                        <th>Reported By</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($issues as $issue)
                        <tr>
                            <td><strong>{{ $issue->title }}</strong></td>
                            <td>{{ $issue->project?->project_name ?? 'N/A' }}</td>
                            <td>
                                <span class="severity-label severity-{{ $issue->severity }}">
                                    {{ $issue->severity }}
                                </span>
                            </td>
                            <td>
                                <span class="status-label">
                                    {{ str_replace('_', ' ', $issue->status) }}
                                </span>
                            </td>
                            <td>{{ $issue->reporter?->name ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-row">
                                No issue records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="report-section">
        <div class="table-heading">
            <h2 style="margin-bottom:0;">Task Records</h2>
            <span class="record-count">{{ $tasks->count() }} Records</span>
        </div>

        <div class="table-wrapper">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Task Title</th>
                        <th>Project</th>
                        <th>Assigned To</th>
                        <th>Deadline</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td><strong>{{ $task->task_title }}</strong></td>
                            <td>
                                {{ $task->issue?->project?->project_name ?? 'N/A' }}
                            </td>
                            <td>{{ $task->assignee?->name ?? 'Not Assigned' }}</td>
                            <td>
                                {{ $task->deadline
                                    ? \Carbon\Carbon::parse($task->deadline)->format('d/m/Y')
                                    : 'Not Set' }}
                            </td>
                            <td>
                                <span class="status-label">
                                    {{ str_replace('_', ' ', $task->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-row">
                                No task records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
