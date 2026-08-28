<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Models\Kurs;
use Illuminate\Http\Request;


Route::get('/', [PageController::class, 'home']);

Route::get('/kurse', [PageController::class, 'kurse']);

Route::get('/anmeldung', [PageController::class, 'anmeldung']);

Route::post('/anmeldung', [PageController::class, 'anmeldungSpeichern']);

Route::post('/kurse', [PageController::class, 'KursAnfrage']);

Route::get('/danke', [PageController::class, 'danke']);
