<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Updater\GitHubReleaseClient;
use App\Support\Updater\UpdateManager;
use Illuminate\Http\Request;

class SystemUpdateController extends Controller
{
    public function index(UpdateManager $manager)
    {
        return view('admin.system-update', [
            'currentVersion' => Setting::valueFor('app_version', '1.0.0'),
            'checks' => $manager->preflight(),
            'owner' => Setting::valueFor('github_owner', 'muhammadawan2199-tech'),
            'repository' => Setting::valueFor('github_repository', 'School'),
            'tokenSet' => filled(Setting::valueFor('github_token')),
            'release' => session('release'),
        ]);
    }

    public function settings(Request $request)
    {
        $data = $request->validate([
            'github_owner' => ['required', 'regex:/^[A-Za-z0-9_.-]+$/', 'max:100'],
            'github_repository' => ['required', 'regex:/^[A-Za-z0-9_.-]+$/', 'max:100'],
            'github_token' => ['nullable', 'string', 'max:255'],
        ]);

        Setting::put('github_owner', $data['github_owner'], false, 'updates');
        Setting::put('github_repository', $data['github_repository'], false, 'updates');
        if ($request->filled('github_token')) {
            Setting::put('github_token', $data['github_token'], true, 'updates');
        }

        return back()->with('status', 'Update source saved.');
    }

    public function check(GitHubReleaseClient $github)
    {
        try {
            $release = $github->latest();
        } catch (\Throwable $exception) {
            return back()->withErrors(['update' => $exception->getMessage()]);
        }

        return back()->with('release', $release)->with('status', 'Latest release checked.');
    }

    public function apply(Request $request, GitHubReleaseClient $github, UpdateManager $manager)
    {
        $request->validate(['confirm' => ['accepted']]);

        try {
            $release = $github->latest();
            $manager->apply($release);
        } catch (\Throwable $exception) {
            report($exception);
            return back()->withErrors(['update' => 'Update failed and rollback was attempted: '.$exception->getMessage()]);
        }

        return redirect()->route('admin.system-update.index')->with('status', 'System updated successfully.');
    }
}
