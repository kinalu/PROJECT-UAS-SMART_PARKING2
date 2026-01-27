<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParkingController;
use App\Http\Controllers\LahanParkirController;

Route::post('/parking/masuk', [ParkingController::class, 'masuk']);
Route::post('/parking/keluar', [ParkingController::class, 'keluar']);

Route::post('/lahan/update', [LahanParkirController::class, 'updateStatus']);

