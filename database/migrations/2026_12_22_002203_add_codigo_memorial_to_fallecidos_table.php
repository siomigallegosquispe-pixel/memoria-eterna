<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fallecidos', function (Blueprint $table) {
            $table->uuid('codigo_memorial')
                ->nullable()
                ->unique()
                ->after('id');
        });

        // Asignar un código único a los registros existentes.
        DB::table('fallecidos')
            ->whereNull('codigo_memorial')
            ->orderBy('id')
            ->chunkById(100, function ($fallecidos) {
                foreach ($fallecidos as $fallecido) {
                    DB::table('fallecidos')
                        ->where('id', $fallecido->id)
                        ->update([
                            'codigo_memorial' => (string) Str::uuid(),
                        ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('fallecidos', function (Blueprint $table) {
            $table->dropUnique(['codigo_memorial']);
            $table->dropColumn('codigo_memorial');
        });
    }
};
