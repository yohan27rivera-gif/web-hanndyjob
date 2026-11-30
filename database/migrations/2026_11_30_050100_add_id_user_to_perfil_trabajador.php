<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Enlaza cada perfil de trabajador con su cuenta de usuario (tabla users),
 * igual que ya lo hace perfil_empleador. Un usuario tiene un solo perfil.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('perfil_trabajador', 'id_user')) {
            return;
        }

        Schema::table('perfil_trabajador', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user')->nullable()->unique('uq_trabajador_user');
            $table->foreign('id_user', 'fk_trabajador_user')->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::table('perfil_trabajador', function (Blueprint $table) {
            $table->dropForeign('fk_trabajador_user');
            $table->dropUnique('uq_trabajador_user');
            $table->dropColumn('id_user');
        });
    }
};
