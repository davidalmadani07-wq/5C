<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\VenueController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('bookings', BookingController::class)->except('show');
Route::resource('venues', VenueController::class)->except('show');
Route::resource('fields', FieldController::class)->except('show');
Route::resource('facilities', FacilityController::class)->except('show');
