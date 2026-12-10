<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jornada extends Model
{
    protected $fillable = [
        'user_id',
        'juego_id',
        'titulo',
        'codigo',
        'metodo_seleccion',
        'estado',
    ];

    public function organizador(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function juego(): BelongsTo {
        return $this->belongsTo(Juego::class);
    }

    public function equipos(): HasMany {
        return $this->hasMany(Equipo::class);
    }

    public function participantes(): HasMany {
        return $this->hasMany(Participante::class);
    }

    public function votos(): HasMany {
        return $this->hasMany(Voto::class);
    }

    public function partidosCanchitas(): HasMany {
        return $this->hasMany(PartidoCanchita::class);
    }

    public function bolasBillar(): HasMany {
        return $this->hasMany(BolaBillar::class);
    }
}