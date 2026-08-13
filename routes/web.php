<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\Admin\{
    DashboardController,
    CategoryController,
    DressController,
    PackageController,
    BookingController,
    UserController
};
use App\Mail\BookingConfirmed;
use App\Models\Booking;

/*
|--------------------------------------------------------------------------
| 1. Public / Front Facing Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/dresses', [FrontController::class, 'dress'])->name('front.dress');
Route::get('/dress/{id}', [FrontController::class, 'dress_detail'])->name('front.dress_detail');
Route::get('/packages', [FrontController::class, 'package'])->name('front.package');
Route::get('/package/{id}', [FrontController::class, 'package_detail'])->name('front.package_detail');// Standard Dress Category
// This one route handles EVERYTHING—Dresses AND Packages
Route::get('/collection/{id}', [FrontController::class, 'showCategory'])->name('front.category');
// Package Category
Route::get('/packages/category/{id}', [FrontController::class, 'packageByCategory'])->name('front.package_category');
// All Dresses
Route::get('/dresses', [FrontController::class, 'dress'])->name('front.dress');
Route::get('/thank-you', [FrontController::class, 'thanks'])->name('front.thanks');
Route::get('/about', [App\Http\Controllers\Front\FrontController::class, 'about'])->name('front.about');
// Email Preview (Development Tool)
Route::get('/preview-mail', function () {
    $booking = Booking::with(['dress', 'package'])->first();
    if (!$booking) return "No bookings found in database to preview.";
    return new BookingConfirmed($booking);
});

/*
|--------------------------------------------------------------------------
| 2. Customer Routes (Must be Logged In)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // The Booking Process
    Route::get('/booking', [BookingController::class, 'create'])->name('front.booking');
    Route::post('/booking/store', [BookingController::class, 'store'])->name('front.booking.store');

    // Customer Receipts
    Route::get('/booking/receipt/{id}', [BookingController::class, 'showReceipt'])->name('front.receipt.show');
    Route::get('/booking/receipt/{id}/download', [BookingController::class, 'downloadPDF'])->name('front.booking.download');

    // Standard Laravel Home
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('user.home');
});

/*
|--------------------------------------------------------------------------
| 3. Admin / Backend Routes (Protected by Role Middleware)
|--------------------------------------------------------------------------
*/
Route::prefix('backend')->name('backend.')->middleware(['auth', 'checkrole:Super Admin,Admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Resources
    Route::resource('categories', CategoryController::class);
    Route::resource('dresses', DressController::class);
    Route::resource('packages', PackageController::class);

    // Only Super Admin can manage users
    Route::resource('users', UserController::class)->middleware('checkrole:Super Admin');

    // Advanced Booking Management Workflow
    Route::controller(BookingController::class)->group(function () {
        // Main List & Filters
        Route::get('/bookings', 'index')->name('bookings.index');
        Route::get('/bookings/pending', 'pending')->name('bookings.pending');
        Route::get('/bookings/accepted', 'accepted')->name('bookings.accepted');
        Route::get('/bookings/completed', 'completed')->name('bookings.completed');
Route::get('/bookings/{id}/download', 'downloadReceipt')->name('bookings.download');
        // Detail & Actions
        Route::get('/bookings/{id}', 'detail')->name('bookings.detail');
        Route::get('/bookings/{id}/edit', 'edit')->name('bookings.edit');
        Route::delete('/bookings/{id}', 'destroy')->name('bookings.destroy');

        // The Status Update (Trigger for Inventory & Email)
        Route::patch('/bookings/{id}/status', 'updateStatus')->name('bookings.status');
    });
});

/*
|--------------------------------------------------------------------------
| 4. Authentication Routes
|--------------------------------------------------------------------------
*/
Auth::routes();
