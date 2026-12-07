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
        return DB::transaction(function () use ($request) {
            do {
                $codigo = 'MC-' . strtoupper(Str::random(4));
            } while (Jornada::where('codigo', $codigo)->exists());

            $jornada = Jornada::create([
                'user_id' => $request->user_id ?? 1,
                'titulo' => $request->titulo,
                'codigo' => $codigo,
                'metodo_seleccion' => $request->metodo_seleccion,
                'estado' => 'CONVOCATORIA',
            ]);

            foreach ($request->equipos as $nombreEquipo) {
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
                $juego = Juego::findOrFail($request->juego_id);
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
        $equipos = $jornada->equipos()->get();
        if ($equipos->count() < 2) {
            return response()->json(['message' => 'Se necesitan al menos 2 equipos en la jornada.'], 422);
        }

        if ($request->modo === 'SORTEO') {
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
            foreach ($request->asignaciones as $item) {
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
