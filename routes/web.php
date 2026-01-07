<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BookingController;

Route::get('/', function () {
    return redirect()->route('rooms.index');
});

Route::resource('rooms', RoomController::class)->only(['index','show']);
Route::resource('customers', CustomerController::class)->only(['index','show']);
Route::resource('bookings', BookingController::class)->only(['index','show','create','store']);
