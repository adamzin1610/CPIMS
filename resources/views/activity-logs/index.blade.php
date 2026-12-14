
@extends('layouts.app')

@section('title', 'Activity History | C-PIMS')

@section('content')

<style>
    .activity-page { width:90%; max-width:1050px; margin:35px auto; }
    .activity-header { margin-bottom:25px; }
    .activity-header h1 { color:#173b57; font-size:27px; }
    .activity-description { color:#64748b; margin-top:7px; }
    .activity-list { background:white; border:1px solid #e5eaf0; border-radius:12px; padding:5px 25px; box-shadow:0 3px 12px rgba(0,0,0,.04); }
    .activity-item { display:flex; gap:16px; padding:22px 0; border-bottom:1px solid #e5eaf0; }
    .activity-item:last-child { border-bottom:0; }
    .activity-icon { width:42px; height:42px; min-width:42px; border-radius:50%; background:#e5f3ef; color:#287a70; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:17px; }
    .activity-content { flex:1; min-width:0; }
    .activity-content strong { color:#173b57; font-size:15px; text-transform:capitalize; }
    .activity-content p { color:#475569; margin:7px 0; line-height:1.6; overflow-wrap:anywhere; }
    .activity-time { color:#94a3b8; font-size:12px; line-height:1.8; }
    .activity-user { color:#287a70; font-weight:bold; }
    .empty-message { text-align:center; color:#64748b; padding:45px 15px; }
    .pagination { margin-top:20px; }
    @media(max-width:600px) {
        .activity-page { width:94%; margin:22px auto; }
        .activity-header h1 { font-size:23px; }
        .activity-list { padding:5px 15px; }
        .activity-item { gap:11px; }
        .activity-icon { width:35px; height:35px; min-width:35px; }
    }
</style>

<div class="activity-page">

    <div class="activity-header">
        <h1>Activity History</h1>

        <p class="activity-description">
            View recorded actions and updates made in the C-PIMS system.
        </p>
    </div>

    <div class="activity-list">

        @forelse($logs as $log)

            <div class="activity-item">

                <div class="activity-icon">
                    {{ strtoupper(substr($log->action, 0, 1)) }}
                </div>

                <div class="activity-content">

                    <strong>
                        {{ str_replace('_', ' ', ucfirst($log->action)) }}
                    </strong>

                    <p>{{ $log->description }}</p>

                    <div class="activity-time">
                        <span class="activity-user">
                            {{ $log->user?->name ?? 'System' }}
                        </span>

                        &nbsp;•&nbsp;

                        {{ $log->created_at->format('d M Y, h:i A') }}

                        &nbsp;•&nbsp;

                        {{ $log->entity_type }} #{{ $log->entity_id }}
                    </div>

                </div>

            </div>

        @empty

            <div class="empty-message">
                No activity has been recorded yet.
            </div>

        @endforelse

    </div>

    <div class="pagination">
        {{ $logs->links() }}
    </div>

</div>

@endsection
