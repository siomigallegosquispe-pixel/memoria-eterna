<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('autorizacion_publicacions', function (Blueprint $table) {
            $table->id();

            // Familiar autorizado para publicar.
            $table->foreignId('familiar_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Administrador que concede el permiso.
            $table->foreignId('autorizado_por')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Inicio y vencimiento de la autorización.
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin');

            // Permite revocar el permiso antes de los 30 minutos.
            $table->dateTime('revocada_en')->nullable();

            $table->timestamps();

            $table->index(['familiar_id', 'fecha_fin']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autorizacion_publicacions');
    }
};
