<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

    // Destinations
    Route::resource('destinations', DestinationController::class);
    Route::post('destinations/{destination}/toggle-status', [DestinationController::class, 'toggleStatus'])->name('destinations.toggle-status');
    Route::post('destinations/bulk-action', [DestinationController::class, 'bulkAction'])->name('destinations.bulk-action');
    Route::get('destinations-export', [DestinationController::class, 'export'])->name('destinations.export');

    // Categories
    Route::resource('categories', CategoryController::class);

    // Galleries
    Route::resource('galleries', GalleryController::class);
    Route::post('galleries/upload', [GalleryController::class, 'upload'])->name('galleries.upload');
    Route::post('galleries/reorder', [GalleryController::class, 'reorder'])->name('galleries.reorder');
    Route::post('galleries/{gallery}/set-primary', [GalleryController::class, 'setPrimary'])->name('galleries.set-primary');

    // Facilities
    Route::resource('facilities', FacilityController::class);

    // Reviews
    Route::resource('reviews', ReviewController::class)->only(['index', 'show', 'destroy']);
    Route::post('reviews/{review}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');
    Route::post('reviews/{review}/reject', [ReviewController::class, 'reject'])->name('reviews.reject');
    Route::post('reviews/bulk-action', [ReviewController::class, 'bulkAction'])->name('reviews.bulk-action');

    // Users
    Route::resource('users', UserController::class);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/clear-cache', [\App\Http\Controllers\SettingController::class, 'clearCache'])->name('settings.clear-cache');
});

require __DIR__.'/auth.php';
