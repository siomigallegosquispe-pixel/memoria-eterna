<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitudes_publicacion', function (Blueprint $table) {
            $table->id();

            // Familiar que solicita permiso para publicar.
            $table->foreignId('familiar_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Persona fallecida cuyo memorial recibirá la publicación.
            $table->foreignId('fallecido_id')
                ->constrained('fallecidos')
                ->restrictOnDelete();

            // Estado de revisión de la solicitud.
            $table->enum('estado', [
                'pendiente',
                'aprobada',
                'rechazada',
            ])->default('pendiente');

            // Administrador que revisó la solicitud.
            $table->foreignId('revisado_por')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('revisado_en')->nullable();

            // Autorización concedida después de aprobar la solicitud.
            $table->foreignId('autorizacion_id')
                ->nullable()
                ->constrained('autorizacion_publicacions')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['familiar_id', 'estado']);
            $table->index(['fallecido_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes_publicacion');
    }
};
