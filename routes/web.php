<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\CarController;

Route::get('/', function () {
    return redirect()->route('etudiants.index');
});

Route::resource('etudiants', EtudiantController::class);
Route::resource('cars', CarController::class);
