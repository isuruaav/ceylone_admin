<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — {{ config('app.name') }}</title>

    {{-- Tailwind CSS v4 --}}
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    {{-- Font Awesome 6 --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300..700&family=Plus+Jakarta+Sans:wght@400..700&display=swap" rel="stylesheet">

    <style type="text/tailwindcss">
        @theme {
            --font-body:    'Inter', 'Helvetica Neue', sans-serif;
            --font-display: 'Plus Jakarta Sans', 'Helvetica Neue', sans-serif;
            --color-bg:               #f4f5f7;
            --color-surface:          #ffffff;
            --color-surface-2:        #f9fafb;
            --color-surface-offset:   #f1f3f5;
            --color-border:           #e2e5e9;
            --color-divider:          #eaecef;
            --color-text:             #1a1d23;
            --color-text-muted:       #6b7280;
            --color-text-faint:       #9ca3af;
            --color-primary:          #0f766e;
            --color-primary-hover:    #0d5f58;
            --color-primary-light:    #ccfbf1;
            --color-sidebar:          #111827;
            --color-sidebar-hover:    #1f2937;
            --color-sidebar-active:   #0f766e;
            --color-sidebar-text:     #d1d5db;
            --color-sidebar-muted:    #6b7280;
            --color-success:          #16a34a;
            --color-success-light:    #dcfce7;
            --color-warning:          #d97706;
            --color-warning-light:    #fef3c7;
            --color-error:            #dc2626;
            --color-error-light:      #fee2e2;
            --color-info:             #0ea5e9;
            --color-info-light:       #e0f2fe;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { -webkit-font-smoothing: antialiased; scroll-behavior: smooth; }
        body { font-family: var(--font-body); font-size: 0.9375rem; color: var(--color-text); background: var(--color-bg); min-height: 100dvh; }

        .admin-layout { display: flex; min-height: 100dvh; }
        .sidebar { width: 260px; background: var(--color-sidebar); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; bottom: 0; z-index: 50; transition: transform 0.25s cubic-bezier(0.16,1,0.3,1); overflow-y: auto; }
        .main-area { flex: 1; margin-left: 260px; display: flex; flex-direction: column; min-height: 100dvh; }
        .topbar { height: 64px; background: var(--color-surface); border-bottom: 1px solid var(--color-border); display: flex; align-items: center; padding: 0 1.5rem; gap: 1rem; position: sticky; top: 0; z-index: 40; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .page-content { flex: 1; padding: 1.75rem 2rem; }

        .sidebar-logo { padding: 1.25rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.06); display: flex; align-items: center; gap: 0.75rem; flex-shrink: 0; }
        .sidebar-logo-icon { width: 36px; height: 36px; background: var(--color-primary); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .sidebar-nav { flex: 1; padding: 1rem 0.75rem; }
        .nav-label { font-size: 0.6875rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: var(--color-sidebar-muted); padding: 0.75rem 0.75rem 0.375rem; }
        .nav-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.5625rem 0.75rem; border-radius: 8px; color: var(--color-sidebar-text); text-decoration: none; font-size: 0.875rem; font-weight: 450; transition: all 0.18s ease; margin-bottom: 2px; }
        .nav-item:hover { background: var(--color-sidebar-hover); color: #fff; }
        .nav-item.active { background: var(--color-sidebar-active); color: #fff; }
        .nav-icon { width: 18px; text-align: center; font-size: 0.875rem; opacity: 0.75; flex-shrink: 0; }
        .nav-item.active .nav-icon, .nav-item:hover .nav-icon { opacity: 1; }
        .sidebar-bottom { padding: 1rem 0.75rem; border-top: 1px solid rgba(255,255,255,0.06); flex-shrink: 0; }
        .sidebar-user { display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 0.75rem; border-radius: 8px; cursor: pointer; transition: background 0.18s ease; }
        .sidebar-user:hover { background: var(--color-sidebar-hover); }
        .sidebar-avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--color-primary); display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700; color: white; flex-shrink: 0; }

        .topbar-title { font-family: var(--font-display); font-size: 1rem; font-weight: 600; }
        .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 0.5rem; }
        .topbar-btn { width: 36px; height: 36px; border-radius: 8px; border: 1px solid var(--color-border); background: transparent; color: var(--color-text-muted); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.18s ease; font-size: 0.875rem; }
        .topbar-btn:hover { background: var(--color-surface-offset); color: var(--color-text); }
        .breadcrumb { display: flex; align-items: center; gap: 0.375rem; font-size: 0.8125rem; color: var(--color-text-muted); margin-top: 1px; }
        .breadcrumb a { color: var(--color-text-muted); text-decoration: none; }
        .breadcrumb a:hover { color: var(--color-primary); }

        .card { background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .card-header { padding: 1.125rem 1.5rem; border-bottom: 1px solid var(--color-divider); display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
        .card-title { font-family: var(--font-display); font-size: 0.9375rem; font-weight: 600; }
        .card-body { padding: 1.5rem; }

        .stat-card { background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 12px; padding: 1.375rem 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; align-items: flex-start; gap: 1rem; }
        .stat-icon { width: 46px; height: 46px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.125rem; flex-shrink: 0; }
        .stat-value { font-family: var(--font-display); font-size: 1.625rem; font-weight: 700; line-height: 1.15; }
        .stat-label { font-size: 0.8125rem; color: var(--color-text-muted); margin-top: 0.25rem; }
        .stat-change { font-size: 0.75rem; font-weight: 500; margin-top: 0.5rem; display: flex; align-items: center; gap: 0.25rem; }
        .stat-change.up { color: var(--color-success); }
        .stat-change.down { color: var(--color-error); }

        .btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; border-radius: 8px; font-size: 0.875rem; font-weight: 500; cursor: pointer; border: 1px solid transparent; transition: all 0.18s ease; text-decoration: none; white-space: nowrap; line-height: 1.4; }
        .btn-primary { background: var(--color-primary); color: white; border-color: var(--color-primary); }
        .btn-primary:hover { background: var(--color-primary-hover); border-color: var(--color-primary-hover); }
        .btn-secondary { background: transparent; color: var(--color-text); border-color: var(--color-border); }
        .btn-secondary:hover { background: var(--color-surface-offset); }
        .btn-danger { background: var(--color-error); color: white; border-color: var(--color-error); }
        .btn-danger:hover { background: #b91c1c; }
        .btn-sm { padding: 0.375rem 0.75rem; font-size: 0.8125rem; }
        .btn-icon { width: 34px; height: 34px; padding: 0; justify-content: center; font-size: 0.875rem; }

        .table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { width: 100%; border-collapse: collapse; }
        thead tr { border-bottom: 2px solid var(--color-border); }
        thead th { padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-muted); white-space: nowrap; }
        tbody tr { border-bottom: 1px solid var(--color-divider); transition: background 0.15s ease; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--color-surface-2); }
        tbody td { padding: 0.875rem 1rem; font-size: 0.875rem; }

        .badge { display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.2rem 0.625rem; border-radius: 999px; font-size: 0.6875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; }
        .badge-success { background: var(--color-success-light); color: var(--color-success); }
        .badge-warning { background: var(--color-warning-light); color: var(--color-warning); }
        .badge-error   { background: var(--color-error-light);   color: var(--color-error); }
        .badge-info    { background: var(--color-info-light);    color: var(--color-info); }
        .badge-neutral { background: var(--color-surface-offset); color: var(--color-text-muted); }

        .form-group { display: flex; flex-direction: column; gap: 0.375rem; }
        .form-label { font-size: 0.875rem; font-weight: 500; }
        .form-label .req { color: var(--color-error); margin-left: 0.2rem; }
        .form-input { width: 100%; padding: 0.5625rem 0.875rem; border: 1px solid var(--color-border); border-radius: 8px; font-size: 0.875rem; color: var(--color-text); background: var(--color-surface); transition: border-color 0.18s, box-shadow 0.18s; }
        .form-input:focus { outline: none; border-color: var(--color-primary); box-shadow: 0 0 0 3px rgba(15,118,110,0.12); }
        .form-input::placeholder { color: var(--color-text-faint); }
        .form-hint { font-size: 0.8125rem; color: var(--color-text-muted); }
        .form-error-msg { font-size: 0.8125rem; color: var(--color-error); }
        .form-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 0.75rem center; padding-right: 2.5rem; }

        .alert { padding: 0.875rem 1rem; border-radius: 8px; font-size: 0.875rem; display: flex; align-items: flex-start; gap: 0.75rem; border: 1px solid transparent; }
        .alert-success { background: var(--color-success-light); color: var(--color-success); border-color: rgba(22,163,74,0.25); }
        .alert-error   { background: var(--color-error-light);   color: var(--color-error);   border-color: rgba(220,38,38,0.25); }
        .alert-warning { background: var(--color-warning-light); color: var(--color-warning); border-color: rgba(217,119,6,0.25); }
        .alert-info    { background: var(--color-info-light);    color: var(--color-info);    border-color: rgba(14,165,233,0.25); }

        .pagination { display: flex; align-items: center; gap: 0.25rem; flex-wrap: wrap; }
        .page-btn { min-width: 34px; height: 34px; padding: 0 0.5rem; display: flex; align-items: center; justify-content: center; border-radius: 8px; border: 1px solid var(--color-border); background: var(--color-surface); font-size: 0.8125rem; color: var(--color-text-muted); cursor: pointer; transition: all 0.18s ease; text-decoration: none; }
        .page-btn:hover { background: var(--color-surface-offset); color: var(--color-text); }
        .page-btn.active { background: var(--color-primary); color: white; border-color: var(--color-primary); }

        .dropdown { position: relative; display: inline-block; }
        .dropdown-menu { position: absolute; top: calc(100% + 6px); right: 0; min-width: 180px; background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 10px; box-shadow: 0 12px 32px rgba(0,0,0,0.12); padding: 0.375rem; z-index: 100; display: none; }
        .dropdown-menu.open { display: block; animation: dropIn 0.15s ease; }
        @keyframes dropIn { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:translateY(0); } }
        .dropdown-item { display: flex; align-items: center; gap: 0.625rem; padding: 0.5rem 0.75rem; border-radius: 6px; font-size: 0.875rem; color: var(--color-text); text-decoration: none; cursor: pointer; transition: background 0.15s ease; border: none; background: none; width: 100%; text-align: left; }
        .dropdown-item:hover { background: var(--color-surface-offset); }
        .dropdown-item.danger { color: var(--color-error); }
        .dropdown-item.danger:hover { background: var(--color-error-light); }
        .dropdown-divider { height: 1px; background: var(--color-divider); margin: 0.375rem 0; }

        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 49; }
        @media (max-width: 1023px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .main-area { margin-left: 0; }
            .page-content { padding: 1.25rem 1rem; }
        }

        [data-theme="dark"] {
            --color-bg:             #0f1117;
            --color-surface:        #161b27;
            --color-surface-2:      #1c2130;
            --color-surface-offset: #1e2435;
            --color-border:         #2a3042;
            --color-divider:        #222839;
            --color-text:           #e2e8f0;
            --color-text-muted:     #8892a4;
            --color-text-faint:     #4a5568;
            --color-primary:        #2dd4bf;
            --color-primary-hover:  #14b8a6;
            --color-primary-light:  rgba(45,212,191,0.12);
            --color-sidebar:        #0d1117;
            --color-sidebar-hover:  #161b27;
            --color-success-light:  rgba(22,163,74,0.15);
            --color-warning-light:  rgba(217,119,6,0.15);
            --color-error-light:    rgba(220,38,38,0.15);
            --color-info-light:     rgba(14,165,233,0.15);
        }

        .truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .section-header { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap; }
        .section-title { font-family: var(--font-display); font-size: 1.125rem; font-weight: 700; }
        .section-subtitle { font-size: 0.875rem; color: var(--color-text-muted); margin-top: 0.25rem; }
        .avatar { border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; color: white; flex-shrink: 0; }
        .search-wrap { position: relative; }
        .search-wrap .search-icon { position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); color: var(--color-text-faint); pointer-events: none; }
        .search-wrap .form-input { padding-left: 2.25rem; }
        .checkbox-input { width: 16px; height: 16px; border-radius: 4px; border: 1.5px solid var(--color-border); cursor: pointer; accent-color: var(--color-primary); }
    </style>
</head>
<body>
<div class="admin-layout">

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <div class="sidebar-logo-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M12 2L4 6v6c0 5.25 3.5 10.14 8 11.35C16.5 22.14 20 17.25 20 12V6L12 2z" fill="white" fill-opacity="0.9"/>
                    <path d="M9 12l2 2 4-4" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div>
                <div style="color:white;font-family:var(--font-display);font-size:0.9375rem;font-weight:700;line-height:1.2;">{{ config('app.name') }}</div>
                <div style="color:var(--color-sidebar-muted);font-size:0.6875rem;margin-top:1px;">Admin Panel</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fa-solid fa-gauge-high"></i></span> Dashboard
            </a>

            <div class="nav-label" style="margin-top:0.75rem;">User Management</div>
            <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fa-solid fa-users"></i></span> Users
            </a>
            <a href="{{ route('admin.roles.index') }}" class="nav-item {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fa-solid fa-shield-halved"></i></span> Roles
            </a>
            <a href="{{ route('admin.permissions.index') }}" class="nav-item {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fa-solid fa-key"></i></span> Permissions
            </a>

            @yield('sidebar-extra')

            <div class="nav-label" style="margin-top:0.75rem;">System</div>
            <a href="{{ route('admin.settings') }}" class="nav-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fa-solid fa-gear"></i></span> Settings
            </a>
            <a href="{{ route('admin.activity') }}" class="nav-item {{ request()->routeIs('admin.activity') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fa-solid fa-list-check"></i></span> Activity Log
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="dropdown" style="display:block;">
                <div class="sidebar-user" onclick="toggleDropdown('user-menu')">
                    <div class="sidebar-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}</div>
                    <div style="flex:1;min-width:0;">
                        <div class="truncate" style="color:white;font-size:0.8125rem;font-weight:500;">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <div class="truncate" style="color:var(--color-sidebar-muted);font-size:0.6875rem;">{{ auth()->user()->email ?? '' }}</div>
                    </div>
                    <i class="fa-solid fa-ellipsis-vertical" style="color:var(--color-sidebar-muted);font-size:0.75rem;flex-shrink:0;"></i>
                </div>
                <div class="dropdown-menu" id="user-menu" style="bottom:calc(100% + 6px);top:auto;left:0;right:0;min-width:unset;">
                    <a href="{{ route('admin.profile') }}" class="dropdown-item"><i class="fa-solid fa-user" style="width:14px;"></i> Profile</a>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item danger"><i class="fa-solid fa-right-from-bracket" style="width:14px;"></i> Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <div class="sidebar-overlay" id="sidebar-overlay" onclick="closeSidebar()"></div>

    <div class="main-area">
        <header class="topbar">
            <button class="topbar-btn" onclick="toggleSidebar()" aria-label="Toggle sidebar">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div>
                <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
                @hasSection('breadcrumb')
                <nav class="breadcrumb">
                    <a href="{{ route('admin.dashboard') }}">Home</a>
                    <i class="fa-solid fa-chevron-right" style="font-size:0.5rem;opacity:0.45;"></i>
                    @yield('breadcrumb')
                </nav>
                @endif
            </div>
            <div class="topbar-right">
                <div class="dropdown">
                    <button class="topbar-btn" onclick="toggleDropdown('notif-menu')" aria-label="Notifications" style="position:relative;">
                        <i class="fa-solid fa-bell"></i>
                        <span style="position:absolute;top:7px;right:7px;width:7px;height:7px;background:var(--color-error);border-radius:50%;border:1.5px solid var(--color-surface);"></span>
                    </button>
                    <div class="dropdown-menu" id="notif-menu" style="width:280px;">
                        <div style="padding:0.625rem 0.75rem;font-size:0.75rem;font-weight:600;color:var(--color-text-muted);text-transform:uppercase;letter-spacing:0.05em;">Notifications</div>
                        <div class="dropdown-divider"></div>
                        <div style="padding:1.5rem;text-align:center;color:var(--color-text-muted);font-size:0.875rem;">
                            <i class="fa-solid fa-bell-slash" style="display:block;font-size:1.5rem;margin-bottom:0.5rem;opacity:0.3;"></i>
                            No new notifications
                        </div>
                    </div>
                </div>
                <button class="topbar-btn" data-theme-toggle aria-label="Toggle dark mode">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>
            </div>
        </header>

        <main class="page-content">
            @if(session('success'))
            <div class="alert alert-success" style="margin-bottom:1.25rem;" role="alert">
                <i class="fa-solid fa-circle-check" style="flex-shrink:0;margin-top:1px;"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-error" style="margin-bottom:1.25rem;" role="alert">
                <i class="fa-solid fa-circle-xmark" style="flex-shrink:0;margin-top:1px;"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif
            @if($errors->any())
            <div class="alert alert-error" style="margin-bottom:1.25rem;" role="alert">
                <i class="fa-solid fa-triangle-exclamation" style="flex-shrink:0;margin-top:1px;"></i>
                <ul style="margin:0;padding-left:1rem;">
                    @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
(function(){
    var btn=document.querySelector('[data-theme-toggle]'),html=document.documentElement;
    var theme='light';
    try{ theme=localStorage.getItem('admin-theme')||(matchMedia('(prefers-color-scheme:dark)').matches?'dark':'light'); }catch(e){}
    html.setAttribute('data-theme',theme); setIcon(theme);
    btn&&btn.addEventListener('click',function(){
        theme=theme==='dark'?'light':'dark';
        html.setAttribute('data-theme',theme);
        try{localStorage.setItem('admin-theme',theme);}catch(e){}
        setIcon(theme);
    });
    function setIcon(t){ if(!btn)return; btn.innerHTML=t==='dark'
        ?'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>'
        :'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>'; }
})();
function toggleSidebar(){document.getElementById('sidebar').classList.toggle('open');document.getElementById('sidebar-overlay').classList.toggle('open');}
function closeSidebar(){document.getElementById('sidebar').classList.remove('open');document.getElementById('sidebar-overlay').classList.remove('open');}
function toggleDropdown(id){var m=document.getElementById(id),o=m.classList.contains('open');document.querySelectorAll('.dropdown-menu.open').forEach(function(x){x.classList.remove('open');});if(!o)m.classList.add('open');}
document.addEventListener('click',function(e){if(!e.target.closest('.dropdown'))document.querySelectorAll('.dropdown-menu.open').forEach(function(m){m.classList.remove('open');});});
</script>
@stack('scripts')
</body>
</html>