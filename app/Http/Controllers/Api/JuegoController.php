<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Juego;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JuegoController extends Controller
{
    public function index(): JsonResponse
    {
        $juegos = Juego::orderBy('id')->get();

        return response()->json($juegos);
    }

    public function store(Request $request): JsonResponse
    {
        $juego = Juego::create([
            'nombre' => $request->nombre,
            'disponible' => $request->disponible ?? true,
        ]);

        return response()->json($juego, 201);
    }

    public function toggleDisponibilidad(Juego $juego): JsonResponse
    {
        $juego->disponible = ! $juego->disponible;
        $juego->save();

        return response()->json([
            'message' => 'Disponibilidad actualizada.',
            'juego' => $juego,
        ]);
    }
}
