<?php

use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;

// Роути (маршрути) зв'язують URL-адресу в браузері з конкретним методом контролера.

// GET / — відкриває головну сторінку з формою, останнім результатом та історією 10 рейсів.
Route::get('/', [TripController::class, 'index'])->name('trips.index');

// POST /trips — приймає відправлену форму, рахує витрати і зберігає рейс у базу даних.
Route::post('/trips', [TripController::class, 'store'])->name('trips.store');
