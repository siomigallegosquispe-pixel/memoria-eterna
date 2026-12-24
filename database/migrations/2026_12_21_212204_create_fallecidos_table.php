<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fallecidos', function (Blueprint $table) {
            $table->id();

            // Datos personales
            $table->string('nombres', 150);
            $table->string('apellidos', 150);
            $table->date('fecha_nacimiento')->nullable();
            $table->date('fecha_fallecimiento');

            // Información del memorial
            $table->text('biografia')->nullable();
            $table->string('fotografia')->nullable();

            // Ubicación física en el cementerio
            $table->string('sector', 100)->nullable();
            $table->string('pabellon', 100)->nullable();
            $table->string('fila', 50)->nullable();
            $table->string('numero_nicho', 50)->nullable();

            // Administrador que realizó el registro
            $table->foreignId('registrado_por')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Estado del registro
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fallecidos');
    }
};
