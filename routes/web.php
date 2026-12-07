
<?php

use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminRoomController;
use App\Http\Controllers\AdminRoomTypeController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Kamar dan Booking - Harus Login
Route::middleware(['login.booking'])->group(function () {

    Route::get('/kamar', [HomeController::class, 'rooms'])->name('rooms');
    Route::get('/kamar/{id}', [HomeController::class, 'roomDetail'])->name('rooms.detail');

    Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking-sukses/{code}', [BookingController::class, 'success'])->name('booking.success');
});

// User Protected Routes
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::post('/booking/{id}/cancel', [UserDashboardController::class, 'cancelBooking'])->name('user.booking.cancel');
    Route::put('/profil', [UserDashboardController::class, 'updateProfile'])->name('user.profile.update');

    // Profile
    Route::get('/profil/foto', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profil/foto', [ProfileController::class, 'update'])->name('profile.update');
});

// Admin Protected Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('room-types', AdminRoomTypeController::class);

    Route::resource('rooms', AdminRoomController::class);
    Route::patch('/rooms/{id}/toggle-status', [AdminRoomController::class, 'toggleStatus'])->name('rooms.toggle');

    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{id}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::delete('/bookings/{id}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
});
