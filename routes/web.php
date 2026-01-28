<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParkingController;
use App\Http\Controllers\LahanParkirController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/parking', [ParkingController::class, 'index']);
Route::get('/lahan', [LahanParkirController::class, 'index']);
Route::get('/parking/data', [ParkingController::class, 'data']);
Route::get('/lahan/data', [LahanParkirController::class, 'data']);