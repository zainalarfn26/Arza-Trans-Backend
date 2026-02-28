<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


// Admin Routes
Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('carstype', App\Http\Controllers\Admin\CarsTypeController::class)->except(['create', 'show', 'edit']);
    Route::resource('cars', App\Http\Controllers\Admin\CarsController::class)->except('create', 'show', 'edit');
    Route::resource('users', App\Http\Controllers\Admin\UserController::class)->except(['create', 'show', 'edit']);
    Route::get('/bookings', [App\Http\Controllers\Admin\BookingsController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}', [App\Http\Controllers\Admin\BookingsController::class, 'show'])->name('bookings.show');
});

// User Routes
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\User\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/cars', [App\Http\Controllers\User\CarsListController::class, 'index'])->name('cars.index');
    Route::get('/cars/{id}', [App\Http\Controllers\User\CarsListController::class, 'show'])->name('cars.show');
    Route::post('/cars/check-availability', [App\Http\Controllers\User\CarsListController::class, 'checkAvailability'])->name('cars.checkAvailability');
    Route::get('/cars/{id}/booked-dates', [App\Http\Controllers\User\CarsListController::class, 'getBookedDates'])->name('cars.bookedDates');
    Route::get('/bookings/create/{car_id?}', [App\Http\Controllers\User\BookingsController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [App\Http\Controllers\User\BookingsController::class, 'store'])->name('bookings.store');
    Route::get('/bookings', [App\Http\Controllers\User\BookingsController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}/pay', [App\Http\Controllers\User\BookingsController::class, 'pay'])->name('bookings.pay');
    Route::post('/payments/store', [\App\Http\Controllers\User\PaymentsController::class, 'store'])->name('payments.store');

});

// Redirect setelah login
Route::get('/redirect', function () {
    $role = auth()->user()->role;
    return $role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('user.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle']);
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

require __DIR__.'/auth.php';
