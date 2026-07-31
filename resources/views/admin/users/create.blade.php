@extends('layouts.admin')

@section('title', 'Create User')
@section('page-title', 'Users')

@section('breadcrumb')
    <a href="{{ route('admin.users.index') }}">Users</a>
    <i class="fa-solid fa-chevron-right" style="font-size:0.5rem;opacity:0.45;"></i>
    Create
@endsection

@section('content')
<div class="section-header">
    <div>
        <h1 class="section-title">Create User</h1>
        <p class="section-subtitle">Add a new user to the system</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:640px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-user-plus" style="color:var(--color-primary);margin-right:0.5rem;"></i>User Details</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div style="display:flex;flex-direction:column;gap:1.25rem;">

                    <div class="form-group">
                        <label class="form-label">Name <span class="req">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-input {{ $errors->has('name') ? 'border-red-500' : '' }}"
                            placeholder="Full name" required>
                        @error('name')<span class="form-error-msg">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address <span class="req">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-input {{ $errors->has('email') ? 'border-red-500' : '' }}"
                            placeholder="email@example.com" required>
                        @error('email')<span class="form-error-msg">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password <span class="req">*</span></label>
                        <input type="password" name="password"
                            class="form-input {{ $errors->has('password') ? 'border-red-500' : '' }}"
                            placeholder="Minimum 8 characters" required>
                        @error('password')<span class="form-error-msg">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm Password <span class="req">*</span></label>
                        <input type="password" name="password_confirmation"
                            class="form-input" placeholder="Repeat password" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Roles</label>
                        <div style="display:flex;flex-direction:column;gap:0.625rem;padding:0.875rem;background:var(--color-surface-2);border:1px solid var(--color-border);border-radius:8px;">
                            @forelse($roles as $role)
                            <label style="display:flex;align-items:center;gap:0.625rem;cursor:pointer;font-size:0.875rem;">
                                <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                    class="checkbox-input"
                                    {{ in_array($role->name, old('roles', [])) ? 'checked' : '' }}>
                                <span style="font-weight:500;">{{ ucfirst($role->name) }}</span>
                                <span style="color:var(--color-text-muted);font-size:0.75rem;">— {{ $role->permissions_count }} permissions</span>
                            </label>
                            @empty
                            <p style="color:var(--color-text-muted);font-size:0.875rem;">No roles available. <a href="{{ route('admin.roles.create') }}" style="color:var(--color-primary);">Create one</a></p>
                            @endforelse
                        </div>
                        @error('roles')<span class="form-error-msg">{{ $message }}</span>@enderror
                    </div>

                    <div style="display:flex;gap:0.75rem;padding-top:0.5rem;border-top:1px solid var(--color-divider);">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i> Create User
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>
@endsection