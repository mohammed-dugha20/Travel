<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\AuthController;

// Language Switcher
Route::get('lang/{locale}', function ($locale) {
    if (!in_array($locale, ['en', 'ar', 'km'])) {
        abort(400);
    }

    session()->put('locale', $locale);

    return redirect()->back();
})->name('lang.switch');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/offices/{office}', [OfficeController::class, 'show'])->name('offices.show');
Route::get('/trips', [TripController::class, 'index'])->name('trips.index');
Route::get('/trips/{trip}', [TripController::class, 'show'])->name('trips.show');

// Office Registration Routes
Route::get('/office/register', [AuthController::class, 'showRegistrationForm'])->name('office.register');
Route::post('/office/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public Booking Routes
Route::prefix('booking')->name('booking.')->middleware(['office.manager'])->group(function () {
    Route::get('/create/{tripInventory}', [App\Http\Controllers\BookingController::class, 'create'])->name('create');
    Route::post('/customer-info', [App\Http\Controllers\BookingController::class, 'storeCustomerInfo'])->name('customer-info.store');
    Route::get('/payment', [App\Http\Controllers\BookingController::class, 'showPayment'])->name('payment.show');
    Route::get('/verify', [App\Http\Controllers\BookingController::class, 'showVerify'])->name('verify');
    Route::post('/payment-info', [App\Http\Controllers\BookingController::class, 'storePaymentInfo'])->name('payment-info.store');
    Route::get('/review', [App\Http\Controllers\BookingController::class, 'review'])->name('review');
    Route::post('/confirm', [App\Http\Controllers\BookingController::class, 'store'])->name('store');
    Route::get('/success/{booking}', [App\Http\Controllers\BookingController::class, 'success'])->name('success');
});

// Office Status Pages
Route::get('/office/pending', function () {
    return view('office.pending');
})->name('office.pending')->middleware('auth');

Route::get('/office/rejected', function () {
    return view('office.rejected');
})->name('office.rejected')->middleware('auth');

Route::get('/office/suspended', function () {
    return view('office.suspended');
})->name('office.suspended')->middleware('auth');
