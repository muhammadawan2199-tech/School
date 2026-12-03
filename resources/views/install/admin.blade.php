@extends('install.layout')
@section('step', 'Step 3 of 3 · Super Admin')
@section('content')
    <p class="text-sm text-slate-500 mb-4">Create the first Super Admin account. After this step the installer locks itself permanently.</p>
    <form method="POST" action="{{ route('install.admin.save') }}" class="space-y-3">
        @csrf
        <input name="name" value="{{ old('name') }}" placeholder="Full name" class="w-full border rounded px-3 py-2" required>
        <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" class="w-full border rounded px-3 py-2" required>
        <input name="username" value="{{ old('username', 'admin') }}" placeholder="Username" class="w-full border rounded px-3 py-2" required>
        <input name="password" type="password" placeholder="Password (8+ chars, upper, lower, number)" class="w-full border rounded px-3 py-2" required>
        <input name="password_confirmation" type="password" placeholder="Confirm password" class="w-full border rounded px-3 py-2" required>
        <button class="bg-slate-900 text-white rounded px-4 py-2">Finish installation</button>
    </form>
@endsection
