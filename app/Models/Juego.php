<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

//creacion de la tabla de juegos con su repectiva relacion con la tabla de jornada
class Juego extends Model
{
    use softDeletes;

    protected $table = 'juegos';

    protected $fillable = [
        'nombre',
        'disponible',
    ];

    public function jornadas(): HasMany{
        return $this->hasMany(Jornada::class, 'juego_id');
    }
}
