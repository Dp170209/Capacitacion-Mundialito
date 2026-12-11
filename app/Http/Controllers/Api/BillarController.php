<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BolaBillar;
use App\Models\Jornada;
use App\Models\Participante;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillarController extends Controller
{
    // Reparte las bolas (entre las 15) entre los equipos y excluye las sobrantes
    public function asignarBolas(Request $request, Jornada $jornada): JsonResponse
    {
        $totalBolas = (int) ($request->total_bolas ?? 15);
        $equipos = $jornada->equipos()->orderBy('id')->get();
        $numEquipos = $equipos->count();

        if ($numEquipos < 2 || $totalBolas < $numEquipos) {
            return response()->json(['message' => 'Equipos o cantidad de bolas insuficientes.'], 422);
        }

        $bolasPorEquipo = intdiv($totalBolas, $numEquipos);
        $bolasExcluidas = $totalBolas % $numEquipos;

        DB::transaction(function () use ($jornada, $equipos, $bolasPorEquipo) {
            $jornada->bolasBillar()->delete();
            $numeroActual = 1;

            foreach ($equipos as $equipo) {
                $equipo->update(['puntaje_total' => $bolasPorEquipo, 'estado' => 'EN_JUEGO']);

                for ($k = 0; $k < $bolasPorEquipo; $k++) {
                    BolaBillar::create([
                        'jornada_id' => $jornada->id,
                        'equipo_id' => $equipo->id,
                        'numero_bola' => $numeroActual++,
                        'estado' => 'EN_MESA',
                    ]);
                }
            }
        });

        return response()->json([
            'message' => "Bolas repartidas ({$bolasPorEquipo} por equipo, {$bolasExcluidas} sobrantes excluidas).",
            'equipos' => $jornada->equipos()->with('bolasBillar')->get(),
        ], 201);
    }

    // Marca una bola verde (EN_MESA) como roja (PERDIDA) y actualiza contador/eliminación
    public function marcarBolaPerdida(Request $request, BolaBillar $bola): JsonResponse
    {
        if ($bola->estado === 'PERDIDA') {
            return response()->json(['message' => 'Esta bola ya fue marcada como perdida.'], 422);
        }

        $equipo = $bola->equipo;
        if ($equipo->estado === 'ELIMINADO') {
            return response()->json(['message' => 'Este equipo ya está eliminado.'], 422);
        }

        $participante = Participante::findOrFail($request->participante_id);
        if (! $participante->puede_anotar) {
            return response()->json(['message' => 'No tienes permiso para registrar bolas perdidas.'], 403);
        }

        DB::transaction(function () use ($bola, $equipo, $participante) {
            $bola->update([
                'estado' => 'PERDIDA',
                'registrado_por_participante_id' => $participante->id,
            ]);

            $restantes = $equipo->bolasBillar()->where('estado', 'EN_MESA')->count();
            $nuevoEstado = $restantes === 0 ? 'ELIMINADO' : 'EN_JUEGO';

            $equipo->update([
                'puntaje_total' => $restantes,
                'estado' => $nuevoEstado,
            ]);
        });

        $equiposEnJuego = BolaBillar::where('jornada_id', $bola->jornada_id)
            ->where('estado', 'EN_MESA')
            ->distinct('equipo_id')
            ->count('equipo_id');

        return response()->json([
            'message' => $equiposEnJuego === 1
                ? '¡Bola perdida! Solo queda 1 equipo con bolas en la mesa: ¡tenemos ganador!'
                : 'Bola marcada como perdida (roja).',
            'equipo' => $equipo->fresh('bolasBillar'),
            'equipos_en_juego' => $equiposEnJuego,
        ]);
    }

    // Corrección auditada del organizador (devuelve bola a verde y reactiva equipo si estaba eliminado)
    public function corregirBolaOrganizador(Request $request, BolaBillar $bola): JsonResponse
    {
        $equipo = $bola->equipo;

        DB::transaction(function () use ($bola, $equipo, $request) {
            $bola->update([
                'estado' => 'EN_MESA',
                'corregido_por_user_id' => $request->user_id ?? 1,
                'motivo_correccion' => $request->motivo,
            ]);

            $restantes = $equipo->bolasBillar()->where('estado', 'EN_MESA')->count();
            $equipo->update([
                'puntaje_total' => $restantes,
                'estado' => $restantes > 0 ? 'EN_JUEGO' : 'ELIMINADO',
            ]);
        });

        return response()->json([
            'message' => 'Corrección aplicada y auditada por el organizador.',
            'bola' => $bola->fresh('corregidoPor:id,name'),
            'equipo' => $equipo->fresh('bolasBillar'),
        ]);
    }
}