<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
@php($logo = \App\Models\Setting::valueFor('logo'))
<div class="min-h-screen md:flex">
    <aside class="w-full md:w-64 bg-slate-900 text-slate-200 md:min-h-screen">
        <div class="flex items-center justify-between px-4 py-4 border-b border-slate-800">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-w-0">
                @if($logo)
                    <img src="{{ asset('storage/'.$logo) }}" alt="Logo" class="h-9 w-9 rounded object-cover bg-white">
                @endif
                <span class="font-bold truncate">{{ config('app.name') }}</span>
            </a>
            <button type="button" class="md:hidden p-2" onclick="document.getElementById('nav').classList.toggle('hidden')" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
        <nav id="nav" class="hidden md:block p-3 space-y-1 text-sm">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800' }}">Dashboard</a>
            @if(auth()->user()->hasRole('admin'))
                <a href="{{ route('admin.settings.edit') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.settings.*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800' }}">Settings</a>
                <a href="{{ route('admin.system-update.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('admin.system-update.*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800' }}">System Update</a>
            @endif
        </nav>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b px-6 py-3 flex items-center justify-between">
            <h1 class="font-semibold">@yield('title', 'Dashboard')</h1>
            <div class="flex items-center gap-4 text-sm">
                <span class="text-slate-500">{{ auth()->user()->name }} · {{ auth()->user()->role?->label }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-600 hover:underline">Logout</button>
                </form>
            </div>
        </header>

        <main class="p-6">
            @if(session('status'))
                <div class="mb-4 rounded bg-green-100 text-green-800 px-4 py-2 text-sm">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded bg-red-100 text-red-700 px-4 py-2 text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
