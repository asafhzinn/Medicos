<?php

use App\Http\Controllers\CadastroController;
use App\Http\Controllers\MedicosController;
use Illuminate\Support\Facades\Route;

Route::post('/Medicos', [MedicosController::class, 'store']);
Route::put('/Medicos', [MedicosController::class, 'update']);
Route::get('/Medicos/{id}', [MedicosController::class, 'show']);
Route::delete('/Medicos/{id}', [MedicosController::class, 'delete']);
Route::get('Medicos', [MedicosController::class, 'index']);
