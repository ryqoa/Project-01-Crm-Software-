<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/rooms', [SiteController::class, 'rooms'])->name('rooms');
Route::get('/promotions', [SiteController::class, 'promotions'])->name('promotions');
Route::get('/login', [CustomerAuthController::class, 'create'])->name('login');
Route::get('/login/google', [CustomerAuthController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/login/google/callback', [CustomerAuthController::class, 'handleGoogleCallback'])->name('login.google.callback');
Route::post('/logout', [CustomerAuthController::class, 'destroy'])->middleware('auth')->name('logout');
Route::get('/booking', [BookingController::class, 'create'])->middleware('auth')->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->middleware(['auth', 'throttle:10,1'])->name('booking.store');
Route::get('/booking/success/{code}', [BookingController::class, 'success'])->name('booking.success');
Route::get('/survey', [FeedbackController::class, 'create'])->name('survey.create');
Route::post('/survey', [FeedbackController::class, 'store'])->middleware('throttle:10,1')->name('survey.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.post');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('/rooms', [RoomController::class, 'index'])->name('rooms');
        Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
        Route::get('/rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit');
        Route::put('/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
        Route::patch('/rooms/{room}/status', [RoomController::class, 'toggleStatus'])->name('rooms.status');
        Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');

        Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions');
        Route::post('/promotions', [PromotionController::class, 'store'])->name('promotions.store');
        Route::get('/promotions/{promotion}/edit', [PromotionController::class, 'edit'])->name('promotions.edit');
        Route::put('/promotions/{promotion}', [PromotionController::class, 'update'])->name('promotions.update');
        Route::patch('/promotions/{promotion}/status', [PromotionController::class, 'toggleStatus'])->name('promotions.status');
        Route::delete('/promotions/{promotion}', [PromotionController::class, 'destroy'])->name('promotions.destroy');

        Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations');
        Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])->name('reservations.show');
        Route::patch('/reservations/{reservation}', [ReservationController::class, 'update'])->name('reservations.update');

        Route::get('/guests', [GuestController::class, 'index'])->name('guests');
        Route::get('/guests/{guest}', [GuestController::class, 'show'])->name('guests.show');
        Route::put('/guests/{guest}', [GuestController::class, 'update'])->name('guests.update');
        Route::post('/guests/{guest}/message', [GuestController::class, 'sendMessage'])->name('guests.message');
        Route::get('/feedback', [AdminFeedbackController::class, 'index'])->name('feedback');
        Route::patch('/feedback/{feedback}', [AdminFeedbackController::class, 'resolve'])->name('feedback.resolve');
    });
});
