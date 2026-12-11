<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfilPembuatController;
use App\Http\Controllers\AdminAuthController;

// HALAMAN LOGIN ADMIN
Route::get('/login-admin', [AdminAuthController::class, 'showLogin'])
    ->name('login.admin');

Route::post('/login-admin', [AdminAuthController::class, 'login'])
    ->name('login.admin.proses');

// HALAMAN YANG BISA DIAKSES PENGUNJUNG
Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/guru', [GuruController::class, 'index'])
    ->name('guru.index');

Route::get('/about', [ProfilPembuatController::class, 'show'])
    ->name('about');

// KHUSUS ADMIN YANG SUDAH LOGIN
Route::middleware('admin')->group(function () {

    // LOGOUT
    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

    // TAMBAH DATA GURU
    Route::get('/guru/create', [GuruController::class, 'create'])
        ->name('guru.create');

    Route::post('/guru', [GuruController::class, 'store'])
        ->name('guru.store');

    // EDIT DATA GURU
    Route::get('/guru/{id}/edit', [GuruController::class, 'edit'])
        ->name('guru.edit');

    Route::put('/guru/{id}', [GuruController::class, 'update'])
        ->name('guru.update');

    // HAPUS DATA GURU
    Route::delete('/guru/{id}', [GuruController::class, 'destroy'])
        ->name('guru.destroy');

    // EDIT PROFIL PEMBUAT
    Route::get('/about/edit', [ProfilPembuatController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/about/update', [ProfilPembuatController::class, 'update'])
        ->name('profile.update');
});
