<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FacturaController;

Route::get('/', [FacturaController::class, 'index']);
Route::get('/factura', [FacturaController::class, 'index']);
Route::post('/factura', [FacturaController::class, 'calcular']);