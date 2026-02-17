<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ViewController;

Route::get('/', function () {
    return view('welcome');
});

// Protected routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Delete route with both methods
    Route::match(['DELETE', 'POST'], '/inquiries/{id}', [InquiryController::class, 'destroy'])
        ->name('inquiries.destroy');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Inquiry routes
    Route::post('/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');
    Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::get('/inquiries/{id}', [InquiryController::class, 'show'])->name('inquiries.show');

    // IMPORTANT: Specific routes BEFORE parameter routes
    Route::get('/view-3d/preview', [ViewController::class, 'preview'])->name('view.3d.preview');
    Route::get('/view-3d/{id}', [ViewController::class, 'show3D'])->name('view.3d');
    Route::get('/view-ar/{id}', [ViewController::class, 'showAR'])->name('view.ar');
});

require __DIR__.'/auth.php';