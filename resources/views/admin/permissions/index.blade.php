@extends('layouts.admin')

@section('title', 'Permissions')
@section('page-title', 'Permissions')

@section('breadcrumb')
    Permissions
@endsection

@section('content')
<div class="section-header">
    <div>
        <h1 class="section-title">Permissions</h1>
        <p class="section-subtitle">Manage all system permissions</p>
    </div>
    <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Add Permission
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:1.25rem;align-items:start;">

    {{-- Permissions Table --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-key" style="color:var(--color-primary);margin-right:0.5rem;"></i>All Permissions</span>
            <span class="badge badge-neutral">{{ $permissions->count() }} total</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Permission Name</th>
                        <th>Used in Roles</th>
                        <th>Created</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permissions as $permission)
                    <tr>
                        <td style="color:var(--color-text-muted);font-size:0.8125rem;">{{ $loop->iteration }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:0.625rem;">
                                <div style="width:28px;height:28px;border-radius:6px;background:var(--color-success-light);color:var(--color-success);display:flex;align-items:center;justify-content:center;font-size:0.75rem;">
                                    <i class="fa-solid fa-key"></i>
                                </div>
                                <code style="font-size:0.8125rem;background:var(--color-surface-offset);padding:0.2rem 0.5rem;border-radius:4px;">{{ $permission->name }}</code>
                            </div>
                        </td>
                        <td>
                            @if($permission->roles_count > 0)
                                <span class="badge badge-info">{{ $permission->roles_count }} roles</span>
                            @else
                                <span class="badge badge-neutral">Unused</span>
                            @endif
                        </td>
                        <td style="color:var(--color-text-muted);font-size:0.8125rem;">
                            {{ $permission->created_at->format('M d, Y') }}
                        </td>
                        <td>
                            <div style="display:flex;justify-content:flex-end;">
                                <form method="POST" action="{{ route('admin.permissions.destroy', $permission) }}"
                                      onsubmit="return confirm('Delete permission \'{{ $permission->name }}\'?')">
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
                            <i class="fa-solid fa-key" style="font-size:2.5rem;opacity:0.2;display:block;margin-bottom:0.75rem;"></i>
                            <div style="font-weight:500;margin-bottom:0.25rem;">No permissions found</div>
                            <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary" style="margin-top:0.75rem;">
                                <i class="fa-solid fa-plus"></i> Create First Permission
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Quick Add --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-plus" style="color:var(--color-primary);margin-right:0.5rem;"></i>Quick Add</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.permissions.store') }}">
                @csrf
                <div style="display:flex;flex-direction:column;gap:1rem;">
                    <div class="form-group">
                        <label class="form-label">Permission Name <span class="req">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-input" placeholder="e.g. view posts" required>
                        <span class="form-hint">Format: action resource</span>
                        @error('name')<span class="form-error-msg">{{ $message }}</span>@enderror
                    </div>

                    {{-- Common Suggestions --}}
                    <div>
                        <div style="font-size:0.75rem;font-weight:600;color:var(--color-text-muted);margin-bottom:0.5rem;text-transform:uppercase;letter-spacing:0.04em;">Suggestions</div>
                        <div style="display:flex;flex-wrap:wrap;gap:0.375rem;">
                            @foreach(['view posts','create posts','edit posts','delete posts','view comments','delete comments'] as $suggestion)
                            <button type="button" onclick="document.querySelector('[name=name]').value='{{ $suggestion }}'"
                                style="font-size:0.75rem;padding:0.25rem 0.625rem;border:1px solid var(--color-border);border-radius:999px;background:var(--color-surface);cursor:pointer;color:var(--color-text-muted);transition:all 0.15s ease;"
                                onmouseover="this.style.borderColor='var(--color-primary)';this.style.color='var(--color-primary)'"
                                onmouseout="this.style.borderColor='var(--color-border)';this.style.color='var(--color-text-muted)'">
                                {{ $suggestion }}
                            </button>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        <i class="fa-solid fa-plus"></i> Add Permission
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection