<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AutorizacionPublicacion extends Model
{
    protected $table = 'autorizacion_publicacions';

    protected $fillable = [
        'familiar_id',
        'autorizado_por',
        'fecha_inicio',
        'fecha_fin',
        'revocada_en',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'datetime',
            'fecha_fin' => 'datetime',
            'revocada_en' => 'datetime',
        ];
    }

    public function familiar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'familiar_id');
    }

    public function administrador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'autorizado_por');
    }

    public function estaVigente(): bool
    {
        return $this->revocada_en === null
            && $this->fecha_inicio->isPast()
            && $this->fecha_fin->isFuture();
    }
}
