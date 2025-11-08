<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusStopController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\RegisterController;
Route::get('/bus-stops', [BusStopController::class, 'index']);
Route::get('/bus', [BusController::class, 'index']);
Route::post('/registers', [RegisterController::class, 'store']);
/*
Comando CURL para probar la creación de un registro en la API:

curl -X POST http://127.0.0.1:8000/api/registers \
     -H "Content-Type: application/json" \
     -d '{"bus_id": 1, "bus_stop_id": 1}'
*/