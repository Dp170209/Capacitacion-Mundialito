<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

//creacion de la tabla voto con sus relaciones con la tablas de jornada, participante y juego
class Voto extends Model
{
    protected $table = 'votos';

    protected $fillable = [
        'jornada_id',
        'participante_id',
        'juego_id',
    ];

    public function jornada(): BelongsTo
    {
        return $this->belongsTo(Jornada::class, 'jornada_id');
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'participante_id');
    }

    public function juego(): BelongsTo
    {
        return $this->belongsTo(Juego::class, 'juego_id');
    }
}