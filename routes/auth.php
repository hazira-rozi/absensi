<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PresenceQrController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\Admin\PresenceAdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

/*
|--------------------------------------------------------------------------
| Web Routes for Presence App
|--------------------------------------------------------------------------
*/

// 🔹 Redirect root to dashboard (if logged in) or login
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// 🔹 Dashboard (Admin Home)
Route::get('/dashboard', [PresenceAdminController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// 🔹 Show Dynamic QR for Presence
Route::get('/qr', [PresenceQrController::class, 'show'])
    ->middleware(['auth'])
    ->name('qr.show');

// 🔹 Endpoint for students scanning QR (mobile view)
Route::get('/presence', [PresenceController::class, 'showForm'])
    ->name('presence.form');

// 🔹 Store student presence
Route::post('/presence', [PresenceController::class, 'store'])
    ->name('presence.store');

// 🔹 Admin panel: View and manage all presences
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/presences', [PresenceAdminController::class, 'index'])
        ->name('admin.presences');
    Route::get('/presences/{id}', [PresenceAdminController::class, 'show'])
        ->name('admin.presences.show');
});

// 🔹 Authentication Routes (Login, Register, Logout)
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/register', [RegisteredUserController::class, 'create'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('guest');
