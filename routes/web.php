<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookingController::class, 'create'])->name('home');
Route::post('/book', [BookingController::class, 'store'])->name('book.store');
Route::get('/confirmation', [BookingController::class, 'confirmation'])->name('confirmation');

Route::prefix('admin')->group(function () {
    Route::get('login', [AdminController::class, 'showLogin'])->name('admin.login');
    Route::post('login', [AdminController::class, 'login']);
    
    Route::middleware('auth')->group(function () {
        Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('bookings', [AdminController::class, 'bookings'])->name('admin.bookings');
        Route::post('bookings/{booking}/status', [AdminController::class, 'updateStatus'])->name('admin.bookings.status');
        Route::put('bookings/{booking}', [AdminController::class, 'update'])->name('admin.bookings.update');
        Route::post('bookings', [AdminController::class, 'addBooking'])->name('admin.bookings.add');
        Route::get('reports', [AdminController::class, 'reports'])->name('admin.reports');
        Route::get('password', [AdminController::class, 'showPassword'])->name('admin.password');
        Route::get('download_reports', [AdminController::class, 'downloadReport'])->name('admin.download_report');
        Route::post('password', [AdminController::class, 'updatePassword'])->name('admin.password.update');
        Route::post('logout', [AdminController::class, 'logout'])->name('admin.logout'); 
    });
});