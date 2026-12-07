<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jornada;
use App\Models\Juego;
use App\Models\Participante;
use App\Models\Voto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ParticipanteController extends Controller
{
    public function unirse(Request $request, string $codigo): JsonResponse
    {
        $jornada = Jornada::where('codigo', strtoupper($codigo))->firstOrFail();

        if ($jornada->estado === 'FINALIZADA') {
            return response()->json(['message' => 'Esta jornada ya finalizó.'], 422);
        }

        $validated = $request->validate([
            'nombre_apodo' => 'required|string|max:100',
        ]);

        $existe = Participante::where('jornada_id', $jornada->id)
            ->where('nombre_apodo', $validated['nombre_apodo'])
            ->exists();

        if ($existe) {
            return response()->json(['message' => 'Ese apodo ya está registrado en esta jornada.'], 422);
        }

        $participante = Participante::create([
            'jornada_id' => $jornada->id,
            'nombre_apodo' => $validated['nombre_apodo'],
            'puede_anotar' => false,
        ]);

        return response()->json([
            'message' => 'Te uniste a la jornada.',
            'participante' => $participante,
        ], 201);
    }

    public function votar(Request $request, string $codigo): JsonResponse
    {
        $jornada = Jornada::where('codigo', strtoupper($codigo))->firstOrFail();

        if ($jornada->metodo_seleccion !== 'VOTACION') {
            return response()->json(['message' => 'Esta jornada define el juego por sorteo, no por votación.'], 422);
        }

        $validated = $request->validate([
            'participante_id' => 'required|exists:participantes,id',
            'juego_id' => 'required|exists:juegos,id',
        ]);

        $participante = Participante::where('id', $validated['participante_id'])
            ->where('jornada_id', $jornada->id)
            ->firstOrFail();

        $juego = Juego::findOrFail($validated['juego_id']);
        if (! $juego->disponible) {
            return response()->json(['message' => 'El juego seleccionado no está disponible hoy.'], 422);
        }

        $voto = Voto::updateOrCreate(
            [
                'jornada_id' => $jornada->id,
                'participante_id' => $participante->id,
            ],
            [
                'juego_id' => $juego->id,
            ]
        );

        return response()->json([
            'message' => 'Voto registrado.',
            'voto' => $voto->load('juego'),
        ]);
    }

    public function togglePermisoAnotar(Participante $participante): JsonResponse
    {
        $participante->puede_anotar = ! $participante->puede_anotar;
        $participante->save();

        return response()->json([
            'message' => 'Permiso de anotación actualizado.',
            'participante' => $participante,
        ]);
    }
}
