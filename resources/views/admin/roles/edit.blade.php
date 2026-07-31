@extends('layouts.admin')

@section('title', 'Edit Role')
@section('page-title', 'Roles')

@section('breadcrumb')
    <a href="{{ route('admin.roles.index') }}">Roles</a>
    <i class="fa-solid fa-chevron-right" style="font-size:0.5rem;opacity:0.45;"></i>
    Edit
@endsection

@section('content')
<div class="section-header">
    <div>
        <h1 class="section-title">Edit Role</h1>
        <p class="section-subtitle">Update "{{ $role->name }}" role permissions</p>
    </div>
    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:700px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-shield-halved" style="color:var(--color-primary);margin-right:0.5rem;"></i>{{ ucfirst($role->name) }}</span>
            <span class="badge badge-info">{{ $role->permissions->count() }} permissions assigned</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.roles.update', $role) }}">
                @csrf
                @method('PUT')
                <div style="display:flex;flex-direction:column;gap:1.25rem;">

                    <div class="form-group">
                        <label class="form-label">Role Name <span class="req">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $role->name) }}"
                            class="form-input" required>
                        @error('name')<span class="form-error-msg">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Permissions</label>
                        <div style="border:1px solid var(--color-border);border-radius:8px;overflow:hidden;">
                            <div style="padding:0.75rem 1rem;background:var(--color-surface-2);border-bottom:1px solid var(--color-border);display:flex;align-items:center;gap:0.625rem;">
                                <input type="checkbox" id="select-all" class="checkbox-input" onchange="toggleAll(this)">
                                <label for="select-all" style="font-size:0.875rem;font-weight:600;cursor:pointer;">Select All Permissions</label>
                            </div>
                            @foreach($permissions->groupBy(fn($p) => explode(' ', $p->name)[1] ?? 'other') as $group => $groupPerms)
                            <div style="padding:0.875rem 1rem;border-bottom:1px solid var(--color-divider);">
                                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--color-text-muted);margin-bottom:0.625rem;">
                                    {{ ucfirst($group) }}
                                </div>
                                <div style="display:flex;flex-wrap:wrap;gap:0.625rem;">
                                    @foreach($groupPerms as $permission)
                                    <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;font-size:0.875rem;padding:0.375rem 0.75rem;border:1px solid var(--color-border);border-radius:6px;background:var(--color-surface);transition:all 0.15s ease;">
                                        <input type="checkbox" name="permissions[]"
                                            value="{{ $permission->name }}"
                                            class="checkbox-input perm-check"
                                            {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                        {{ $permission->name }}
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @error('permissions')<span class="form-error-msg">{{ $message }}</span>@enderror
                    </div>

                    <div style="display:flex;gap:0.75rem;padding-top:0.5rem;border-top:1px solid var(--color-divider);">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i> Save Changes
                        </button>
                        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleAll(source) {
    document.querySelectorAll('.perm-check').forEach(cb => cb.checked = source.checked);
}
</script>
@endpush