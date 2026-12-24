<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recuerdos', function (Blueprint $table) {
            $table->id();

            // Memorial al que pertenece la fotografía.
            $table->foreignId('fallecido_id')
                ->constrained('fallecidos')
                ->restrictOnDelete();

            // Familiar que publicó el recuerdo.
            $table->foreignId('familiar_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('fotografia');
            $table->string('descripcion', 500)->nullable();

            // Estado de moderación.
            $table->enum('estado', [
                'pendiente',
                'aprobado',
                'rechazado',
            ])->default('pendiente');

            $table->foreignId('moderado_por')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('moderado_en')->nullable();

            $table->timestamps();

            $table->index(['fallecido_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recuerdos');
    }
};
