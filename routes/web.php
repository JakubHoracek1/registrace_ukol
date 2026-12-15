<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// Veřejný seznam budoucích publikovaných akcí je i úvodní stránka.
Route::get('/', [EventController::class, 'index'])->name('home');

// Přehled všech akcí (včetně nepublikovaných) pro správu.
// POZOR: musí být před resource, jinak by 'manage' zachytila routa events/{event}.
Route::get('/events/manage', [EventController::class, 'manage'])->name('events.manage');

// CRUD akcí: index/show jsou veřejné, ostatní slouží ke správě.
Route::resource('events', EventController::class);

// Registrace návštěvníka z detailu akce.
Route::post('/events/{event}/registrations', [RegistrationController::class, 'store'])->name('registrations.store');
