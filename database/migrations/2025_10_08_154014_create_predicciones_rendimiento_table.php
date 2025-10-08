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
        Schema::create('predicciones_rendimiento', function (Blueprint $table) {
            $table->id('id_prediccion');
            $table->unsignedBigInteger('id_estudiante');
            $table->unsignedBigInteger('id_periodo');
            $table->decimal('probabilidad_aprobacion', 5, 2); // Porcentaje 0-100
            $table->enum('nivel_riesgo', ['Bajo', 'Medio', 'Alto', 'Crítico']);
            $table->json('cursos_en_riesgo')->nullable(); // Array de IDs de cursos
            $table->json('factores_riesgo')->nullable(); // Factores que afectan el rendimiento
            $table->timestamp('fecha_prediccion')->useCurrent();
            $table->string('modelo_ia_version', 50)->nullable();
            
            $table->foreign('id_estudiante')->references('id_estudiante')->on('estudiantes');
            $table->foreign('id_periodo')->references('id_periodo')->on('periodos_escolares');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('predicciones_rendimiento');
    }
};
