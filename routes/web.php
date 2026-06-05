<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\AsistenciaController;

Route::get('/', [DashboardController::class, 'index']);
Route::post('/alumno/store', [DashboardController::class, 'storeAlumno']);

Route::get('/grupo/{id}', [GrupoController::class, 'show']);

Route::post('/grupo/asistencia', [GrupoController::class, 'guardarAsistencia']);

Route::get('/grupo/{id}/historial', [GrupoController::class, 'historial']);

/* ASISTENCIA */
Route::put('/asistencia/{id}', [AsistenciaController::class, 'update']);
Route::delete('/asistencia/{id}', [AsistenciaController::class, 'destroy']);