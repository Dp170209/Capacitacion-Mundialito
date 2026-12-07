<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipo;
use App\Models\Jornada;
use App\Models\Juego;
use App\Models\Voto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class JornadaController extends Controller
{
    public function index(): JsonResponse
    {
        $jornadas = Jornada::with(['organizador:id,name', 'juego', 'equipos'])->latest()->get();

        return response()->json($jornadas);
    }

    public function showByCodigo(string $codigo): JsonResponse
    {
        $jornada = Jornada::with([
            'organizador:id,name',
            'juego',
            'equipos.participantes',
            'participantes',
            'votos.juego',
        ])->where('codigo', strtoupper($codigo))->firstOrFail();

        return response()->json($jornada);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'titulo' => 'required|string|max:150',
            'metodo_seleccion' => 'required|in:VOTACION,SORTEO',
            'equipos' => 'required|array|min:2',
            'equipos.*' => 'required|string|max:100',
        ]);

        return DB::transaction(function () use ($validated) {
            do {
                $codigo = 'MC-' . strtoupper(Str::random(4));
            } while (Jornada::where('codigo', $codigo)->exists());

            $jornada = Jornada::create([
                'user_id' => $validated['user_id'] ?? 1,
                'titulo' => $validated['titulo'],
                'codigo' => $codigo,
                'metodo_seleccion' => $validated['metodo_seleccion'],
                'estado' => 'CONVOCATORIA',
            ]);

            foreach ($validated['equipos'] as $nombreEquipo) {
                Equipo::create([
                    'jornada_id' => $jornada->id,
                    'nombre' => $nombreEquipo,
                ]);
            }

            return response()->json($jornada->load('equipos'), 201);
        });
    }

    public function definirJuego(Request $request, Jornada $jornada): JsonResponse
    {
        if ($jornada->metodo_seleccion === 'SORTEO') {
            $juego = Juego::where('disponible', true)->inRandomOrder()->first();

            if (! $juego) {
                return response()->json(['message' => 'No hay juegos disponibles para sortear.'], 422);
            }
        } else {
            $conteoVotos = Voto::select('juego_id', DB::raw('count(*) as total'))
                ->where('jornada_id', $jornada->id)
                ->groupBy('juego_id')
                ->orderByDesc('total')
                ->first();

            if ($conteoVotos) {
                $juego = Juego::find($conteoVotos->juego_id);
            } else {
                $validated = $request->validate([
                    'juego_id' => 'required|exists:juegos,id',
                ]);
                $juego = Juego::findOrFail($validated['juego_id']);
            }
        }

        $jornada->update([
            'juego_id' => $juego->id,
            'estado' => 'SELECCION',
        ]);

        return response()->json([
            'message' => "Juego elegido: {$juego->nombre}. Ahora forma los equipos.",
            'jornada' => $jornada->load('juego'),
        ]);
    }

    public function asignarEquipos(Request $request, Jornada $jornada): JsonResponse
    {
        $validated = $request->validate([
            'modo' => 'required|in:MANUAL,SORTEO',
            'asignaciones' => 'required_if:modo,MANUAL|array|min:1',
            'asignaciones.*.participante_id' => 'required_if:modo,MANUAL|exists:participantes,id',
            'asignaciones.*.equipo_id' => 'required_if:modo,MANUAL|exists:equipos,id',
        ]);

        $equipos = $jornada->equipos()->get();
        if ($equipos->count() < 2) {
            return response()->json(['message' => 'Se necesitan al menos 2 equipos en la jornada.'], 422);
        }

        if ($validated['modo'] === 'SORTEO') {
            $participantes = $jornada->participantes()->inRandomOrder()->get();

            if ($participantes->count() < 2) {
                return response()->json(['message' => 'Se necesitan al menos 2 participantes para repartir equipos.'], 422);
            }

            $totalEquipos = $equipos->count();
            foreach ($participantes as $index => $participante) {
                $equipoAsignado = $equipos[$index % $totalEquipos];
                $participante->update(['equipo_id' => $equipoAsignado->id]);
            }
        } else {
            foreach ($validated['asignaciones'] as $item) {
                $jornada->participantes()
                    ->where('id', $item['participante_id'])
                    ->update(['equipo_id' => $item['equipo_id']]);
            }
        }

        $jornada->update(['estado' => 'EN_CURSO']);

        return response()->json([
            'message' => 'Equipos listos (pueden ser de 1 o más integrantes). ¡Jornada en curso!',
            'jornada' => $jornada->load('equipos.participantes'),
        ]);
    }

    public function finalizar(Jornada $jornada): JsonResponse
    {
        return DB::transaction(function () use ($jornada) {
            $equipos = $jornada->equipos()->orderByDesc('puntaje_total')->get();

            if ($equipos->isEmpty()) {
                return response()->json(['message' => 'No hay equipos en esta jornada.'], 422);
            }

            $puntajeMaximo = $equipos->first()->puntaje_total;

            foreach ($equipos as $equipo) {
                $equipo->update([
                    'es_ganador' => ($equipo->puntaje_total === $puntajeMaximo && $puntajeMaximo > 0),
                ]);
            }

            $jornada->update(['estado' => 'FINALIZADA']);

            return response()->json([
                'message' => 'Jornada finalizada.',
                'podio' => $jornada->equipos()->with('participantes')->orderByDesc('puntaje_total')->get(),
            ]);
        });
    }
}
