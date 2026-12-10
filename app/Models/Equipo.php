<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipo extends Model
{
    protected $fillable = [
        'jornada_id',
        'nombre',
        'puntaje_total',
        'estado',
        'es_ganador',
    ];

    public function jornada(): BelongsTo {
        return $this->belongsTo(Jornada::class);
    }

    public function participantes(): HasMany {
        return $this->hasMany(Participante::class);
    }

    public function historialPuntajes(): HasMany {
        return $this->hasMany(HistorialPuntaje::class);
    }

    public function bolasBillar(): HasMany {
        return $this->hasMany(BolaBillar::class);
    }
}