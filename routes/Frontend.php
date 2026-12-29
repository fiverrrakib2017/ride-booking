<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\RideBookingController as FrontendBookingController;

Route::get('/fadsfa', [FrontendBookingController::class, 'create'])->name('ride.book');
Route::post('/book-ride/estimate', [FrontendBookingController::class, 'estimateFare'])->name('ride.estimate');
Route::post('/book-ride/store', [FrontendBookingController::class, 'store'])->name('ride.store');
