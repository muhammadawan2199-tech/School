<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $roleCounts = Role::query()
            ->withCount('users')
            ->orderBy('id')
            ->get(['id', 'name', 'label']);

        return view('dashboard', [
            'totalUsers' => User::query()->count(),
            'activeUsers' => User::query()->where('is_active', true)->count(),
            'roleCounts' => $roleCounts,
            'recentActivity' => ActivityLog::query()->latest('created_at')->limit(8)->get(),
            'version' => Setting::valueFor('app_version', '1.0.0'),
            'needsSetup' => Setting::valueFor('school_name', 'My School') === 'My School',
        ]);
    }
}
