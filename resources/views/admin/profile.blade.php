@extends('layouts.admin')

@section('title', 'Profile')
@section('page-title', 'Profile')

@section('breadcrumb')
    Profile
@endsection

@section('content')
<div class="section-header">
    <div>
        <h1 class="section-title">My Profile</h1>
        <p class="section-subtitle">Manage your account details</p>
    </div>
</div>

<div style="max-width:640px;display:flex;flex-direction:column;gap:1.25rem;">

    {{-- Profile Card --}}
    <div class="card">
        <div class="card-body" style="display:flex;align-items:center;gap:1.25rem;">
            <div class="avatar" style="width:64px;height:64px;background:var(--color-primary);font-size:1.375rem;">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div>
                <div style="font-family:var(--font-display);font-size:1.125rem;font-weight:700;">{{ auth()->user()->name }}</div>
                <div style="color:var(--color-text-muted);font-size:0.875rem;margin-top:0.25rem;">{{ auth()->user()->email }}</div>
                <div style="margin-top:0.5rem;display:flex;gap:0.375rem;flex-wrap:wrap;">
                    @foreach(auth()->user()->roles as $role)
                        <span class="badge badge-info">{{ $role->name }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Update Info --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-user-pen" style="color:var(--color-primary);margin-right:0.5rem;"></i>Update Information</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')
                <div style="display:flex;flex-direction:column;gap:1.25rem;">
                    <div class="form-group">
                        <label class="form-label">Name <span class="req">*</span></label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                            class="form-input" required>
                        @error('name')<span class="form-error-msg">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email <span class="req">*</span></label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                            class="form-input" required>
                        @error('email')<span class="form-error-msg">{{ $message }}</span>@enderror
                    </div>
                    <div style="padding-top:0.5rem;border-top:1px solid var(--color-divider);">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i> Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Change Password --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-lock" style="color:var(--color-primary);margin-right:0.5rem;"></i>Change Password</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')
                <div style="display:flex;flex-direction:column;gap:1.25rem;">
                    <div class="form-group">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-input" placeholder="Current password">
                        @error('current_password')<span class="form-error-msg">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-input" placeholder="Min 8 characters">
                        @error('password')<span class="form-error-msg">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-input" placeholder="Repeat new password">
                    </div>
                    <div style="padding-top:0.5rem;border-top:1px solid var(--color-divider);">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-lock"></i> Update Password
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection