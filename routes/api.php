<?php

use App\Http\Controllers\Api\BillarController;
use App\Http\Controllers\Api\CanchitasController;
use App\Http\Controllers\Api\JornadaController;
use App\Http\Controllers\Api\JuegoController;
use App\Http\Controllers\Api\ParticipanteController;
use App\Http\Controllers\Api\PuntajeController;
use App\Http\Middleware\VerificarApiKey;
use Illuminate\Support\Facades\Route;

//JUEGOOOOSSS
Route::prefix('/juegos')->controller(JuegoController::class)->group(function () {
    // Pública
    Route::get('/', 'listar');

    // Protegidas por el middleware
    Route::middleware(VerificarApiKey::class)->group(function () {
        Route::post('/', 'crear');
        Route::patch('/{juego}/disponibilidad', 'cambiarDisponibilidad');
    });
});

// JORNADAS
Route::prefix('/jornadas')->controller(JornadaController::class)->group(function () {
    // Públicas
    Route::get('/', 'listar');
    Route::get('/{codigo}', 'mostrarPorCodigo');

    // Protegidas por el x-api-key
    Route::middleware(VerificarApiKey::class)->group(function () {
        Route::post('/', 'crear');
        Route::post('/{jornada}/definir-juego', 'definirJuego');
        Route::post('/{jornada}/asignar-equipos', 'asignarEquipos');
        Route::post('/{jornada}/finalizar', 'finalizar');
    });
});

// participantes con funciones de inscribirse, darles permiso para corregir puntajes y votar por el juego
Route::controller(ParticipanteController::class)->group(function () {
    // Públicas
    Route::post('/jornadas/{codigo}/unirse', 'unirse');
    Route::post('/jornadas/{codigo}/votar', 'votar');

    // Protegidas por el x-api-key
    Route::patch('/participantes/{participante}/permiso-anotar', 'cambiarPermisoAnotar')
        ->middleware(VerificarApiKey::class);
});

// puntajes generales
Route::prefix('/equipos')->controller(PuntajeController::class)->group(function () {
    // Públicas
    Route::post('/{equipo}/puntos', 'anotarParticipante');
    Route::get('/{equipo}/historial', 'historialEquipo');

    // Protegidas por el x-api-key
    Route::post('/{equipo}/corregir-puntos', 'corregirOrganizador')
        ->middleware(VerificarApiKey::class);
});

// modalidad de canchitas
// Protegidas por el x-api-key
Route::controller(CanchitasController::class)
    ->group(function () {
        Route::post('/jornadas/{jornada}/canchitas/generar-fixture', 'generarFixture');
        Route::patch('/canchitas/partidos/{partido}/ganador', 'registrarGanadorPartido');
        Route::post('/jornadas/{jornada}/canchitas/desempate', 'generarDesempate');
    })->middleware(VerificarApiKey::class);

// modalidad de billar
Route::controller(BillarController::class)->group(function () {
    // marca bola caída
    Route::patch('/billar/bolas/{bola}/perder', 'marcarBolaPerdida');

    // Protegidas por el x-api-key
    Route::middleware(VerificarApiKey::class)->group(function () {
        Route::post('/jornadas/{jornada}/billar/asignar-bolas', 'asignarBolas');
        Route::patch('/billar/bolas/{bola}/corregir', 'corregirBolaOrganizador');
    });
});