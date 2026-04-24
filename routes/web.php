<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BloodRequestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Halaman Landing Page (Halaman depan yang dilihat publik)
Route::get('/', function () {
    return view('welcome');
});

// 2. Group Route untuk User yang sudah Login (Auth)
Route::middleware(['auth', 'verified'])->group(function () {

    // --- DASHBOARD UMUM ---
    Route::get('/dashboard', [BloodRequestController::class, 'index'])
        ->middleware('role:donor,faskes')
        ->name('dashboard');

    // 🔥 TAMBAHKAN DI SINI
    Route::get('/donor', function () {
        return view('donor');
    })->middleware('role:donor')->name('donor.dashboard');


    // --- FITUR FASKES ---
    Route::post('/broadcast-urgent', [BloodRequestController::class, 'store'])
        ->middleware('role:faskes')
        ->name('blood.store');

    // --- ADMIN ---
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->middleware('role:admin')->name('admin.dashboard');

    // --- PROFILE ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Load route pendaftaran/login bawaan Breeze
require __DIR__.'/auth.php';