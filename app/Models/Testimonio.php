<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonio extends Model
{
    protected $table = 'testimonios';

    protected $fillable = [
        'fallecido_id',
        'familiar_id',
        'contenido',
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

    // Persona fallecida a cuyo memorial pertenece el testimonio.
    public function fallecido(): BelongsTo
    {
        return $this->belongsTo(Fallecido::class);
    }

    // Familiar que escribió el testimonio.
    public function familiar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'familiar_id');
    }

    // Administrador que revisó el testimonio.
    public function moderador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderado_por');
    }
}
