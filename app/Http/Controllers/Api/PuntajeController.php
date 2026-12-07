<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipo;
use App\Models\HistorialPuntaje;
use App\Models\Participante;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PuntajeController extends Controller
{
    public function anotarParticipante(Request $request, Equipo $equipo): JsonResponse
    {
        $participante = Participante::where('id', $request->participante_id)
            ->where('jornada_id', $equipo->jornada_id)
            ->firstOrFail();

        if (! $participante->puede_anotar) {
            return response()->json([
                'message' => 'No tienes permiso del organizador para anotar puntos.',
            ], 403);
        }

        return DB::transaction(function () use ($equipo, $participante, $request) {
            $registro = HistorialPuntaje::create([
                'equipo_id' => $equipo->id,
                'participante_id' => $participante->id,
                'puntos' => $request->puntos,
                'es_correccion' => false,
                'motivo' => $request->motivo ?? 'Punto anotado en partida',
            ]);

            $equipo->increment('puntaje_total', $request->puntos);

            return response()->json([
                'message' => 'Puntos registrados.',
                'equipo' => $equipo->fresh(),
                'historial' => $registro->load('participante:id,nombre_apodo'),
            ], 201);
        });
    }

    public function corregirOrganizador(Request $request, Equipo $equipo): JsonResponse
    {
        return DB::transaction(function () use ($equipo, $request) {
            $registro = HistorialPuntaje::create([
                'equipo_id' => $equipo->id,
                'user_id' => $request->user_id ?? 1,
                'puntos' => $request->puntos,
                'es_correccion' => true,
                'motivo' => $request->motivo,
            ]);

            $nuevoTotal = max(0, $equipo->puntaje_total + $request->puntos);
            $equipo->update(['puntaje_total' => $nuevoTotal]);

            return response()->json([
                'message' => 'Corrección registrada con auditoría del organizador.',
                'equipo' => $equipo->fresh(),
                'historial' => $registro->load('organizador:id,name,email'),
            ]);
        });
    }

    public function historialEquipo(Equipo $equipo): JsonResponse
    {
        $historial = $equipo->historialPuntajes()
            ->with(['participante:id,nombre_apodo', 'organizador:id,name'])
            ->latest()
            ->get();

        return response()->json([
            'equipo' => $equipo,
            'historial' => $historial,
        ]);
    }
}
