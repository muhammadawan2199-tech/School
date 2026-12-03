@extends('layouts.app')
@section('title', 'Settings')
@section('content')
<div class="max-w-3xl space-y-6">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <section class="bg-white rounded-lg shadow p-5 space-y-4">
            <h2 class="font-semibold text-lg">School Profile</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <label class="block sm:col-span-2 text-sm">School Name
                    <input name="school_name" value="{{ old('school_name', $settings['school_name']) }}" class="mt-1 w-full border rounded px-3 py-2" required>
                </label>
                <label class="block sm:col-span-2 text-sm">Tagline
                    <input name="tagline" value="{{ old('tagline', $settings['tagline']) }}" class="mt-1 w-full border rounded px-3 py-2">
                </label>
                <label class="block text-sm">Phone
                    <input name="phone" value="{{ old('phone', $settings['phone']) }}" class="mt-1 w-full border rounded px-3 py-2">
                </label>
                <label class="block text-sm">Email
                    <input name="email" type="email" value="{{ old('email', $settings['email']) }}" class="mt-1 w-full border rounded px-3 py-2">
                </label>
                <label class="block text-sm">Website
                    <input name="website" value="{{ old('website', $settings['website']) }}" placeholder="https://" class="mt-1 w-full border rounded px-3 py-2">
                </label>
                <label class="block text-sm">Timezone
                    <select name="timezone" class="mt-1 w-full border rounded px-3 py-2">
                        @foreach($timezones as $tz)
                            <option value="{{ $tz }}" @selected(old('timezone', $settings['timezone']) === $tz)>{{ $tz }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm">Currency Code
                    <input name="currency_code" value="{{ old('currency_code', $settings['currency_code']) }}" class="mt-1 w-full border rounded px-3 py-2" required>
                </label>
                <label class="block text-sm">Currency Symbol
                    <input name="currency_symbol" value="{{ old('currency_symbol', $settings['currency_symbol']) }}" class="mt-1 w-full border rounded px-3 py-2" required>
                </label>
                <label class="block text-sm">Date Format
                    <select name="date_format" class="mt-1 w-full border rounded px-3 py-2">
                        @foreach(['d M Y', 'd/m/Y', 'm/d/Y', 'Y-m-d'] as $format)
                            <option value="{{ $format }}" @selected(old('date_format', $settings['date_format']) === $format)>{{ now()->format($format) }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block sm:col-span-2 text-sm">Address
                    <textarea name="address" rows="2" class="mt-1 w-full border rounded px-3 py-2">{{ old('address', $settings['address']) }}</textarea>
                </label>
                <div class="sm:col-span-2 text-sm">
                    <label class="block">Logo (PNG/JPG, max 2 MB)
                        <input type="file" name="logo" accept="image/*" class="mt-1 w-full border rounded px-3 py-2">
                    </label>
                    @if($settings['logo'])
                        <div class="mt-2 flex items-center gap-3">
                            <img src="{{ asset('storage/'.$settings['logo']) }}" alt="Logo" class="h-12 object-contain">
                            <label class="flex items-center gap-2"><input type="checkbox" name="remove_logo" value="1"> Remove logo</label>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section class="bg-white rounded-lg shadow p-5 space-y-4">
            <h2 class="font-semibold text-lg">Mail (SMTP)</h2>
            <p class="text-xs text-slate-500">Stored in the database. The password is encrypted.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <label class="block text-sm">SMTP Host
                    <input name="mail_host" value="{{ old('mail_host', $settings['mail_host']) }}" class="mt-1 w-full border rounded px-3 py-2">
                </label>
                <label class="block text-sm">Port
                    <input name="mail_port" value="{{ old('mail_port', $settings['mail_port']) }}" class="mt-1 w-full border rounded px-3 py-2">
                </label>
                <label class="block text-sm">Username
                    <input name="mail_username" value="{{ old('mail_username', $settings['mail_username']) }}" class="mt-1 w-full border rounded px-3 py-2">
                </label>
                <label class="block text-sm">Password
                    <input name="mail_password" type="password" placeholder="{{ $settings['mail_password_set'] ? 'Saved. Leave blank to keep.' : 'Enter SMTP password' }}" class="mt-1 w-full border rounded px-3 py-2" autocomplete="new-password">
                </label>
                <label class="block text-sm">Encryption
                    <select name="mail_encryption" class="mt-1 w-full border rounded px-3 py-2">
                        @foreach(['tls', 'ssl', 'none'] as $enc)
                            <option value="{{ $enc }}" @selected(old('mail_encryption', $settings['mail_encryption']) === $enc)>{{ strtoupper($enc) }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm">From Name
                    <input name="mail_from_name" value="{{ old('mail_from_name', $settings['mail_from_name']) }}" class="mt-1 w-full border rounded px-3 py-2">
                </label>
                <label class="block sm:col-span-2 text-sm">From Address
                    <input name="mail_from_address" type="email" value="{{ old('mail_from_address', $settings['mail_from_address']) }}" class="mt-1 w-full border rounded px-3 py-2">
                </label>
            </div>
        </section>

        <button class="bg-slate-900 text-white rounded px-5 py-2 font-medium">Save Settings</button>
    </form>

    <form method="POST" action="{{ route('admin.settings.test-mail') }}" class="bg-white rounded-lg shadow p-5 flex flex-col sm:flex-row gap-3 sm:items-end">
        @csrf
        <label class="block flex-1 text-sm">Send a test email to
            <input name="test_email" type="email" value="{{ old('test_email', auth()->user()->email) }}" class="mt-1 w-full border rounded px-3 py-2" required>
        </label>
        <button class="bg-indigo-600 text-white rounded px-4 py-2 font-medium">Send Test</button>
    </form>
</div>
@endsection
