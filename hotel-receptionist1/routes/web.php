<?php

use App\Http\Controllers\ReceptionistController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [ReceptionistController::class, 'login'])->name('login');
Route::post('/login', [ReceptionistController::class, 'loginAttempt'])->name('login.attempt');
Route::get('/login/pin', [ReceptionistController::class, 'loginPin'])->name('login.pin');
Route::post('/login/pin', [ReceptionistController::class, 'loginPinAttempt'])->name('login.pin.attempt');
Route::post('/logout', [ReceptionistController::class, 'logout'])->name('logout');

Route::middleware('staff.auth')->group(function () {
    Route::get('/dashboard', [ReceptionistController::class, 'dashboard'])->name('dashboard');

    Route::get('/check-in', [ReceptionistController::class, 'checkin'])->name('checkin');
    Route::post('/check-in', [ReceptionistController::class, 'checkinStore'])->name('checkin.store');
    Route::post('/check-in/create', [ReceptionistController::class, 'checkinCreate'])->name('checkin.create');

    Route::get('/check-out', [ReceptionistController::class, 'checkout'])->name('checkout');
    Route::post('/check-out', [ReceptionistController::class, 'checkoutStore'])->name('checkout.store');

Route::get('/rooms', [ReceptionistController::class, 'rooms'])->name('rooms');
Route::get('/rooms/data', [ReceptionistController::class, 'roomsData'])->name('rooms.data');
Route::post('/rooms/{number}/clean', [ReceptionistController::class, 'roomMarkClean'])->name('rooms.clean');    Route::get('/activities', [ReceptionistController::class, 'activities'])->name('activities');
});

Route::get('/', fn () => redirect()->route('login'));