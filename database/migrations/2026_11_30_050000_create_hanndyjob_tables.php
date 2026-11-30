<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tablas propias de HanndyJob.
 *
 * Las tablas se crearon primero a mano en MySQL; esta migración las crea solo
 * si no existen. Así, en una base que ya las tiene no cambia nada, y en una
 * base nueva (o en las pruebas) se crean igual que en MySQL.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('perfil_empleador')) {
            Schema::create('perfil_empleador', function (Blueprint $table) {
                $table->integer('id_perfil_empleador', true);
                $table->string('razon_social', 30);
                $table->string('nit', 15);
                $table->string('correo', 30);
                $table->string('telefono', 15);
                $table->string('descripcion_empresa', 400)->nullable();
                $table->string('direccion', 30)->nullable();
                $table->string('ciudad', 15)->nullable();
                $table->string('logo', 500)->nullable();
                $table->unsignedBigInteger('id_user')->nullable();
                $table->foreign('id_user', 'fk_empleador_user')->references('id')->on('users');
            });
        }

        if (! Schema::hasTable('perfil_trabajador')) {
            Schema::create('perfil_trabajador', function (Blueprint $table) {
                $table->integer('id_perfil_trabajador', true);
                $table->string('nombre', 10)->nullable();
                $table->string('apellido', 10)->nullable();
                $table->string('tipo_documento', 10)->nullable();
                $table->string('numero_documento', 15)->nullable();
                $table->string('correo', 50)->nullable();
                $table->string('telefono', 15)->nullable();
                $table->string('profesion', 50)->nullable();
                $table->string('experiencia', 500)->nullable();
                $table->string('descripcion', 500)->nullable();
                $table->string('direccion', 20)->nullable();
                $table->string('disponibilidad', 10)->nullable();
                $table->string('foto_perfil', 300)->nullable();
            });
        }

        if (! Schema::hasTable('oferta_empleo')) {
            Schema::create('oferta_empleo', function (Blueprint $table) {
                $table->integer('id_oferta', true);
                $table->integer('id_perfil_empleador');
                $table->integer('id_perfil_trabajador')->nullable();
                $table->string('titulo', 50);
                $table->string('descripcion', 100)->nullable();
                $table->string('salario', 50)->nullable();
                $table->string('ubicacion', 30)->nullable();
                $table->string('tipo_contrato', 20)->nullable();
                $table->string('jornada', 15)->nullable();
                $table->date('fecha_publicacion')->nullable();
                $table->string('estado', 10)->default('activa');
                $table->foreign('id_perfil_empleador', 'fk_oferta_empleador')->references('id_perfil_empleador')->on('perfil_empleador');
                $table->foreign('id_perfil_trabajador', 'oferta_empleo_ibfk_2')->references('id_perfil_trabajador')->on('perfil_trabajador');
            });
            $this->check('oferta_empleo', 'chk_oferta_estado', "estado IN ('activa','cerrada')");
        }

        if (! Schema::hasTable('postulacion')) {
            Schema::create('postulacion', function (Blueprint $table) {
                $table->integer('id_postulacion', true);
                $table->integer('id_perfil_trabajador');
                $table->integer('id_oferta');
                $table->date('fecha_postulacion')->nullable();
                $table->string('estado', 15)->default('pendiente');
                $table->string('mensaje', 200)->nullable();
                $table->foreign('id_perfil_trabajador', 'postulacion_ibfk_1')->references('id_perfil_trabajador')->on('perfil_trabajador');
                $table->foreign('id_oferta', 'postulacion_ibfk_2')->references('id_oferta')->on('oferta_empleo');
            });
            $this->check('postulacion', 'chk_postulacion_estado', "estado IN ('pendiente','aceptada','rechazada')");
        }

        if (! Schema::hasTable('contratacion')) {
            Schema::create('contratacion', function (Blueprint $table) {
                $table->integer('id_contratacion', true);
                $table->integer('id_perfil_empleador');
                $table->date('fecha_contratacion')->nullable();
                $table->date('fecha_inicio')->nullable();
                $table->string('estado', 20)->default('activo');
                $table->string('observaciones', 300)->nullable();
                $table->integer('id_perfil_trabajador')->nullable();
                $table->foreign('id_perfil_empleador', 'contratacion_ibfk_1')->references('id_perfil_empleador')->on('perfil_empleador');
                $table->foreign('id_perfil_trabajador', 'contratacion_ibfk_2')->references('id_perfil_trabajador')->on('perfil_trabajador');
            });
            $this->check('contratacion', 'chk_contratacion_estado', "estado IN ('activo','finalizado','cancelado')");
        }

        if (! Schema::hasTable('calificaciones')) {
            Schema::create('calificaciones', function (Blueprint $table) {
                $table->integer('id_calificaciones', true);
                $table->integer('id_contratacion');
                $table->integer('id_perfil_trabajador');
                $table->integer('id_perfil_empleador');
                $table->tinyInteger('puntaje');
                $table->string('comentarios', 300)->nullable();
                $table->date('fecha')->nullable();
                $table->foreign('id_contratacion', 'calificaciones_ibfk_1')->references('id_contratacion')->on('contratacion');
                $table->foreign('id_perfil_trabajador', 'calificaciones_ibfk_2')->references('id_perfil_trabajador')->on('perfil_trabajador');
                $table->foreign('id_perfil_empleador', 'calificaciones_ibfk_3')->references('id_perfil_empleador')->on('perfil_empleador');
            });
            $this->check('calificaciones', 'chk_calificaciones_puntaje', 'puntaje BETWEEN 1 AND 5');
        }

        if (! Schema::hasTable('chatbot')) {
            Schema::create('chatbot', function (Blueprint $table) {
                $table->integer('id_chatbot', true);
                $table->integer('id_perfil_empleador')->nullable();
                $table->integer('id_perfil_trabajador')->nullable();
                $table->string('consultas', 300)->nullable();
                $table->string('informacion', 300)->nullable();
                $table->string('preguntas_frecuentes', 300)->nullable();
                $table->foreign('id_perfil_empleador', 'chatbot_ibfk_1')->references('id_perfil_empleador')->on('perfil_empleador');
                $table->foreign('id_perfil_trabajador', 'chatbot_ibfk_2')->references('id_perfil_trabajador')->on('perfil_trabajador');
            });
        }
    }

    public function down(): void
    {
        // No se borran las tablas al revertir: contienen los datos del proyecto.
    }

    /** Agrega una regla CHECK (solo en MySQL/MariaDB; SQLite de las pruebas no la necesita). */
    private function check(string $tabla, string $nombre, string $condicion): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement("ALTER TABLE `$tabla` ADD CONSTRAINT `$nombre` CHECK ($condicion)");
        }
    }
};
