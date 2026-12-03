<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Only creates defaults that do not already exist, so an update never
     * overwrites values the school has configured.
     */
    public function run(): void
    {
        $defaults = [
            ['school_name', 'My School', 'school'],
            ['tagline', '', 'school'],
            ['address', '', 'school'],
            ['phone', '', 'school'],
            ['email', '', 'school'],
            ['website', '', 'school'],
            ['logo', '', 'school'],
            ['currency_code', 'PKR', 'school'],
            ['currency_symbol', 'Rs', 'school'],
            ['timezone', 'Asia/Karachi', 'school'],
            ['date_format', 'd M Y', 'school'],
            ['mail_host', '', 'mail'],
            ['mail_port', '587', 'mail'],
            ['mail_username', '', 'mail'],
            ['mail_encryption', 'tls', 'mail'],
            ['mail_from_address', '', 'mail'],
            ['mail_from_name', '', 'mail'],
            ['app_version', '1.0.0', 'system'],
        ];

        foreach ($defaults as [$key, $value, $group]) {
            if (! Setting::query()->where('key', $key)->exists()) {
                Setting::put($key, $value, false, $group);
            }
        }
    }
}
