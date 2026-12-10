<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jornada;
use App\Models\PartidoCanchita;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CanchitasController extends Controller
{
    // Genera la matriz triangular superior (sin repetidos ni auto-enfrentamientos)
    public function generarFixture(Jornada $jornada): JsonResponse
    {
        $equipos = $jornada->equipos()->orderBy('id')->get();
        if ($equipos->count() < 2) {
            return response()->json(['message' => 'Se necesitan al menos 2 equipos.'], 422);
        }

        $partidos = DB::transaction(function () use ($jornada, $equipos) {
            $jornada->partidosCanchitas()->delete();
            $creados = [];

            for ($i = 0; $i < $equipos->count(); $i++) {
                for ($j = $i + 1; $j < $equipos->count(); $j++) {
                    $creados[] = PartidoCanchita::create([
                        'jornada_id' => $jornada->id,
                        'equipo_local_id' => $equipos[$i]->id,
                        'equipo_visitante_id' => $equipos[$j]->id,
                        'estado' => 'PENDIENTE',
                    ]);
                }
            }

            return $creados;
        });

        return response()->json([
            'message' => 'Fixture de Canchitas generado (' . count($partidos) . ' partidos únicos).',
            'partidos' => $jornada->partidosCanchitas()->with(['local:id,nombre', 'visitante:id,nombre'])->get(),
        ], 201);
    }

    // Registra el ganador de un partido y suma 1 victoria (puntaje_total)
    public function registrarGanadorPartido(Request $request, PartidoCanchita $partido): JsonResponse
    {
        if ($partido->estado === 'FINALIZADO') {
            return response()->json(['message' => 'Este partido ya fue finalizado.'], 422);
        }

        $ganadorId = (int) $request->ganador_equipo_id;
        if ($ganadorId !== $partido->equipo_local_id && $ganadorId !== $partido->equipo_visitante_id) {
            return response()->json(['message' => 'El ganador debe ser uno de los dos equipos del partido.'], 422);
        }

        DB::transaction(function () use ($partido, $ganadorId) {
            $partido->update([
                'ganador_equipo_id' => $ganadorId,
                'estado' => 'FINALIZADO',
            ]);

            $partido->ganador()->increment('puntaje_total', 1);
        });

        return response()->json([
            'message' => 'Resultado de partido registrado.',
            'partido' => $partido->fresh(['local:id,nombre,puntaje_total', 'visitante:id,nombre,puntaje_total', 'ganador:id,nombre']),
        ]);
    }

    // Crea un partido extra si hay empate en el primer lugar
    public function generarDesempate(Request $request, Jornada $jornada): JsonResponse
    {
        $partidoExtra = PartidoCanchita::create([
            'jornada_id' => $jornada->id,
            'equipo_local_id' => $request->equipo_local_id,
            'equipo_visitante_id' => $request->equipo_visitante_id,
            'es_desempate' => true,
            'estado' => 'PENDIENTE',
        ]);

        return response()->json([
            'message' => 'Partido extra de desempate creado.',
            'partido' => $partidoExtra->load(['local:id,nombre', 'visitante:id,nombre']),
        ], 201);
    }
}