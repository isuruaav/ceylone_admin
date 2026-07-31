@extends('layouts.admin')

@section('title', 'Edit User')
@section('page-title', 'Users')

@section('breadcrumb')
    <a href="{{ route('admin.users.index') }}">Users</a>
    <i class="fa-solid fa-chevron-right" style="font-size:0.5rem;opacity:0.45;"></i>
    Edit
@endsection

@section('content')
<div class="section-header">
    <div>
        <h1 class="section-title">Edit User</h1>
        <p class="section-subtitle">Update details for {{ $user->name }}</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:640px;">
    <div class="card">
        <div class="card-header">
            <div style="display:flex;align-items:center;gap:0.75rem;">
                <div class="avatar" style="width:40px;height:40px;background:var(--color-primary);">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div>
                    <div class="card-title">{{ $user->name }}</div>
                    <div style="font-size:0.8125rem;color:var(--color-text-muted);">{{ $user->email }}</div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')
                <div style="display:flex;flex-direction:column;gap:1.25rem;">

                    <div class="form-group">
                        <label class="form-label">Name <span class="req">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="form-input" required>
                        @error('name')<span class="form-error-msg">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address <span class="req">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="form-input" required>
                        @error('email')<span class="form-error-msg">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">New Password <span style="color:var(--color-text-muted);font-weight:400;">(leave blank to keep current)</span></label>
                        <input type="password" name="password" class="form-input" placeholder="Enter new password">
                        @error('password')<span class="form-error-msg">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-input" placeholder="Repeat new password">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Roles</label>
                        <div style="display:flex;flex-direction:column;gap:0.625rem;padding:0.875rem;background:var(--color-surface-2);border:1px solid var(--color-border);border-radius:8px;">
                            @forelse($roles as $role)
                            <label style="display:flex;align-items:center;gap:0.625rem;cursor:pointer;font-size:0.875rem;">
                                <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                    class="checkbox-input"
                                    {{ $user->hasRole($role->name) ? 'checked' : '' }}>
                                <span style="font-weight:500;">{{ ucfirst($role->name) }}</span>
                                <span style="color:var(--color-text-muted);font-size:0.75rem;">— {{ $role->permissions_count }} permissions</span>
                            </label>
                            @empty
                            <p style="color:var(--color-text-muted);font-size:0.875rem;">No roles available.</p>
                            @endforelse
                        </div>
                        @error('roles')<span class="form-error-msg">{{ $message }}</span>@enderror
                    </div>

                    <div style="display:flex;gap:0.75rem;padding-top:0.5rem;border-top:1px solid var(--color-divider);">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i> Save Changes
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>
@endsection