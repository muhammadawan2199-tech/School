@extends('install.layout')
@section('step', 'Complete')
@section('content')
    <div class="text-center py-6">
        <div class="text-green-600 text-4xl mb-3">✓</div>
        <h2 class="font-semibold text-lg mb-2">Installation complete</h2>
        <p class="text-sm text-slate-500 mb-5">The installer is now locked. Sign in and set the school name, logo, currency and SMTP from Settings.</p>
        <a href="{{ route('login') }}" class="inline-block bg-slate-900 text-white rounded px-5 py-2">Go to login</a>
    </div>
@endsection
