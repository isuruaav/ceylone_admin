@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="section-header">
    <div>
        <h1 class="section-title">Welcome back, {{ auth()->user()->name }} 👋</h1>
        <p class="section-subtitle">{{ now()->format('l, F j, Y') }}</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Add User
    </a>
</div>

{{-- Stat Cards --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1rem;margin-bottom:1.75rem;">
    <div class="stat-card">
        <div class="stat-icon" style="background:var(--color-primary-light);color:var(--color-primary);">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <div class="stat-value">{{ $stats['total_users'] }}</div>
            <div class="stat-label">Total Users</div>
            <div class="stat-change up"><i class="fa-solid fa-arrow-trend-up"></i> Active</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:var(--color-info-light);color:var(--color-info);">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <div>
            <div class="stat-value">{{ $stats['total_roles'] }}</div>
            <div class="stat-label">Total Roles</div>
            <div class="stat-change" style="color:var(--color-text-muted);"><i class="fa-solid fa-minus"></i> No change</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:var(--color-success-light);color:var(--color-success);">
            <i class="fa-solid fa-key"></i>
        </div>
        <div>
            <div class="stat-value">{{ $stats['total_permissions'] }}</div>
            <div class="stat-label">Permissions</div>
            <div class="stat-change up"><i class="fa-solid fa-arrow-trend-up"></i> Configured</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:var(--color-warning-light);color:var(--color-warning);">
            <i class="fa-solid fa-user-plus"></i>
        </div>
        <div>
            <div class="stat-value">{{ $stats['new_users_today'] }}</div>
            <div class="stat-label">New Today</div>
            <div class="stat-change up"><i class="fa-solid fa-calendar-day"></i> Today</div>
        </div>
    </div>
</div>

{{-- ===== WEBSITE SECTIONS MANAGEMENT ===== --}}
<div class="card" style="margin-bottom:1.25rem;">
    <div class="card-header">
        <span class="card-title">
            <i class="fa-solid fa-layer-group" style="color:var(--color-primary);margin-right:0.5rem;"></i>
            Website Sections
        </span>
        <span style="font-size:0.75rem;color:var(--color-text-muted);">Click to edit each section</span>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:0.75rem;padding:1.25rem;">

        {{-- Hero --}}
        <a href="{{ route('admin.sections.hero') }}"
            style="display:flex;flex-direction:column;align-items:center;gap:0.5rem;padding:1.25rem 1rem;border:1px solid var(--color-divider);border-radius:var(--radius-lg);text-decoration:none;color:var(--color-text);transition:all 0.2s;text-align:center;"
            onmouseover="this.style.borderColor='var(--color-primary)';this.style.background='var(--color-primary-light)'"
            onmouseout="this.style.borderColor='var(--color-divider)';this.style.background='transparent'">
            <div style="width:40px;height:40px;border-radius:50%;background:var(--color-primary-light);display:flex;align-items:center;justify-content:center;color:var(--color-primary);">
                <i class="fa-solid fa-image"></i>
            </div>
            <div style="font-size:0.8125rem;font-weight:600;">Hero Section</div>
            <div style="font-size:0.7rem;color:var(--color-text-muted);">Title, video, buttons</div>
        </a>

        {{-- About (ඊළඟට add කරන්න) --}}
    <a href="{{ route('admin.sections.about') }}"
    style="display:flex;flex-direction:column;align-items:center;gap:0.5rem;padding:1.25rem 1rem;border:1px solid var(--color-divider);border-radius:var(--radius-lg);text-decoration:none;color:var(--color-text);transition:all 0.2s;text-align:center;"
    onmouseover="this.style.borderColor='var(--color-primary)';this.style.background='var(--color-primary-light)'"
    onmouseout="this.style.borderColor='var(--color-divider)';this.style.background='transparent'">
    <div style="width:40px;height:40px;border-radius:50%;background:var(--color-primary-light);display:flex;align-items:center;justify-content:center;color:var(--color-primary);">
        <i class="fa-solid fa-circle-info"></i>
    </div>
    <div style="font-size:0.8125rem;font-weight:600;">About Section</div>
    <div style="font-size:0.7rem;color:var(--color-text-muted);">Label, heading, pillars</div>
    </a>


        <a href="{{ route('admin.sections.discover') }}"
            style="display:flex;flex-direction:column;align-items:center;gap:0.5rem;padding:1.25rem 1rem;border:1px solid var(--color-divider);border-radius:var(--radius-lg);text-decoration:none;color:var(--color-text);transition:all 0.2s;text-align:center;"
            onmouseover="this.style.borderColor='var(--color-primary)';this.style.background='var(--color-primary-light)'"
            onmouseout="this.style.borderColor='var(--color-divider)';this.style.background='transparent'">
            <div style="width:40px;height:40px;border-radius:50%;background:var(--color-primary-light);display:flex;align-items:center;justify-content:center;color:var(--color-primary);">
                <i class="fa-solid fa-image"></i>
            </div>
            <div style="font-size:0.8125rem;font-weight:600;">Discover Section</div>
            <div style="font-size:0.7rem;color:var(--color-text-muted);">Heading, bullets, images</div>
        </a>

        {{-- Services --}}
        <a href="{{ route('admin.sections.why-choose-us') }}"
            style="display:flex;flex-direction:column;align-items:center;gap:0.5rem;padding:1.25rem 1rem;border:1px solid var(--color-divider);border-radius:var(--radius-lg);text-decoration:none;color:var(--color-text);transition:all 0.2s;text-align:center;"
            onmouseover="this.style.borderColor='var(--color-primary)';this.style.background='var(--color-primary-light)'"
            onmouseout="this.style.borderColor='var(--color-divider)';this.style.background='transparent'">
            <div style="width:40px;height:40px;border-radius:50%;background:var(--color-primary-light);display:flex;align-items:center;justify-content:center;color:var(--color-primary);">
                <i class="fa-brands fa-servicestack"></i>
            </div>
            <div style="font-size:0.8125rem;font-weight:600;">Why Choose Us</div>
            <div style="font-size:0.7rem;color:var(--color-text-muted);">6 feature cards</div>
        </a>
        {{-- Testimonials --}}
        <a href="#"
            style="display:flex;flex-direction:column;align-items:center;gap:0.5rem;padding:1.25rem 1rem;border:1px dashed var(--color-divider);border-radius:var(--radius-lg);text-decoration:none;color:var(--color-text-muted);text-align:center;opacity:0.6;cursor:not-allowed;">
            <div style="width:40px;height:40px;border-radius:50%;background:var(--color-surface-offset);display:flex;align-items:center;justify-content:center;">
                <i class="fa-solid fa-star"></i>
            </div>
            <div style="font-size:0.8125rem;font-weight:600;">Testimonials</div>
            <div style="font-size:0.7rem;">Coming soon</div>
        </a>

        {{-- Contact --}}
        <a href="#"
            style="display:flex;flex-direction:column;align-items:center;gap:0.5rem;padding:1.25rem 1rem;border:1px dashed var(--color-divider);border-radius:var(--radius-lg);text-decoration:none;color:var(--color-text-muted);text-align:center;opacity:0.6;cursor:not-allowed;">
            <div style="width:40px;height:40px;border-radius:50%;background:var(--color-surface-offset);display:flex;align-items:center;justify-content:center;">
                <i class="fa-solid fa-envelope"></i>
            </div>
            <div style="font-size:0.8125rem;font-weight:600;">Contact Info</div>
            <div style="font-size:0.7rem;">Coming soon</div>
        </a>

    </div>
</div>

{{-- Recent Users + Roles --}}
<div style="display:grid;grid-template-columns:1fr 320px;gap:1.25rem;align-items:start;">

    {{-- Recent Users --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <i class="fa-solid fa-users" style="color:var(--color-primary);margin-right:0.5rem;"></i>Recent Users
            </span>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentUsers as $user)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:0.625rem;">
                                <div class="avatar" style="width:32px;height:32px;background:var(--color-primary);font-size:0.6875rem;">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div style="font-weight:500;">{{ $user->name }}</div>
                                    <div style="font-size:0.75rem;color:var(--color-text-muted);">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @forelse($user->roles as $role)
                                <span class="badge badge-info">{{ $role->name }}</span>
                            @empty
                                <span class="badge badge-neutral">No role</span>
                            @endforelse
                        </td>
                        <td style="color:var(--color-text-muted);font-size:0.8125rem;">
                            {{ $user->created_at->format('M d, Y') }}
                        </td>
                        <td>
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-secondary btn-sm btn-icon" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center;padding:2.5rem;color:var(--color-text-muted);">
                            <i class="fa-solid fa-users" style="font-size:2rem;opacity:0.2;display:block;margin-bottom:0.75rem;"></i>
                            No users found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Roles Overview --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <i class="fa-solid fa-shield-halved" style="color:var(--color-primary);margin-right:0.5rem;"></i>Roles
            </span>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-sm btn-icon" title="Add Role">
                <i class="fa-solid fa-plus"></i>
            </a>
        </div>
        @forelse($roles as $role)
        <div style="display:flex;align-items:center;justify-content:space-between;padding:0.875rem 1.25rem;border-bottom:1px solid var(--color-divider);">
            <div>
                <div style="font-weight:500;font-size:0.875rem;">{{ $role->name }}</div>
                <div style="font-size:0.75rem;color:var(--color-text-muted);">{{ $role->users_count }} users</div>
            </div>
            <span class="badge badge-neutral">{{ $role->permissions_count }} perms</span>
        </div>
        @empty
        <div style="text-align:center;padding:2rem;color:var(--color-text-muted);font-size:0.875rem;">
            <i class="fa-solid fa-shield-halved" style="font-size:1.5rem;opacity:0.2;display:block;margin-bottom:0.5rem;"></i>
            No roles yet
        </div>
        @endforelse
    </div>

</div>
@endsection