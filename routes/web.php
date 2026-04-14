<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MaskapaiController;
use App\Http\Controllers\UserController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');


// ================= USER ROUTES =================
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {

    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/search', [UserController::class, 'searchFlights'])->name('search');
    Route::get('/flight/{flight}', [UserController::class, 'showFlight'])->name('flight.show');
    Route::post('/flight/{flight}/book', [UserController::class, 'bookFlight'])->name('flight.book');

    Route::get('/checkout-list', [UserController::class, 'checkoutList'])->name('checkout.list');
    Route::get('/checkout/{booking}', [UserController::class, 'checkout'])->name('checkout');

    // PAYMENT
    Route::get('/payment/{booking}', [UserController::class, 'payment'])->name('payment');
    Route::post('/payment/{booking}', [UserController::class, 'processPayment'])->name('payment.process');

    Route::delete('/booking/{booking}', [UserController::class, 'cancelBooking'])->name('booking.cancel');
    Route::get('/history', [UserController::class, 'history'])->name('history');

    // ✅ TAMBAHAN TICKET (FIX ERROR KAMU)
    Route::get('/ticket/{booking}', [UserController::class, 'ticket'])->name('ticket');
    Route::get('/ticket/{booking}/print', [UserController::class, 'printTicket'])->name('ticket.print');
});


// ================= ADMIN ROUTES =================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/flights', [AdminController::class, 'flights'])->name('flights');
    Route::get('/flights/create', [AdminController::class, 'createFlight'])->name('flights.create');
    Route::post('/flights', [AdminController::class, 'storeFlight'])->name('flights.store');
    Route::get('/flights/{flight}/edit', [AdminController::class, 'editFlight'])->name('flights.edit');
    Route::put('/flights/{flight}', [AdminController::class, 'updateFlight'])->name('flights.update');
    Route::delete('/flights/{flight}', [AdminController::class, 'deleteFlight'])->name('flights.delete');

    Route::get('/airports', [AdminController::class, 'airports'])->name('airports');
    Route::get('/airports/create', [AdminController::class, 'createAirport'])->name('airports.create');
    Route::post('/airports', [AdminController::class, 'storeAirport'])->name('airports.store');
    Route::get('/airports/{airport}/edit', [AdminController::class, 'editAirport'])->name('airports.edit');
    Route::put('/airports/{airport}', [AdminController::class, 'updateAirport'])->name('airports.update');
    Route::delete('/airports/{airport}', [AdminController::class, 'deleteAirport'])->name('airports.delete');

    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');

    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::post('/bookings/{booking}/confirm', [AdminController::class, 'confirmBooking'])->name('bookings.confirm');
    Route::post('/bookings/{booking}/cancel', [AdminController::class, 'cancelBooking'])->name('bookings.cancel');

    Route::get('/history', [AdminController::class, 'history'])->name('history');
});


// ================= MASKAPAI ROUTES =================
Route::middleware(['auth'])->prefix('maskapai')->name('maskapai.')->group(function () {

    Route::get('/dashboard', [MaskapaiController::class, 'dashboard'])->name('dashboard');

    Route::get('/flights', [MaskapaiController::class, 'flights'])->name('flights');
    Route::get('/flights/create', [MaskapaiController::class, 'createFlight'])->name('flights.create');
    Route::post('/flights', [MaskapaiController::class, 'storeFlight'])->name('flights.store');
    Route::get('/flights/{flight}/edit', [MaskapaiController::class, 'editFlight'])->name('flights.edit');
    Route::put('/flights/{flight}', [MaskapaiController::class, 'updateFlight'])->name('flights.update');
    Route::delete('/flights/{flight}', [MaskapaiController::class, 'deleteFlight'])->name('flights.delete');

    Route::get('/airports', [MaskapaiController::class, 'airports'])->name('airports');
    Route::get('/airports/create', [MaskapaiController::class, 'createAirport'])->name('airports.create');
    Route::post('/airports', [MaskapaiController::class, 'storeAirport'])->name('airports.store');
    Route::get('/airports/{airport}/edit', [MaskapaiController::class, 'editAirport'])->name('airports.edit');
    Route::put('/airports/{airport}', [MaskapaiController::class, 'updateAirport'])->name('airports.update');
    Route::delete('/airports/{airport}', [MaskapaiController::class, 'deleteAirport'])->name('airports.delete');

    Route::get('/users', [MaskapaiController::class, 'users'])->name('users');
    Route::get('/history', [MaskapaiController::class, 'history'])->name('history');

    Route::get('/search', [UserController::class, 'searchFlights'])->name('user.search');
});