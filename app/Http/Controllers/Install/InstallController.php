<?php

namespace App\Http\Controllers\Install;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Support\Installer\EnvWriter;
use App\Support\Installer\RequirementsChecker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Password;

class InstallController extends Controller
{
    public function requirements(RequirementsChecker $checker)
    {
        return view('install.requirements', [
            'report' => $checker->report(),
            'allPassed' => $checker->allPassed(),
        ]);
    }

    public function database(RequirementsChecker $checker)
    {
        if (! $checker->allPassed()) {
            return redirect('/install')->withErrors(['requirements' => 'Fix all failed server checks before continuing.']);
        }

        return view('install.database');
    }

    public function saveDatabase(Request $request, RequirementsChecker $checker, EnvWriter $envWriter)
    {
        if (! $checker->allPassed()) {
            return redirect('/install')->withErrors(['requirements' => 'Server requirements are not satisfied.']);
        }

        $data = $request->validate([
            'db_host' => ['required', 'string', 'max:255'],
            'db_port' => ['required', 'integer', 'between:1,65535'],
            'db_database' => ['required', 'string', 'max:100'],
            'db_username' => ['required', 'string', 'max:100'],
            'db_password' => ['nullable', 'string', 'max:255'],
        ]);

        $connection = [
            'driver' => 'mysql',
            'host' => $data['db_host'],
            'port' => (int) $data['db_port'],
            'database' => $data['db_database'],
            'username' => $data['db_username'],
            'password' => $data['db_password'] ?? '',
            'unix_socket' => '',
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? [\PDO::ATTR_TIMEOUT => 5] : [],
        ];

        try {
            Config::set('database.connections.install_test', $connection);
            DB::purge('install_test');
            DB::connection('install_test')->getPdo();
        } catch (\Throwable $exception) {
            report($exception);
            return back()->withInput($request->except('db_password'))->withErrors([
                'database' => 'MySQL connection failed. Check the host, database, username, password and user privileges.',
            ]);
        }

        try {
            $envWriter->write([
                'DB_CONNECTION' => 'mysql',
                'DB_HOST' => $data['db_host'],
                'DB_PORT' => $data['db_port'],
                'DB_DATABASE' => $data['db_database'],
                'DB_USERNAME' => $data['db_username'],
                'DB_PASSWORD' => $data['db_password'] ?? '',
                'SESSION_DRIVER' => 'database',
                'CACHE_STORE' => 'database',
                'QUEUE_CONNECTION' => 'database',
            ]);

            Config::set('database.default', 'mysql');
            Config::set('database.connections.mysql', $connection);
            DB::purge('mysql');
            DB::setDefaultConnection('mysql');

            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('db:seed', ['--force' => true]);
        } catch (\Throwable $exception) {
            report($exception);
            return back()->withInput($request->except('db_password'))->withErrors([
                'database' => 'The database connected, but table setup failed. Check storage/logs/laravel.log for the exact error.',
            ]);
        }

        return redirect('/install/admin');
    }

    public function admin()
    {
        try {
            if (! Schema::hasTable('users') || ! Schema::hasTable('roles')) {
                return redirect('/install/database')->withErrors(['database' => 'Complete database setup first.']);
            }
        } catch (\Throwable) {
            return redirect('/install/database')->withErrors(['database' => 'Database is not ready.']);
        }

        return view('install.admin');
    }

    public function saveAdmin(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'username' => ['required', 'alpha_dash', 'min:3', 'max:60', 'unique:users,username'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()],
        ]);

        try {
            DB::transaction(function () use ($data) {
                $adminRole = Role::query()->where('name', 'admin')->firstOrFail();

                User::query()->create([
                    'role_id' => $adminRole->id,
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'username' => $data['username'],
                    'password' => Hash::make($data['password']),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]);
            });

            $lockContents = json_encode([
                'installed_at' => now()->toIso8601String(),
                'version' => '1.0.0',
            ], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);

            if (file_put_contents(storage_path('app/installed.lock'), $lockContents, LOCK_EX) === false) {
                throw new \RuntimeException('Could not create the installation lock file.');
            }

            Artisan::call('optimize:clear');
        } catch (\Throwable $exception) {
            report($exception);
            return back()->withInput($request->except(['password', 'password_confirmation']))->withErrors([
                'admin' => 'Could not finish installation. Check storage/logs/laravel.log.',
            ]);
        }

        return view('install.done');
    }
}
