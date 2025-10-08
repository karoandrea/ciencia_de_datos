<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->id('id_estudiante');
            $table->unsignedBigInteger('id_usuario')->unique();
            $table->string('codigo_estudiante', 20)->unique();
            $table->unsignedBigInteger('id_grado');
            $table->unsignedBigInteger('id_seccion');
            $table->integer('anio_ingreso');
            $table->string('nombre_padre_tutor', 200)->nullable();
            $table->string('telefono_emergencia', 20)->nullable();
            $table->string('email_padre', 100)->nullable();
            $table->enum('estado_matricula', ['Activo', 'Inactivo', 'Retirado', 'Graduado'])->default('Activo');
            $table->timestamp('fecha_matricula')->useCurrent();
            
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');
            $table->foreign('id_grado')->references('id_grado')->on('grados');
            $table->foreign('id_seccion')->references('id_seccion')->on('secciones');
        });
    }

    public function down()
    {
        Schema::dropIfExists('estudiantes');
    }
};