@extends('install.layout')
@section('step', 'Step 2 of 3 · MySQL')
@section('content')
    <p class="text-sm text-slate-500 mb-4">Create an empty MySQL database and user in your hosting panel first. The installer verifies the connection, saves the details to <code>.env</code> and creates every table.</p>
    <form method="POST" action="{{ route('install.database.save') }}" class="space-y-3">
        @csrf
        <div class="grid grid-cols-3 gap-3">
            <input name="db_host" value="{{ old('db_host', '127.0.0.1') }}" placeholder="Host" class="col-span-2 border rounded px-3 py-2" required>
            <input name="db_port" value="{{ old('db_port', '3306') }}" placeholder="Port" class="border rounded px-3 py-2" required>
        </div>
        <input name="db_database" value="{{ old('db_database') }}" placeholder="Database name" class="w-full border rounded px-3 py-2" required>
        <input name="db_username" value="{{ old('db_username') }}" placeholder="Database user" class="w-full border rounded px-3 py-2" required>
        <input name="db_password" type="password" placeholder="Database password" class="w-full border rounded px-3 py-2">
        <button class="bg-slate-900 text-white rounded px-4 py-2">Test connection &amp; create tables</button>
    </form>
@endsection
