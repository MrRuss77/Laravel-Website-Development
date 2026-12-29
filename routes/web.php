<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

// Only for visitors who are not logged in.
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// Only for logged in users. "no_store" stops the browser from showing
// a saved copy of a dashboard after logout.
Route::middleware(['auth', 'cache.headers:no_store'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Each dashboard also needs the matching role.
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')->name('admin.dashboard');

    Route::get('/donor/dashboard', [DashboardController::class, 'donor'])
        ->middleware('role:donor')->name('donor.dashboard');

    Route::get('/seeker/dashboard', [DashboardController::class, 'seeker'])
        ->middleware('role:seeker')->name('seeker.dashboard');
});
