<?php

use App\Http\Controllers\AdminQueueController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/settings/video', [SettingController::class, 'publicVideo'])->name('settings.video.public');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::put('/settings/video', [SettingController::class, 'updateVideo'])->name('settings.video.update');

    // Route lama untuk API (opsional jika sudah pakai axios langsung ke service-queue)
    Route::post('/admin/call', [AdminQueueController::class, 'callNext']);
});
