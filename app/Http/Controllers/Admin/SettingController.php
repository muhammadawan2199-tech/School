<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    private const PLAIN_KEYS = [
        'school' => ['school_name', 'tagline', 'address', 'phone', 'email', 'website', 'currency_code', 'currency_symbol', 'timezone', 'date_format'],
        'mail' => ['mail_host', 'mail_port', 'mail_username', 'mail_encryption', 'mail_from_address', 'mail_from_name'],
    ];

    public function edit()
    {
        $values = [];
        foreach (self::PLAIN_KEYS as $keys) {
            foreach ($keys as $key) {
                $values[$key] = Setting::valueFor($key, '');
            }
        }

        $values['logo'] = Setting::valueFor('logo', '');
        $values['mail_password_set'] = filled(Setting::valueFor('mail_password'));

        return view('admin.settings', [
            'settings' => $values,
            'timezones' => timezone_identifiers_list(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'school_name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:150'],
            'website' => ['nullable', 'url', 'max:150'],
            'currency_code' => ['required', 'string', 'max:5'],
            'currency_symbol' => ['required', 'string', 'max:5'],
            'timezone' => ['required', Rule::in(timezone_identifiers_list())],
            'date_format' => ['required', Rule::in(['d M Y', 'd/m/Y', 'm/d/Y', 'Y-m-d'])],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
            'mail_host' => ['nullable', 'string', 'max:150'],
            'mail_port' => ['nullable', 'integer', 'between:1,65535'],
            'mail_username' => ['nullable', 'string', 'max:150'],
            'mail_password' => ['nullable', 'string', 'max:255'],
            'mail_encryption' => ['nullable', Rule::in(['tls', 'ssl', 'none'])],
            'mail_from_address' => ['nullable', 'email', 'max:150'],
            'mail_from_name' => ['nullable', 'string', 'max:120'],
        ]);

        foreach (self::PLAIN_KEYS as $group => $keys) {
            foreach ($keys as $key) {
                Setting::put($key, $data[$key] ?? '', false, $group);
            }
        }

        if ($request->filled('mail_password')) {
            Setting::put('mail_password', $data['mail_password'], true, 'mail');
        }

        $currentLogo = Setting::valueFor('logo');
        if ($request->boolean('remove_logo') && $currentLogo) {
            Storage::disk('public')->delete($currentLogo);
            Setting::put('logo', '', false, 'school');
        }

        if ($request->hasFile('logo')) {
            if ($currentLogo) {
                Storage::disk('public')->delete($currentLogo);
            }
            Setting::put('logo', $request->file('logo')->store('branding', 'public'), false, 'school');
        }

        Artisan::call('config:clear');
        ActivityLog::record('settings.updated');

        return redirect()->route('admin.settings.edit')->with('status', 'Settings saved successfully.');
    }

    public function testMail(Request $request)
    {
        $data = $request->validate(['test_email' => ['required', 'email']]);

        if (! Setting::valueFor('mail_host')) {
            return back()->withErrors(['test_email' => 'Save the SMTP settings first.']);
        }

        try {
            Mail::raw(
                'This is a test email from '.config('app.name').'. Your SMTP settings are working.',
                fn ($message) => $message->to($data['test_email'])->subject('SMTP test - '.config('app.name')),
            );
        } catch (\Throwable $exception) {
            report($exception);
            return back()->withErrors(['test_email' => 'Email failed: '.$exception->getMessage()]);
        }

        ActivityLog::record('settings.mail_test', null, null, ['to' => $data['test_email']]);

        return back()->with('status', 'Test email sent to '.$data['test_email'].'.');
    }
}
