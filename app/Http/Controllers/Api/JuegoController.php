<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CrearJuegoRequest;
use App\Models\Juego;
use Illuminate\Http\JsonResponse;

class JuegoController extends Controller
{
    public function listar(): JsonResponse
    {
        $juegos = Juego::orderBy('id')->get();

        return response()->json($juegos);
    }

    public function crear(CrearJuegoRequest $request): JsonResponse
    {
        $juego = Juego::create([
            'nombre' => $request->nombre,
            'disponible' => $request->disponible ?? true,
        ]);

        return response()->json($juego, 201);
    }

    public function cambiarDisponibilidad(Juego $juego): JsonResponse
    {
        $juego->disponible = ! $juego->disponible;
        $juego->save();

        return response()->json([
            'message' => 'Disponibilidad actualizada.',
            'juego' => $juego,
        ]);
    }
}