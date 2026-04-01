<?php

use App\Http\Controllers\CalendarController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/events/the-siege', [EventController::class, 'siege'])->name('events.siege');
Route::get('/events/the-day-of-ashura', [EventController::class, 'ashura'])->name('events.ashura');

Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
