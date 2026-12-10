<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BolaBillar extends Model
{
    protected $fillable = [
        'jornada_id', 'equipo_id', 'numero_bola', 'estado',
        'registrado_por_participante_id', 'corregido_por_user_id', 'motivo_correccion',
    ];

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class);
    }

    public function corregidoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'corregido_por_user_id');
    }
}