@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    @if($needsSetup && auth()->user()->hasRole('admin'))
        <div class="mb-6 rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Set your school name, logo, currency and SMTP from
            <a href="{{ route('admin.settings.edit') }}" class="font-semibold underline">Settings</a>.
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-5">
            <div class="text-sm text-slate-500">Total Users</div>
            <div class="text-3xl font-bold mt-1">{{ $totalUsers }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-5">
            <div class="text-sm text-slate-500">Active Users</div>
            <div class="text-3xl font-bold mt-1">{{ $activeUsers }}</div>
        </div>
        @foreach($roleCounts->whereIn('name', ['teacher', 'student']) as $role)
            <div class="bg-white rounded-lg shadow p-5">
                <div class="text-sm text-slate-500">{{ $role->label }}s</div>
                <div class="text-3xl font-bold mt-1">{{ $role->users_count }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-6">
        <div class="bg-white rounded-lg shadow p-5">
            <h2 class="font-semibold mb-3">Users by role</h2>
            <table class="w-full text-sm">
                @foreach($roleCounts as $role)
                    <tr class="border-t">
                        <td class="py-2">{{ $role->label }}</td>
                        <td class="py-2 text-right font-medium">{{ $role->users_count }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
        <div class="bg-white rounded-lg shadow p-5">
            <h2 class="font-semibold mb-3">Recent activity</h2>
            @forelse($recentActivity as $log)
                <div class="border-t py-2 text-sm flex justify-between gap-3">
                    <span>{{ $log->action }}</span>
                    <span class="text-slate-400 whitespace-nowrap">{{ $log->created_at?->diffForHumans() }}</span>
                </div>
            @empty
                <p class="text-sm text-slate-500">No activity yet.</p>
            @endforelse
        </div>
    </div>

    <p class="mt-6 text-xs text-slate-400">System version {{ $version }}</p>
@endsection
