<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;

// Auth
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/blocked', fn() => view('auth.blocked'))->name('blocked');

// Protected Routes
Route::middleware('auth.custom')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    Route::resource('users', UserController::class);
    Route::resource('bukus', BukuController::class);
    Route::resource('peminjamans', PeminjamanController::class);

    Route::get('/report/pdf', [PeminjamanController::class, 'exportPdf'])->name('report.pdf');
});