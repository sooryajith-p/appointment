<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AvailabilityController;
use Illuminate\Support\Facades\Route;

Route::prefix('doctor')->group(function () {
    Route::post('/availability', [AvailabilityController::class, 'store']);
    Route::get('/{doctor}/slots', [AppointmentController::class, 'availableSlots']);
});

Route::prefix('appointments')->group(function () {
    Route::post('book', [AppointmentController::class, 'book'])->middleware('throttle:5,1');
    Route::post('/cancel/{id}', [AppointmentController::class, 'cancel']);
    Route::post('/reschedule/{id}', [AppointmentController::class, 'reschedule']);
});
