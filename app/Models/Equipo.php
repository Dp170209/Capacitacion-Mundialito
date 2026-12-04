<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipo extends Model
{
    protected $table = 'equipos';

    protected $fillable = [
        'jornada_id',
        'nombre',
        'puntaje_total',
        'es_ganador',
    ];

    public function jornada(): BelongsTo
    {
        return $this->belongsTo(Jornada::class, 'jornada_id');
    }

    public function participantes(): HasMany
    {
        return $this->hasMany(Participante::class, 'equipo_id');
    }

    public function historialPuntajes(): HasMany
    {
        return $this->hasMany(HistorialPuntaje::class, 'equipo_id');
    }
}