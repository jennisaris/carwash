<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\FrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/stores', [FrontController::class, 'searchStores'])->name('front.search.stores');
Route::get('/stores/{carStore:slug}', [FrontController::class, 'details'])->name('front.details');

Route::get('/booking/{carStore:slug}', [BookingController::class, 'booking'])->name('front.booking');
Route::post('/booking/{carStore:slug}', [BookingController::class, 'bookingSave'])->name('front.booking.save');

Route::get('/payment/{carStore:slug}', [BookingController::class, 'payment'])->name('front.payment');
Route::post('/payment/{carStore:slug}', [BookingController::class, 'paymentStore'])->name('front.payment.store');
Route::post('/payment/{carStore:slug}/coupon', [BookingController::class, 'applyCoupon'])->name('front.payment.coupon');
Route::delete('/payment/{carStore:slug}/coupon', [BookingController::class, 'removeCoupon'])->name('front.payment.coupon.remove');

Route::get('/success/{trx_id}', [BookingController::class, 'success'])->name('front.success');

Route::get('/check-booking', [BookingController::class, 'checkBooking'])->name('front.check_booking');
Route::post('/check-booking', [BookingController::class, 'checkBookingDetails'])->name('front.check_booking.details');

Route::get('/coupons', [FrontController::class, 'coupons'])->name('front.coupons');
Route::get('/help', [FrontController::class, 'help'])->name('front.help');
