<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudPublicacion extends Model
{
    protected $table = 'solicitudes_publicacion';

    protected $fillable = [
        'familiar_id',
        'fallecido_id',
        'estado',
        'revisado_por',
        'revisado_en',
        'autorizacion_id',
    ];

    protected function casts(): array
    {
        return [
            'revisado_en' => 'datetime',
        ];
    }

    public function familiar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'familiar_id');
    }

    public function fallecido(): BelongsTo
    {
        return $this->belongsTo(Fallecido::class, 'fallecido_id');
    }

    public function revisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revisado_por');
    }

    public function autorizacion(): BelongsTo
    {
        return $this->belongsTo(
            AutorizacionPublicacion::class,
            'autorizacion_id'
        );
    }
}
