<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

//creacion de la tabla participante con sus relaciones con las tablas de jornada, equipo y votos
class Participante extends Model
{
    protected $table = 'participantes';

    protected $fillable = [
        'jornada_id',
        'equipo_id',
        'nombre_apodo',
        'puede_anotar',
    ];

    public function jornada(): BelongsTo
    {
        return $this->belongsTo(Jornada::class, 'jornada_id');
    }

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }

    public function votos(): HasMany
    {
        return $this->hasMany(Voto::class, 'participante_id');
    }
}