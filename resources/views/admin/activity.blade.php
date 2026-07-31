@extends('layouts.admin')

@section('title', 'Activity Log')
@section('page-title', 'Activity Log')

@section('breadcrumb')
    Activity Log
@endsection

@section('content')
<div class="section-header">
    <div>
        <h1 class="section-title">Activity Log</h1>
        <p class="section-subtitle">Track all admin and user actions</p>
    </div>
    <form method="POST" action="{{ route('admin.activity') }}" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger"
            onclick="return confirm('Clear all activity logs?')">
            <i class="fa-solid fa-trash"></i> Clear Log
        </button>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">
            <i class="fa-solid fa-list-check" style="color:var(--color-primary);margin-right:0.5rem;"></i>
            Recent Activities
        </span>
        <span class="badge badge-neutral">{{ $activities->total() }} total</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Description</th>
                    <th>Subject</th>
                    <th>Causer</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $activity)
                <tr>
                    <td>
                        @php
                            $badge = match($activity->event ?? $activity->description) {
                                'created'  => 'badge-success',
                                'updated'  => 'badge-info',
                                'deleted'  => 'badge-error',
                                default    => 'badge-neutral',
                            };
                            $icon = match($activity->event ?? '') {
                                'created'  => 'fa-plus',
                                'updated'  => 'fa-pen',
                                'deleted'  => 'fa-trash',
                                default    => 'fa-circle-dot',
                            };
                        @endphp
                        <span class="badge {{ $badge }}">
                            <i class="fa-solid {{ $icon }}"></i>
                            {{ ucfirst($activity->event ?? 'log') }}
                        </span>
                    </td>
                <td style="font-size:0.875rem;max-width:280px;">
    {{ $activity->description }}
    @if(!empty($activity->properties) && is_array($activity->properties))
        @php $attrs = $activity->properties['attributes'] ?? $activity->properties; @endphp
        @if(!empty($attrs))
        <div style="margin-top:0.375rem;">
            @foreach($attrs as $key => $val)
                <span style="font-size:0.7rem;background:var(--color-surface-offset);padding:0.15rem 0.5rem;border-radius:4px;margin-right:2px;">
                    {{ $key }}: <strong>{{ is_array($val) ? json_encode($val) : $val }}</strong>
                </span>
            @endforeach
        </div>
        @endif
    @endif
</td>
                    <td style="font-size:0.875rem;">
                        @if($activity->subject)
                            <span style="color:var(--color-text-muted);">
                                {{ class_basename($activity->subject_type) }}
                                <code style="background:var(--color-surface-offset);padding:0.1rem 0.4rem;border-radius:4px;font-size:0.75rem;">#{{ $activity->subject_id }}</code>
                            </span>
                        @else
                            <span style="color:var(--color-text-faint);">—</span>
                        @endif
                    </td>
                    <td>
                        @if($activity->causer)
                        <div style="display:flex;align-items:center;gap:0.5rem;">
                            <div class="avatar" style="width:26px;height:26px;background:var(--color-primary);font-size:0.6rem;">
                                {{ strtoupper(substr($activity->causer->name ?? 'S', 0, 2)) }}
                            </div>
                            <span style="font-size:0.8125rem;">{{ $activity->causer->name ?? 'System' }}</span>
                        </div>
                        @else
                            <span style="font-size:0.8125rem;color:var(--color-text-muted);">System</span>
                        @endif
                    </td>
                    <td style="color:var(--color-text-muted);font-size:0.8125rem;white-space:nowrap;">
                        <span title="{{ $activity->created_at->format('Y-m-d H:i:s') }}">
                            {{ $activity->created_at->diffForHumans() }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:3.5rem;color:var(--color-text-muted);">
                        <i class="fa-solid fa-list-check" style="font-size:2.5rem;opacity:0.15;display:block;margin-bottom:0.75rem;"></i>
                        <div style="font-weight:500;margin-bottom:0.25rem;">No activity recorded yet</div>
                        <div style="font-size:0.8125rem;">Actions will appear here automatically</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($activities->hasPages())
    <div style="padding:1rem 1.5rem;border-top:1px solid var(--color-divider);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.75rem;">
        <div style="font-size:0.8125rem;color:var(--color-text-muted);">
            Showing {{ $activities->firstItem() }}–{{ $activities->lastItem() }} of {{ $activities->total() }}
        </div>
        <div class="pagination">
            @if($activities->onFirstPage())
                <span class="page-btn disabled"><i class="fa-solid fa-chevron-left" style="font-size:0.625rem;"></i></span>
            @else
                <a href="{{ $activities->previousPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-left" style="font-size:0.625rem;"></i></a>
            @endif
            @foreach($activities->getUrlRange(1, $activities->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="page-btn {{ $page == $activities->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach
            @if($activities->hasMorePages())
                <a href="{{ $activities->nextPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-right" style="font-size:0.625rem;"></i></a>
            @else
                <span class="page-btn disabled"><i class="fa-solid fa-chevron-right" style="font-size:0.625rem;"></i></span>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection