<?php

use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SystemUpdateController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Install\InstallController;
use Illuminate\Support\Facades\Route;

Route::middleware('block.installed')->prefix('install')->name('install.')->group(function () {
    Route::get('/', [InstallController::class, 'requirements'])->name('requirements');
    Route::get('/database', [InstallController::class, 'database'])->name('database');
    Route::post('/database', [InstallController::class, 'saveDatabase'])->name('database.save');
    Route::get('/admin', [InstallController::class, 'admin'])->name('admin');
    Route::post('/admin', [InstallController::class, 'saveAdmin'])->name('admin.save');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:6,1')->name('login.submit');
});

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('permission:dashboard.view')->name('dashboard');

    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/settings', [SettingController::class, 'edit'])->middleware('permission:settings.view')->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->middleware('permission:settings.update')->name('settings.update');
        Route::post('/settings/test-mail', [SettingController::class, 'testMail'])->middleware('permission:settings.update')->name('settings.test-mail');

        Route::middleware('permission:system.update')->prefix('system-update')->name('system-update.')->group(function () {
            Route::get('/', [SystemUpdateController::class, 'index'])->name('index');
            Route::put('/settings', [SystemUpdateController::class, 'settings'])->name('settings');
            Route::post('/check', [SystemUpdateController::class, 'check'])->name('check');
            Route::post('/apply', [SystemUpdateController::class, 'apply'])->name('apply');
        });
    });
});
