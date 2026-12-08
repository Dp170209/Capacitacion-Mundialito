<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


//construccion de tabla historial puntaje con las relaciones que tiene con la tabla equipo, user y participante
class HistorialPuntaje extends Model
{
    protected $table = 'historial_puntajes';

    protected $fillable = [
        'equipo_id',
        'participante_id',
        'user_id',
        'puntos',
        'es_correccion',
        'motivo',
    ];

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'participante_id');
    }

    public function organizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}