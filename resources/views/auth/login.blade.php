<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
@php($logo = \App\Models\Setting::valueFor('logo'))
<div class="w-full max-w-sm bg-white rounded-xl shadow p-6">
    @if($logo)
        <img src="{{ asset('storage/'.$logo) }}" alt="Logo" class="h-16 mx-auto mb-3 object-contain">
    @endif
    <h1 class="text-xl font-bold text-center mb-1">{{ config('app.name') }}</h1>
    <p class="text-center text-slate-500 text-sm mb-5">Sign in to continue</p>

    @if($errors->any())
        <div class="mb-4 rounded bg-red-100 text-red-700 px-3 py-2 text-sm">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}" class="space-y-3">
        @csrf
        <input name="login" value="{{ old('login') }}" placeholder="Email or username" class="w-full border rounded px-3 py-2" required autofocus>
        <input name="password" type="password" placeholder="Password" class="w-full border rounded px-3 py-2" required>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" value="1"> Remember me
        </label>
        <button class="w-full bg-slate-900 text-white rounded py-2 font-medium">Sign in</button>
    </form>
</div>
</body>
</html>
