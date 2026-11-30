<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Amplía columnas que eran muy cortas para datos reales
 * (ej: "Maximiliano" no cabía en nombre varchar(10)).
 * Solo agranda; no se pierde ningún dato.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perfil_trabajador', function (Blueprint $table) {
            $table->string('nombre', 50)->nullable()->change();
            $table->string('apellido', 50)->nullable()->change();
            $table->string('correo', 100)->nullable()->change();
            $table->string('direccion', 100)->nullable()->change();
        });

        Schema::table('perfil_empleador', function (Blueprint $table) {
            $table->string('razon_social', 100)->change();
            $table->string('correo', 100)->change();
            $table->string('direccion', 100)->nullable()->change();
            $table->string('ciudad', 50)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('perfil_trabajador', function (Blueprint $table) {
            $table->string('nombre', 10)->nullable()->change();
            $table->string('apellido', 10)->nullable()->change();
            $table->string('correo', 50)->nullable()->change();
            $table->string('direccion', 20)->nullable()->change();
        });

        Schema::table('perfil_empleador', function (Blueprint $table) {
            $table->string('razon_social', 30)->change();
            $table->string('correo', 30)->change();
            $table->string('direccion', 30)->nullable()->change();
            $table->string('ciudad', 15)->nullable()->change();
        });
    }
};
