
@extends('layouts.app')

@section('title', 'Dashboard | C-PIMS')

@section('content')
<style>
    .dashboard-container {
        width: 92%;
        max-width: 1200px;
        margin: 35px auto;
    }

    .welcome-section {
        background: linear-gradient(135deg, #173b57, #287a70);
        color: white;
        padding: 35px;
        border-radius: 13px;
        margin-bottom: 30px;
        box-shadow: 0 5px 18px rgba(23,59,87,.12);
    }

    .welcome-section h1 {
        font-size: 28px;
        margin-bottom: 12px;
    }

    .welcome-section p {
        color: #e5f0f2;
        line-height: 1.7;
        max-width: 750px;
    }

    .role-label {
        display: inline-block;
        margin-top: 18px;
        padding: 8px 15px;
        background: rgba(255,255,255,.18);
        border-radius: 20px;
        font-size: 13px;
    }

    .section-title {
        color: #173b57;
        font-size: 21px;
        margin: 30px 0 18px;
    }

    .statistics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 17px;
    }

    .stat-card {
        background: white;
        padding: 23px;
        border-radius: 11px;
        border: 1px solid #e5eaf0;
        box-shadow: 0 3px 12px rgba(23,59,87,.04);
    }

    .stat-card p {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 12px;
    }

    .stat-card h2 {
        color: #173b57;
        font-size: 30px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
    }

    .dashboard-item {
        background: white;
        padding: 23px;
        border-radius: 11px;
        border: 1px solid #e5eaf0;
        box-shadow: 0 3px 12px rgba(23,59,87,.04);
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }

    .dashboard-item h3 {
        color: #173b57;
        font-size: 17px;
        margin-bottom: 11px;
    }

    .dashboard-item p {
        color: #64748b;
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 18px;
        flex: 1;
    }

    .dashboard-link {
        display: inline-block;
        background: #173b57;
        color: white;
        padding: 10px 15px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: background .2s;
    }

    .dashboard-link:hover {
        background: #287a70;
    }

    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }

    .chart-box, .table-box, .account-box {
        background: white;
        padding: 24px;
        border-radius: 11px;
        border: 1px solid #e5eaf0;
        box-shadow: 0 3px 12px rgba(23,59,87,.04);
    }

    .chart-box h3, .table-box h3 {
        color: #173b57;
        font-size: 18px;
        margin-bottom: 18px;
    }

    .chart-container {
        position: relative;
        height: 280px;
        width: 100%;
    }

    .table-box {
        margin-bottom: 22px;
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        min-width: 600px;
        border-collapse: collapse;
        font-size: 14px;
    }

    .dashboard-table th,
    .dashboard-table td {
        padding: 14px;
        border-bottom: 1px solid #e5eaf0;
        text-align: left;
    }

    .dashboard-table th {
        color: #173b57;
        background: #f3f7fa;
        font-weight: 600;
    }

    .dashboard-table tbody tr:hover {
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

    .table-link {
        color: #176b66;
        font-weight: 600;
        text-decoration: none;
    }

    .table-link:hover {
        text-decoration: underline;
    }

    .empty-message {
        color: #64748b;
        padding: 17px !important;
        text-align: center !important;
    }

    .account-box {
        line-height: 2.1;
        color: #475569;
    }

    .account-box strong {
        color: #173b57;
    }

    @media(max-width: 600px) {
        .dashboard-container {
            width: 94%;
            margin: 22px auto;
        }

        .welcome-section {
            padding: 25px 21px;
        }

        .welcome-section h1 {
            font-size: 23px;
        }

        .section-title {
            font-size: 19px;
        }

        .chart-box, .table-box, .account-box {
            padding: 18px;
        }

        .chart-container {
            height: 250px;
        }
    }
</style>

<div class="dashboard-container">

    <section class="welcome-section">
        <h1>Welcome to C-PIMS</h1>

        <p>
            Manage construction projects, report site issues,
            assign corrective tasks and monitor project progress
            through one centralised system.
        </p>

        <span class="role-label">
            Logged in as: {{ $role }}
        </span>
    </section>

    <h2 class="section-title">System Overview</h2>

    <div class="statistics-grid">

        <div class="stat-card">
            <p>Total Projects</p>
            <h2>{{ $totalProjects }}</h2>
        </div>

        <div class="stat-card">
            <p>Total Issues</p>
            <h2>{{ $totalIssues }}</h2>
        </div>

        <div class="stat-card">
            <p>Open Issues</p>
            <h2>{{ $openIssues }}</h2>
        </div>

        <div class="stat-card">
            <p>Total Tasks</p>
            <h2>{{ $totalTasks }}</h2>
        </div>

        <div class="stat-card">
            <p>Completed Tasks</p>
            <h2>{{ $completedTasks }}</h2>
        </div>

    </div>

    <h2 class="section-title">Management Modules</h2>

    <div class="dashboard-grid">

        <div class="dashboard-item">
            <h3>Project Management</h3>
            <p>
                View construction projects, project members,
                project information and current status.
            </p>
            <a href="{{ route('projects.index') }}" class="dashboard-link">
                View Projects
            </a>
        </div>

        @if(in_array($role, ['Administrator', 'Project Manager']))
            <div class="dashboard-item">
                <h3>Create Project</h3>
                <p>
                    Register a new construction project and
                    maintain its basic information.
                </p>
                <a href="{{ route('projects.create') }}" class="dashboard-link">
                    Create Project
                </a>
            </div>
        @endif

        <div class="dashboard-item">
            <h3>Issue Management</h3>
            <p>
                View reported construction defects, their severity
                and their current resolution status.
            </p>
            <a href="{{ route('issues.index') }}" class="dashboard-link">
                View Issues
            </a>
        </div>

        <div class="dashboard-item">
            <h3>Task Management</h3>
            <p>
                Monitor corrective tasks, assigned contractors
                and task completion progress.
            </p>
            <a href="{{ route('tasks.index') }}" class="dashboard-link">
                View Tasks
            </a>
        </div>

        <div class="dashboard-item">
            <h3>Reports</h3>
            <p>
                Review project, issue and task information.
                Export available records into a CSV file.
            </p>
            <a href="{{ route('reports.index') }}" class="dashboard-link">
                View Reports
            </a>
        </div>

        <div class="dashboard-item">
            <h3>Activity History</h3>
            <p>
                Review recorded actions such as issue reporting,
                task assignment and comments.
            </p>
            <a href="{{ route('activity-logs.index') }}" class="dashboard-link">
                View Activity
            </a>
        </div>

    </div>

    <h2 class="section-title">Issue Status Overview</h2>

    <div class="charts-grid">

        <div class="chart-box">
            <h3>Issues by Status</h3>
            <div class="chart-container">
                <canvas id="issueChart"></canvas>
            </div>
        </div>

        <div class="chart-box">
            <h3>Tasks by Progress Status</h3>
            <div class="chart-container">
                <canvas id="taskChart"></canvas>
            </div>
        </div>

    </div>

    <h2 class="section-title">Recent Issues</h2>

    <div class="table-box">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>Issue</th>
                    <th>Project</th>
                    <th>Severity</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recentIssues as $issue)
                    <tr>
                        <td>{{ $issue->title }}</td>
                        <td>{{ $issue->project?->project_name ?? 'N/A' }}</td>
                        <td>{{ ucfirst($issue->severity) }}</td>
                        <td>
                            <span class="status-label">
                                {{ str_replace('_', ' ', $issue->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('issues.show', $issue) }}" class="table-link">
                                View Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-message">
                            No issue records are available.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2 class="section-title">Recent Tasks</h2>

    <div class="table-box">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Project</th>
                    <th>Assigned To</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recentTasks as $task)
                    <tr>
                        <td>{{ $task->task_title }}</td>
                        <td>
                            {{ $task->issue?->project?->project_name ?? 'N/A' }}
                        </td>
                        <td>{{ $task->assignee?->name ?? 'Not Assigned' }}</td>
                        <td>
                            <span class="status-label">
                                {{ str_replace('_', ' ', $task->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-message">
                            No task records are available.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2 class="section-title">Account Information</h2>

    <div class="account-box">
        <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
        <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
        <p><strong>Role:</strong> {{ $role }}</p>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const issueLabels = @json($issueChartLabels);
    const issueData = @json($issueChartData);

    const taskLabels = @json($taskChartLabels);
    const taskData = @json($taskChartData);

    const formatLabel = (label) => {
        return label.replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase());
    };

    const issueCanvas = document.getElementById('issueChart');

    if (issueCanvas) {
        new Chart(issueCanvas, {
            type: 'doughnut',
            data: {
                labels: issueLabels.map(formatLabel),
                datasets: [{
                    data: issueData,
                    backgroundColor: [
                        '#173b57',
                        '#287a70',
                        '#e0a33a',
                        '#d65b5b',
                        '#6c83a5',
                        '#8b6bb1'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    const taskCanvas = document.getElementById('taskChart');

    if (taskCanvas) {
        new Chart(taskCanvas, {
            type: 'bar',
            data: {
                labels: taskLabels.map(formatLabel),
                datasets: [{
                    label: 'Number of Tasks',
                    data: taskData,
                    backgroundColor: '#287a70',
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }
</script>
@endsection
