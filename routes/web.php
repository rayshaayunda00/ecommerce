<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman utama (opsional bisa langsung redirect ke login)
Route::get('/', function () {
    return redirect('/login');
});

// Route login khusus untuk guest (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Route logout (hanya bisa diakses kalau sudah login)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard Admin
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/admin', function () {
        return view('dashboard.admin');
    })->name('dashboard.admin');

    // Dashboard User
    Route::get('/dashboard/user', function () {
        return view('dashboard.user');
    })->name('dashboard.user');
});
