@extends('layouts.admin')

@section('title', 'Settings')
@section('page-title', 'Settings')

@section('breadcrumb')
    Settings
@endsection

@section('content')
<div class="section-header">
    <div>
        <h1 class="section-title">Settings</h1>
        <p class="section-subtitle">Manage your application settings</p>
    </div>
</div>

<div style="max-width:700px;display:flex;flex-direction:column;gap:1.25rem;">

    {{-- General Settings --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-sliders" style="color:var(--color-primary);margin-right:0.5rem;"></i>General</span>
        </div>
        <div class="card-body">
            <form>
                <div style="display:flex;flex-direction:column;gap:1.25rem;">
                    <div class="form-group">
                        <label class="form-label">Application Name</label>
                        <input type="text" class="form-input" value="{{ config('app.name') }}" readonly>
                        <span class="form-hint">Change in <code style="background:var(--color-surface-offset);padding:0.1rem 0.4rem;border-radius:4px;">.env</code> file</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Application URL</label>
                        <input type="text" class="form-input" value="{{ config('app.url') }}" readonly>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Environment</label>
                        <span class="badge {{ config('app.env') === 'production' ? 'badge-success' : 'badge-warning' }}" style="width:fit-content;">
                            {{ ucfirst(config('app.env')) }}
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Debug Mode</label>
                        <span class="badge {{ config('app.debug') ? 'badge-error' : 'badge-success' }}" style="width:fit-content;">
                            {{ config('app.debug') ? 'Enabled (disable in production!)' : 'Disabled' }}
                        </span>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- System Info --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-circle-info" style="color:var(--color-primary);margin-right:0.5rem;"></i>System Info</span>
        </div>
        <div class="card-body" style="padding:0;">
            @foreach([
                ['PHP Version', phpversion()],
                ['Laravel Version', app()->version()],
                ['Server', $_SERVER['SERVER_SOFTWARE'] ?? 'N/A'],
                ['Timezone', config('app.timezone')],
                ['Database', config('database.default')],
            ] as [$label, $value])
            <div style="display:flex;align-items:center;justify-content:space-between;padding:0.875rem 1.5rem;border-bottom:1px solid var(--color-divider);">
                <span style="font-size:0.875rem;color:var(--color-text-muted);">{{ $label }}</span>
                <code style="font-size:0.8125rem;background:var(--color-surface-offset);padding:0.2rem 0.625rem;border-radius:4px;">{{ $value }}</code>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Cache --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-database" style="color:var(--color-primary);margin-right:0.5rem;"></i>Cache & Optimization</span>
        </div>
        <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:0.75rem;">
                <p style="font-size:0.875rem;color:var(--color-text-muted);">Run these commands via terminal to optimize your application.</p>
                @foreach([
                    ['php artisan config:clear', 'Clear config cache'],
                    ['php artisan cache:clear', 'Clear application cache'],
                    ['php artisan route:clear', 'Clear route cache'],
                    ['php artisan view:clear', 'Clear compiled views'],
                    ['php artisan optimize', 'Optimize application'],
                ] as [$cmd, $desc])
                <div style="display:flex;align-items:center;justify-content:space-between;padding:0.75rem 1rem;background:var(--color-surface-2);border:1px solid var(--color-border);border-radius:8px;">
                    <div>
                        <code style="font-size:0.8125rem;">{{ $cmd }}</code>
                        <div style="font-size:0.75rem;color:var(--color-text-muted);margin-top:0.25rem;">{{ $desc }}</div>
                    </div>
                    <button onclick="copyCmd('{{ $cmd }}')" class="btn btn-secondary btn-sm" type="button">
                        <i class="fa-solid fa-copy"></i>
                    </button>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function copyCmd(cmd) {
    navigator.clipboard.writeText(cmd).then(() => {
        const el = event.target.closest('button');
        el.innerHTML = '<i class="fa-solid fa-check"></i>';
        setTimeout(() => el.innerHTML = '<i class="fa-solid fa-copy"></i>', 1500);
    });
}
</script>
@endpush