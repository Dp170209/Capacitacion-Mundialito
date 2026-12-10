<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

//contruccion de la tabla de Equipo con sus relaciones con las tablas de jornada, participante e historial de puntajes
class Equipo extends Model
{
    protected $table = 'equipos';

    protected $fillable = [
        'jornada_id',
        'nombre',
        'puntaje_total',
        'es_ganador',
        'estado',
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
    public function bolasBillar(): HasMany
    {
    return $this->hasMany(BolaBillar::class);
    }
}