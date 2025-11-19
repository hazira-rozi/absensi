<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PresenceAdminController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\PresenceQrController;
use App\Http\Controllers\GoController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes for Presence App
|--------------------------------------------------------------------------
| This app manages attendance with dynamic encrypted QR codes.
| - Admin (Guru/Tendik) generates dynamic QR every 5 minutes.
| - Siswa scans QR using mobile app (webview, pre-registered device).
| - Admin can monitor and update presences.
|--------------------------------------------------------------------------
*/

// =======================================================
// ROOT REDIRECT
// =======================================================
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// =======================================================
// SIMPLE LOGIN SYSTEM (for Admin/Guru/Tendik)
// =======================================================

// Show login form
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

// Handle login
Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    return back()->withErrors([
        'email' => 'Invalid credentials.',
    ]);
})->middleware('guest');

// Handle logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

// =======================================================
// AUTHENTICATED USER ROUTES
// =======================================================
Route::middleware(['auth'])->group(function () {

    // --------------------------
    // DASHBOARD (Admin / Guru)
    // --------------------------
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // --------------------------
    // PROFILE (Optional)
    // --------------------------
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // --------------------------
    // PRESENCE SYSTEM
    // --------------------------

    // Show dynamic encrypted QR (auto-refresh 5 minutes)
    Route::get('/qr', [PresenceQrController::class, 'show'])
        ->name('qr.show');

    // Intermediate decryptor URL (redirects to actual presence)
    Route::get('/go', [GoController::class, 'handle'])
        ->name('go.handle');

    // Presence recording (arrive/leave)
    Route::get('/presence', [PresenceController::class, 'record'])
        ->middleware('verify.device') // optional custom middleware
        ->name('presence.record');

    // Device registration (for mobile app)
    Route::get('/device/register', [DeviceController::class, 'register'])
        ->name('device.register');
});

// =======================================================
// ADMIN ROUTES
// =======================================================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Admin dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Manage presence records
    Route::get('/presences', [PresenceAdminController::class, 'index'])
        ->name('presences');

    // Detail page of one record
    Route::get('/presences/{id}', [PresenceAdminController::class, 'show'])
        ->name('presences.show');
});
