<?php

use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HotelierController;
use App\Http\Controllers\Owner\OwnerBookingController;
use App\Http\Controllers\Owner\OwnerRoomController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HotelierController::class, 'home'])->name('home');
Route::get('/about', [HotelierController::class, 'about'])->name('about');
Route::get('/services', [HotelierController::class, 'services'])->name('services');
Route::get('/rooms', [HotelierController::class, 'rooms'])->name('rooms');
Route::get('/contact', [HotelierController::class, 'contact'])->name('contact');
Route::post('/contact', [HotelierController::class, 'sendContact'])->name('contact.send');

// Auth routes (provided by laravel/ui)
Auth::routes();

// Post-login dashboard redirect
Route::get('/home', [HomeController::class, 'index'])->middleware('auth');

// Customer bookings
Route::middleware('auth')->prefix('bookings')->name('bookings.')->group(function () {
    Route::get('/', [BookingController::class, 'index'])->name('index');
    Route::get('/create/{room}', [BookingController::class, 'create'])->name('create');
    Route::post('/', [BookingController::class, 'store'])->name('store');
    Route::get('/{booking}', [BookingController::class, 'show'])->name('show');
    Route::post('/{booking}/cancel', [BookingController::class, 'cancel'])->name('cancel');
});

// Property Owner routes
Route::middleware(['auth', 'role:property_owner,admin'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::resource('rooms', OwnerRoomController::class);
        Route::get('bookings', [OwnerBookingController::class, 'index'])->name('bookings.index');
        Route::post('bookings/{booking}/approve', [OwnerBookingController::class, 'approve'])->name('bookings.approve');
        Route::post('bookings/{booking}/decline', [OwnerBookingController::class, 'decline'])->name('bookings.decline');
    });

// Admin routes
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    });
