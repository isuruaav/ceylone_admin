<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'       => User::count(),
            'total_roles'       => Role::count(),
            'total_permissions' => Permission::count(),
            'new_users_today'   => User::whereDate('created_at', today())->count(),
        ];

        $recentUsers = User::with('roles')->latest()->take(6)->get();
        $roles = Role::withCount(['permissions', 'users'])->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'roles'));
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function activity()
    {
        $activities = ActivityLog::with('causer')
            ->latest()
            ->paginate(20);

        return view('admin.activity', compact('activities'));
    }

    public function clearActivity()
    {
        ActivityLog::truncate();

        return redirect()->route('admin.activity')
            ->with('success', 'Activity log cleared successfully.');
    }

    public function profile()
    {
        return view('admin.profile');
    }
}