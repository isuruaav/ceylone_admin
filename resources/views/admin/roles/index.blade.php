@extends('layouts.admin')

@section('title', 'Roles')
@section('page-title', 'Roles')

@section('breadcrumb')
    Roles
@endsection

@section('content')
<div class="section-header">
    <div>
        <h1 class="section-title">Roles</h1>
        <p class="section-subtitle">Manage user roles and their permissions</p>
    </div>
    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Add Role
    </a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Role Name</th>
                    <th>Permissions</th>
                    <th>Users</th>
                    <th>Created</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $role)
                <tr>
                    <td style="color:var(--color-text-muted);font-size:0.8125rem;">{{ $loop->iteration }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:0.625rem;">
                            <div style="width:32px;height:32px;border-radius:8px;background:var(--color-primary-light);color:var(--color-primary);display:flex;align-items:center;justify-content:center;font-size:0.8125rem;">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <span style="font-weight:500;">{{ ucfirst($role->name) }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-info">{{ $role->permissions_count }} permissions</span>
                    </td>
                    <td>
                        <span class="badge badge-neutral">{{ $role->users_count }} users</span>
                    </td>
                    <td style="color:var(--color-text-muted);font-size:0.8125rem;">
                        {{ $role->created_at->format('M d, Y') }}
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;justify-content:flex-end;gap:0.375rem;">
                            <a href="{{ route('admin.roles.edit', $role) }}"
                               class="btn btn-secondary btn-sm btn-icon" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                                  onsubmit="return confirm('Delete role {{ $role->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:3rem;color:var(--color-text-muted);">
                        <i class="fa-solid fa-shield-halved" style="font-size:2.5rem;opacity:0.2;display:block;margin-bottom:0.75rem;"></i>
                        <div style="font-weight:500;margin-bottom:0.25rem;">No roles found</div>
                        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary" style="margin-top:0.75rem;">
                            <i class="fa-solid fa-plus"></i> Create First Role
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection