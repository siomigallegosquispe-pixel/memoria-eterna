<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Fallecido extends Model
{
    protected $table = 'fallecidos';

    protected $fillable = [
        'nombres',
        'apellidos',
        'fecha_nacimiento',
        'fecha_fallecimiento',
        'biografia',
        'fotografia',
        'seccion',
        'sector',
        'pabellon',
        'fila',
        'numero_nicho',
        'registrado_por',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'fecha_fallecimiento' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Generar un código permanente para cada nuevo memorial.
     */
    protected static function booted(): void
    {
        static::creating(function (Fallecido $fallecido) {
            if (empty($fallecido->codigo_memorial)) {
                $fallecido->codigo_memorial = (string) Str::uuid();
            }
        });
    }

    /**
     * Administrador que registró al fallecido.
     */
    public function administrador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    /**
     * Fotografías y recuerdos del memorial.
     */
    public function recuerdos(): HasMany
    {
        return $this->hasMany(Recuerdo::class);
    }

    /**
     * Testimonios del memorial.
     */
    public function testimonios(): HasMany
    {
        return $this->hasMany(Testimonio::class);
    }
}
