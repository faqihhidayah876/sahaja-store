<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\SahajaIdController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\User;
use Illuminate\Support\Facades\Route;

// Public Storefront
Route::get('/', [StorefrontController::class, 'index'])->name('store.index');
Route::get('/apps/{slug}', [StorefrontController::class, 'show'])->name('store.show');
Route::get('/apps/{slug}/download', [DownloadController::class, 'redirect'])
    ->middleware('throttle:30,1')
    ->name('store.download');
Route::get('/search', [StorefrontController::class, 'search'])->name('store.search');

// SSO SAHAJA ID
Route::get('/auth/sahaja-id/redirect', [SahajaIdController::class, 'redirect'])->name('auth.sahaja.redirect');
Route::get('/auth/sahaja-id/callback', [SahajaIdController::class, 'callback'])
    ->middleware('throttle:10,1')
    ->name('auth.sahaja.callback');
Route::post('/logout', [SahajaIdController::class, 'logout'])->name('logout');

// User (auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [User\DashboardController::class, 'index'])->name('user.dashboard');

    // GET form: tanpa throttle (cuma tampilan form, aman)
    Route::get('/upload', [User\AppController::class, 'create'])
        ->name('user.apps.create');
    // POST submit: 60 submit/jam (cukup untuk batch upload, tetap anti-spam)
    Route::post('/upload', [User\AppController::class, 'store'])
        ->middleware('throttle:60,60')
        ->name('user.apps.store');
    Route::get('/apps/{id}/edit', [User\AppController::class, 'edit'])
        ->whereNumber('id')
        ->name('user.apps.edit');
    Route::put('/apps/{id}', [User\AppController::class, 'update'])
        ->middleware('throttle:60,60')
        ->whereNumber('id')
        ->name('user.apps.update');
    Route::delete('/apps/{id}', [User\AppController::class, 'destroy'])
        ->whereNumber('id')
        ->name('user.apps.destroy');
});

// Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/apps', [Admin\AppController::class, 'index'])->name('apps.index');
    Route::get('/apps/{id}', [Admin\AppController::class, 'show'])
        ->whereNumber('id')
        ->name('apps.show');
    Route::post('/apps/{app}/approve', [Admin\ModerationController::class, 'approve'])
        ->whereNumber('app')
        ->name('apps.approve');
    Route::post('/apps/{app}/reject', [Admin\ModerationController::class, 'reject'])
        ->whereNumber('app')
        ->name('apps.reject');
    Route::post('/apps/{app}/takedown', [Admin\ModerationController::class, 'takedown'])
        ->whereNumber('app')
        ->name('apps.takedown');
    Route::post('/apps/{app}/restore', [Admin\ModerationController::class, 'restore'])
        ->whereNumber('app')
        ->name('apps.restore');
    Route::delete('/apps/{app}', [Admin\ModerationController::class, 'delete'])
        ->whereNumber('app')
        ->name('apps.delete');
    Route::get('/logs', [Admin\ModerationController::class, 'logs'])->name('logs.index');
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
});
