<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class SettingsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (! file_exists(storage_path('app/installed.lock'))) {
            return;
        }

        try {
            if (! Schema::hasTable('settings')) {
                return;
            }
        } catch (\Throwable) {
            return;
        }

        $schoolName = Setting::valueFor('school_name', config('app.name'));
        $timezone = Setting::valueFor('timezone', config('app.timezone'));

        config([
            'app.name' => $schoolName,
            'app.timezone' => $timezone,
        ]);
        date_default_timezone_set($timezone);

        if (Setting::valueFor('mail_host')) {
            $encryption = Setting::valueFor('mail_encryption', 'tls');
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.transport' => 'smtp',
                'mail.mailers.smtp.scheme' => $encryption === 'none' ? null : $encryption,
                'mail.mailers.smtp.host' => Setting::valueFor('mail_host'),
                'mail.mailers.smtp.port' => (int) Setting::valueFor('mail_port', 587),
                'mail.mailers.smtp.username' => Setting::valueFor('mail_username'),
                'mail.mailers.smtp.password' => Setting::valueFor('mail_password'),
                'mail.from.address' => Setting::valueFor('mail_from_address', 'no-reply@example.com'),
                'mail.from.name' => Setting::valueFor('mail_from_name', $schoolName),
            ]);
        }
    }
}
