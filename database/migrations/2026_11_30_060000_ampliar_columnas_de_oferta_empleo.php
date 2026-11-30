<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Amplía columnas de oferta_empleo que eran muy cortas
 * (la descripción solo aceptaba 100 caracteres). Solo agranda; no se pierden datos.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('oferta_empleo', function (Blueprint $table) {
            $table->string('titulo', 100)->change();
            $table->string('descripcion', 1000)->nullable()->change();
            $table->string('ubicacion', 100)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('oferta_empleo', function (Blueprint $table) {
            $table->string('titulo', 50)->change();
            $table->string('descripcion', 100)->nullable()->change();
            $table->string('ubicacion', 30)->nullable()->change();
        });
    }
};
