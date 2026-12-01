<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SatelliteController;
use App\Http\Controllers\GroundStationController;

// Redirect awal ke login
Route::redirect('/', '/login');

// --- PENGGANTI Auth::routes(); ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- FITUR UTAMA APLIKASI ---
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/statistics', [DashboardController::class, 'statistics'])->name('statistics');

    Route::get('/satellites/live-tracking', [SatelliteController::class, 'liveTracking'])->name('satellites.live');
    Route::get('/satellites/pass-prediction', [SatelliteController::class, 'passPrediction'])->name('satellites.pass-prediction');

    // Rute KHUSUS ADMIN (Tambah, Edit, Hapus, Sync TLE)
    Route::middleware(['role:admin'])->group(function () {
        Route::post('/satellites/sync-all-tle', [SatelliteController::class, 'syncAllTLE'])->name('satellites.sync-all-tle');
        Route::resource('satellites', SatelliteController::class)->except(['index', 'show']);
        Route::post('/satellites/{satellite}/sync-tle', [SatelliteController::class, 'syncSingleTLE'])->name('satellites.sync-tle');

        Route::resource('ground-stations', GroundStationController::class)->except(['index', 'show']);
    });

    // Rute BACA DATA (Bisa diakses Admin & User biasa)
    Route::resource('satellites', SatelliteController::class)->only(['index', 'show']);
    Route::resource('ground-stations', GroundStationController::class)->only(['index', 'show']);
});

// Redirect jika mengakses /home
Route::redirect('/home', '/dashboard');