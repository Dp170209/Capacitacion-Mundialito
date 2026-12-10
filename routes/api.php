<?php

use App\Http\Controllers\Api\BillarController;
use App\Http\Controllers\Api\CanchitasController;
use App\Http\Controllers\Api\JornadaController;
use App\Http\Controllers\Api\JuegoController;
use App\Http\Controllers\Api\ParticipanteController;
use App\Http\Controllers\Api\PuntajeController;
use Illuminate\Support\Facades\Route;

// ==========================================
// RUTAS PÚBLICAS (Participantes y Espectadores)
// ==========================================
Route::get('/juegos', [JuegoController::class, 'index']);
Route::get('/jornadas', [JornadaController::class, 'index']);
Route::get('/jornadas/{codigo}', [JornadaController::class, 'showByCodigo']);

Route::post('/jornadas/{codigo}/unirse', [ParticipanteController::class, 'unirse']);
Route::post('/jornadas/{codigo}/votar', [ParticipanteController::class, 'votar']);

// Modalidad Juegos Extras (Tablero general)
Route::post('/equipos/{equipo}/puntos', [PuntajeController::class, 'anotarParticipante']);
Route::get('/equipos/{equipo}/historial', [PuntajeController::class, 'historialEquipo']);

// Modalidad Billar (Participante autorizado marca bola caída)
Route::patch('/billar/bolas/{bola}/perder', [BillarController::class, 'marcarBolaPerdida']);

// ==========================================
// RUTAS PROTEGIDAS CON X-Api-Key (Organizador)
// ==========================================
Route::middleware('api.key')->group(function () {
    Route::post('/juegos', [JuegoController::class, 'store']);
    Route::patch('/juegos/{juego}/disponibilidad', [JuegoController::class, 'toggleDisponibilidad']);

    Route::post('/jornadas', [JornadaController::class, 'store']);
    Route::post('/jornadas/{jornada}/definir-juego', [JornadaController::class, 'definirJuego']);
    Route::post('/jornadas/{jornada}/asignar-equipos', [JornadaController::class, 'asignarEquipos']);
    Route::post('/jornadas/{jornada}/finalizar', [JornadaController::class, 'finalizar']);

    Route::patch('/participantes/{participante}/permiso-anotar', [ParticipanteController::class, 'togglePermisoAnotar']);
    Route::post('/equipos/{equipo}/corregir-puntos', [PuntajeController::class, 'corregirOrganizador']);

    // Modalidad Canchitas (Matriz Round Robin y desempate)
    Route::post('/jornadas/{jornada}/canchitas/generar-fixture', [CanchitasController::class, 'generarFixture']);
    Route::patch('/canchitas/partidos/{partido}/ganador', [CanchitasController::class, 'registrarGanadorPartido']);
    Route::post('/jornadas/{jornada}/canchitas/desempate', [CanchitasController::class, 'generarDesempate']);

    // Modalidad Billar (Reparto de bolas y corrección auditada)
    Route::post('/jornadas/{jornada}/billar/asignar-bolas', [BillarController::class, 'asignarBolas']);
    Route::patch('/billar/bolas/{bola}/corregir', [BillarController::class, 'corregirBolaOrganizador']);
});