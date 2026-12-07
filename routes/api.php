<?php

use App\Http\Controllers\Api\JornadaController;
use App\Http\Controllers\Api\JuegoController;
use App\Http\Controllers\Api\ParticipanteController;
use App\Http\Controllers\Api\PuntajeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Juegos (Catálogo y disponibilidad)
Route::get('/juegos', [JuegoController::class, 'index']);
Route::post('/juegos', [JuegoController::class, 'store']);
Route::patch('/juegos/{juego}/disponibilidad', [JuegoController::class, 'toggleDisponibilidad']);

// Jornadas (Flujo: crear -> unir participantes -> votar -> definir juego -> asignar equipos -> finalizar)
Route::get('/jornadas', [JornadaController::class, 'index']);
Route::post('/jornadas', [JornadaController::class, 'store']);
Route::get('/jornadas/{codigo}', [JornadaController::class, 'showByCodigo']);
Route::post('/jornadas/{jornada}/definir-juego', [JornadaController::class, 'definirJuego']);
Route::post('/jornadas/{jornada}/asignar-equipos', [JornadaController::class, 'asignarEquipos']);
Route::post('/jornadas/{jornada}/finalizar', [JornadaController::class, 'finalizar']);

// Participantes
Route::post('/jornadas/{codigo}/unirse', [ParticipanteController::class, 'unirse']);
Route::post('/jornadas/{codigo}/votar', [ParticipanteController::class, 'votar']);
Route::patch('/participantes/{participante}/permiso-anotar', [ParticipanteController::class, 'togglePermisoAnotar']);

// Puntajes y Auditoría de Correcciones
Route::post('/equipos/{equipo}/puntos', [PuntajeController::class, 'anotarParticipante']);
Route::post('/equipos/{equipo}/corregir-puntos', [PuntajeController::class, 'corregirOrganizador']);
Route::get('/equipos/{equipo}/historial', [PuntajeController::class, 'historialEquipo']);
