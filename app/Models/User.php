<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'is_active',
    'fallecido_id',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdministrator(): bool
    {
        return $this->role === 'administrador';
    }

    public function isFamilyMember(): bool
    {
        return $this->role === 'familiar';
    }

    public function fallecido(): BelongsTo
    {
        return $this->belongsTo(Fallecido::class, 'fallecido_id');
    }

    public function recuerdosPublicados(): HasMany
    {
        return $this->hasMany(Recuerdo::class, 'familiar_id');
    }

    public function testimoniosPublicados(): HasMany
    {
        return $this->hasMany(Testimonio::class, 'familiar_id');
    }

    public function recuerdosModerados(): HasMany
    {
        return $this->hasMany(Recuerdo::class, 'moderado_por');
    }

    public function testimoniosModerados(): HasMany
    {
        return $this->hasMany(Testimonio::class, 'moderado_por');
    }

    /**
     * Autorizaciones recibidas por el familiar.
     */
    public function autorizacionesRecibidas(): HasMany
    {
        return $this->hasMany(
            AutorizacionPublicacion::class,
            'familiar_id'
        );
    }

    /**
     * Autorizaciones concedidas por el administrador.
     */
    public function autorizacionesOtorgadas(): HasMany
    {
        return $this->hasMany(
            AutorizacionPublicacion::class,
            'autorizado_por'
        );
    }
}
