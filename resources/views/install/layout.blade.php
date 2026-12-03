<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Install · School Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-xl bg-white rounded-xl shadow p-6">
    <div class="flex items-center justify-between mb-5">
        <h1 class="text-lg font-bold">School Management System</h1>
        <span class="text-xs text-slate-500">@yield('step')</span>
    </div>
    @if($errors->any())
        <div class="mb-4 rounded bg-red-100 text-red-700 px-3 py-2 text-sm">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif
    @yield('content')
</div>
</body>
</html>
