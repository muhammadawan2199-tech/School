@extends('layouts.app')
@section('title', 'System Update')
@section('content')
<div class="max-w-3xl space-y-6">
    <section class="bg-white rounded-lg shadow p-5">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-slate-500">Installed version</div>
                <div class="text-2xl font-bold">v{{ $currentVersion }}</div>
            </div>
            <form method="POST" action="{{ route('admin.system-update.check') }}">
                @csrf
                <button class="bg-slate-900 text-white rounded px-4 py-2">Check for updates</button>
            </form>
        </div>

        @if($release)
            <div class="mt-5 border-t pt-4">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-semibold">Latest release: {{ $release['tag'] }}</div>
                        <div class="text-xs text-slate-500">Published {{ $release['published_at'] ? \Carbon\Carbon::parse($release['published_at'])->diffForHumans() : 'unknown' }}</div>
                    </div>
                    @if(version_compare($release['version'], $currentVersion, '>'))
                        <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">Update available</span>
                    @else
                        <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded">Up to date</span>
                    @endif
                </div>
                @if($release['notes'])
                    <pre class="mt-3 bg-slate-50 rounded p-3 text-xs whitespace-pre-wrap">{{ $release['notes'] }}</pre>
                @endif

                @if(version_compare($release['version'], $currentVersion, '>'))
                    @php($ready = collect($checks)->every(fn ($c) => $c['passed']))
                    <form method="POST" action="{{ route('admin.system-update.apply') }}" class="mt-4 space-y-3" onsubmit="return confirm('Apply update {{ $release['tag'] }}? The site enters maintenance mode for a few minutes.')">
                        @csrf
                        <label class="flex items-start gap-2 text-sm">
                            <input type="checkbox" name="confirm" value="1" required class="mt-1">
                            <span>I have a recent database backup. The updater backs up code, keeps .env and uploads, runs migrations, and rolls back automatically if anything fails.</span>
                        </label>
                        <button class="bg-green-600 text-white rounded px-4 py-2 {{ $ready ? '' : 'opacity-50 cursor-not-allowed' }}" {{ $ready ? '' : 'disabled' }}>Download &amp; apply update</button>
                        @unless($ready)
                            <p class="text-xs text-red-600">Fix the failed preflight checks below before updating.</p>
                        @endunless
                    </form>
                @endif
            </div>
        @endif
    </section>

    <section class="bg-white rounded-lg shadow p-5">
        <h2 class="font-semibold mb-3">Preflight checks</h2>
        <ul class="text-sm space-y-1">
            @foreach($checks as $check)
                <li class="{{ $check['passed'] ? 'text-green-600' : 'text-red-600' }}">{{ $check['passed'] ? '✓' : '✗' }} {{ $check['label'] }}</li>
            @endforeach
        </ul>
        <p class="text-xs text-slate-500 mt-3">If Composer is not available on your hosting, apply updates manually: upload the new release, run <code>composer install --no-dev</code> and <code>php artisan migrate --force</code> over SSH.</p>
    </section>

    <section class="bg-white rounded-lg shadow p-5">
        <h2 class="font-semibold mb-3">Update source (GitHub)</h2>
        <form method="POST" action="{{ route('admin.system-update.settings') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            @method('PUT')
            <label class="block text-sm">Owner
                <input name="github_owner" value="{{ old('github_owner', $owner) }}" class="mt-1 w-full border rounded px-3 py-2" required>
            </label>
            <label class="block text-sm">Repository
                <input name="github_repository" value="{{ old('github_repository', $repository) }}" class="mt-1 w-full border rounded px-3 py-2" required>
            </label>
            <label class="block sm:col-span-2 text-sm">Access token (only needed for private repositories, stored encrypted)
                <input name="github_token" type="password" placeholder="{{ $tokenSet ? 'Saved. Leave blank to keep.' : 'ghp_...' }}" class="mt-1 w-full border rounded px-3 py-2" autocomplete="new-password">
            </label>
            <div class="sm:col-span-2">
                <button class="bg-slate-900 text-white rounded px-4 py-2">Save source</button>
            </div>
        </form>
    </section>
</div>
@endsection
