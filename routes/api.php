<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
    
    
})->middleware('auth:sanctum');
Route::get('/stations', [\App\Http\Controllers\StationController::class, 'index']);

Route::post('/stations', [\App\Http\Controllers\StationController::class, 'store']);

Route::post('/readings', [\App\Http\Controllers\SensorReadingController::class, 'store']);
Route::get('/readings', [\App\Http\Controllers\SensorReadingController::class, 'index']);