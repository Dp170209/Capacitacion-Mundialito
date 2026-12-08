<?php

use App\Http\Controllers\Api\JornadaController;
use App\Http\Controllers\Api\JuegoController;
use App\Http\Controllers\Api\ParticipanteController;
use App\Http\Controllers\Api\PuntajeController;
use Illuminate\Support\Facades\Route;

Route::get('/juegos', [JuegoController::class, 'index']);
Route::get('/jornadas', [JornadaController::class, 'index']);
Route::get('/jornadas/{codigo}', [JornadaController::class, 'showByCodigo']);

Route::post('/jornadas/{codigo}/unirse', [ParticipanteController::class, 'unirse']);
Route::post('/jornadas/{codigo}/votar', [ParticipanteController::class, 'votar']);

Route::post('/equipos/{equipo}/puntos', [PuntajeController::class, 'anotarParticipante']);
Route::get('/equipos/{equipo}/historial', [PuntajeController::class, 'historialEquipo']);

Route::middleware('api.key')->group(function () {
    Route::post('/juegos', [JuegoController::class, 'store']);
    Route::patch('/juegos/{juego}/disponibilidad', [JuegoController::class, 'toggleDisponibilidad']);

    Route::post('/jornadas', [JornadaController::class, 'store']);
    Route::post('/jornadas/{jornada}/definir-juego', [JornadaController::class, 'definirJuego']);
    Route::post('/jornadas/{jornada}/asignar-equipos', [JornadaController::class, 'asignarEquipos']);
    Route::post('/jornadas/{jornada}/finalizar', [JornadaController::class, 'finalizar']);

    Route::patch('/participantes/{participante}/permiso-anotar', [ParticipanteController::class, 'togglePermisoAnotar']);
    Route::post('/equipos/{equipo}/corregir-puntos', [PuntajeController::class, 'corregirOrganizador']);
});