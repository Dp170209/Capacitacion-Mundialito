<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use PHPUnit\Framework\MockObject\ReturnValueNotConfiguredException;

class BolaBillar extends Model
{
    protected $fillable = [
        'jornada_id',
        'equipo_id',
        'numero_bola',
        'estado',
        'registrado_por_participante_id',
        'corregido_por_user_id',
        'motivo_correccion',
    ];

    public function jornada(): BelongsTo {
        return $this->belongsTo(Jornada::class);
    }

    public function equipo(): BelongsTo {
        return $this->belongsTo(Equipo::class);
    }

    public function registradoPor(): BelongsTo {
        return $this->belongsTo(Participante::class, 'registrado_por_participante_id');
    }

    public function corregidoPor(): BelongsTo {
        return $this->belongsTo(User::class, 'corregido_por_user_id');
    }

}