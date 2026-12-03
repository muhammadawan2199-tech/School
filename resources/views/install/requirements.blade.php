@extends('install.layout')
@section('step', 'Step 1 of 3 · Server check')
@section('content')
    <h2 class="font-semibold mb-2">PHP</h2>
    <p class="text-sm mb-4 {{ $report['php']['passed'] ? 'text-green-600' : 'text-red-600' }}">
        {{ $report['php']['passed'] ? '✓' : '✗' }} {{ $report['php']['label'] }} (current {{ $report['php']['current'] }})
    </p>

    <h2 class="font-semibold mb-2">PHP extensions</h2>
    <ul class="grid grid-cols-2 sm:grid-cols-3 gap-1 text-sm mb-4">
        @foreach($report['extensions'] as $item)
            <li class="{{ $item['passed'] ? 'text-green-600' : 'text-red-600' }}">{{ $item['passed'] ? '✓' : '✗' }} {{ $item['label'] }}</li>
        @endforeach
    </ul>

    <h2 class="font-semibold mb-2">Write permissions</h2>
    <ul class="text-sm mb-6 space-y-1">
        @foreach($report['permissions'] as $item)
            <li class="{{ $item['passed'] ? 'text-green-600' : 'text-red-600' }}">{{ $item['passed'] ? '✓' : '✗' }} {{ $item['label'] }}</li>
        @endforeach
    </ul>

    @if($allPassed)
        <a href="{{ route('install.database') }}" class="inline-block bg-slate-900 text-white rounded px-4 py-2">Continue</a>
    @else
        <p class="text-red-600 text-sm">Fix the items marked ✗ (enable the PHP extension in hPanel → PHP Configuration, or set folder permission to 755), then reload this page.</p>
    @endif
@endsection
