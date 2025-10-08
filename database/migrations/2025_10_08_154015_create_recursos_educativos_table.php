<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('recursos_educativos', function (Blueprint $table) {
            $table->id('id_recurso');
            $table->string('titulo', 200);
            $table->text('descripcion')->nullable();
            $table->enum('tipo_recurso', ['Video', 'PDF', 'Enlace', 'Ejercicio', 'Tutoría']);
            $table->string('url', 500)->nullable();
            $table->unsignedBigInteger('id_curso')->nullable();
            $table->enum('nivel_dificultad', ['Básico', 'Intermedio', 'Avanzado'])->default('Básico');
            $table->integer('duracion_minutos')->nullable();
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->boolean('estado')->default(true);
            
            $table->foreign('id_curso')->references('id_curso')->on('cursos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recursos_educativos');
    }
};
