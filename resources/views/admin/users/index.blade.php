@extends('layouts.admin')

@section('title', 'Users')
@section('page-title', 'Users')

@section('breadcrumb')
    Users
@endsection

@section('content')
<div class="section-header">
    <div>
        <h1 class="section-title">All Users</h1>
        <p class="section-subtitle">Manage system users and their roles</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Add User
    </a>
</div>

<div class="card">
    {{-- Search & Filter --}}
    <div class="card-header">
        <form method="GET" action="{{ route('admin.users.index') }}" style="display:flex;gap:0.75rem;flex-wrap:wrap;flex:1;">
            <div class="search-wrap" style="flex:1;min-width:200px;">
                <span class="search-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="form-input" placeholder="Search users..." style="max-width:320px;">
            </div>
            <select name="role" class="form-input form-select" style="width:auto;">
                <option value="">All Roles</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
            @if(request('search') || request('role'))
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-xmark"></i> Clear
            </a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Roles</th>
                    <th>Joined</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td style="color:var(--color-text-muted);font-size:0.8125rem;">{{ $users->firstItem() + $loop->index }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:0.75rem;">
                            <div class="avatar" style="width:36px;height:36px;background:var(--color-primary);font-size:0.75rem;">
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
                            <span class="badge badge-info" style="margin-right:2px;">{{ $role->name }}</span>
                        @empty
                            <span class="badge badge-neutral">No role</span>
                        @endforelse
                    </td>
                    <td style="color:var(--color-text-muted);font-size:0.8125rem;">
                        {{ $user->created_at->format('M d, Y') }}
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;justify-content:flex-end;gap:0.375rem;">
                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="btn btn-secondary btn-sm btn-icon" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                  onsubmit="return confirm('Delete {{ $user->name }}?')">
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
                    <td colspan="5" style="text-align:center;padding:3rem;color:var(--color-text-muted);">
                        <i class="fa-solid fa-users" style="font-size:2.5rem;opacity:0.2;display:block;margin-bottom:0.75rem;"></i>
                        <div style="font-weight:500;margin-bottom:0.25rem;">No users found</div>
                        <div style="font-size:0.8125rem;">Try adjusting your search or filter</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($users->hasPages())
    <div style="padding:1rem 1.5rem;border-top:1px solid var(--color-divider);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.75rem;">
        <div style="font-size:0.8125rem;color:var(--color-text-muted);">
            Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }} users
        </div>
        <div class="pagination">
            {{-- Previous --}}
            @if($users->onFirstPage())
                <span class="page-btn disabled"><i class="fa-solid fa-chevron-left" style="font-size:0.625rem;"></i></span>
            @else
                <a href="{{ $users->previousPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-left" style="font-size:0.625rem;"></i></a>
            @endif

            {{-- Pages --}}
            @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="page-btn {{ $page == $users->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach

            {{-- Next --}}
            @if($users->hasMorePages())
                <a href="{{ $users->nextPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-right" style="font-size:0.625rem;"></i></a>
            @else
                <span class="page-btn disabled"><i class="fa-solid fa-chevron-right" style="font-size:0.625rem;"></i></span>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection