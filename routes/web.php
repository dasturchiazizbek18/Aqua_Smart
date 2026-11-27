<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/pilot-requests', [HomeController::class, 'storeRequest'])->name('pilot-requests.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/admin/devices', [DashboardController::class, 'storeDevice'])->name('admin.devices.store');
    Route::patch('/admin/devices/{device}', [DashboardController::class, 'updateDevice'])->name('admin.devices.update');
    Route::post('/admin/devices/{device}/refresh-filter', [DashboardController::class, 'refreshFilter'])->name('admin.devices.refresh-filter');
    Route::delete('/admin/devices/{device}', [DashboardController::class, 'destroyDevice'])->name('admin.devices.destroy');
    Route::patch('/admin/requests/{pilotRequest}', [DashboardController::class, 'updateRequestStatus'])->name('admin.requests.update');
    Route::delete('/admin/requests/{pilotRequest}', [DashboardController::class, 'destroyRequest'])->name('admin.requests.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';










