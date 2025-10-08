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
        Schema::create('recomendaciones_ia', function (Blueprint $table) {
            $table->id('id_recomendacion');
            $table->unsignedBigInteger('id_estudiante');
            $table->unsignedBigInteger('id_prediccion');
            $table->unsignedBigInteger('id_recurso');
            $table->text('motivo_recomendacion')->nullable();
            $table->enum('prioridad', ['Baja', 'Media', 'Alta', 'Urgente'])->default('Media');
            $table->enum('estado', ['Pendiente', 'En Progreso', 'Completado', 'Ignorado'])->default('Pendiente');
            $table->timestamp('fecha_recomendacion')->useCurrent();
            $table->timestamp('fecha_completado')->nullable();
            
            $table->foreign('id_estudiante')->references('id_estudiante')->on('estudiantes');
            $table->foreign('id_prediccion')->references('id_prediccion')->on('predicciones_rendimiento');
            $table->foreign('id_recurso')->references('id_recurso')->on('recursos_educativos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recomendaciones_ia');
    }
};
