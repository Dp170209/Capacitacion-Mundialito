<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

// creacion de la tabla jornada con sus repectivas relaciones con las tablas de user, juego, equipo, participante y voto
class Jornada extends Model
{
    use SoftDeletes;

    protected $table = 'jornadas';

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
        return $this->belongsTo(Juego::class, 'juego_id');
    }

    public function equipos(): HasMany {
        return $this->hasMany(Equipo::class, 'jornada_id');
    }

    public function participantes(): HasMany {
        return $this->hasMany(Participante::class, 'jornada_id');
    }

    public function votos(): HasMany {
        return $this->hasMany(Voto::class, 'jornada_id');
    }
    public function partidosCanchitas(): HasMany
    {
    return $this->hasMany(PartidoCanchita::class);
    }

    public function bolasBillar(): HasMany
    {
    return $this->hasMany(BolaBillar::class);
    }
}