<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BloodRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Logic Pintar: Redirect otomatis ke dashboard yang benar
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;
        if ($role === 'admin') return redirect()->route('admin.dashboard');
        if ($role === 'faskes') return redirect()->route('faskes.dashboard');
        return redirect()->route('donor.dashboard');
    })->name('dashboard');

    // Dashboard Pendonor -> memanggil donor.blade.php
    Route::get('/donor', function () {
        return view('donor'); 
    })->middleware('role:donor')->name('donor.dashboard');

    // Dashboard Faskes -> memanggil faskes.blade.php
    Route::get('/faskes', function () {
        return view('faskes'); 
    })->middleware('role:faskes')->name('faskes.dashboard');

    // Dashboard Admin -> memanggil admin.blade.php
    Route::get('/admin', function () {
        return view('admin'); 
    })->middleware('role:admin')->name('admin.dashboard');

    // Fitur Broadcast Faskes
    Route::post('/broadcast-urgent', [BloodRequestController::class, 'store'])
        ->middleware('role:faskes')
        ->name('blood.store');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';