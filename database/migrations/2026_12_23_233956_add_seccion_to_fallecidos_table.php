<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fallecidos', function (Blueprint $table) {
            $table->string('seccion', 100)->nullable()->after('numero_nicho');
        });
    }

    public function down(): void
    {
        Schema::table('fallecidos', function (Blueprint $table) {
            $table->dropColumn('seccion');
        });
    }
};
