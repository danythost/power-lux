<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin & Staff Routes
    Route::middleware('role:admin,sales,installer')->prefix('staff')->name('staff.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\StaffDashboardController::class, 'index'])->name('dashboard');
        
        // Sales specific routes
        Route::middleware('role:admin,sales')->group(function () {
            Route::resource('leads', \App\Http\Controllers\LeadController::class);
        });

        // Installer specific routes
        Route::middleware('role:admin,installer')->group(function () {
            Route::resource('projects', \App\Http\Controllers\ProjectController::class);
        });
    });
});

require __DIR__.'/auth.php';
