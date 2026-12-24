<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recuerdo extends Model
{
    protected $table = 'recuerdos';

    protected $fillable = [
        'fallecido_id',
        'familiar_id',
        'fotografia',
        'descripcion',
        'estado',
        'moderado_por',
        'moderado_en',
    ];

    protected function casts(): array
    {
        return [
            'moderado_en' => 'datetime',
        ];
    }

    // Persona fallecida a cuyo memorial pertenece el recuerdo.
    public function fallecido(): BelongsTo
    {
        return $this->belongsTo(Fallecido::class);
    }

    // Familiar que publicó el recuerdo.
    public function familiar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'familiar_id');
    }

    // Administrador que revisó el recuerdo.
    public function moderador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderado_por');
    }
}
