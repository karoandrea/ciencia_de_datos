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
        Schema::create('seguimiento_intervenciones', function (Blueprint $table) {
            $table->id('id_seguimiento');
            $table->unsignedBigInteger('id_recomendacion');
            $table->decimal('progreso_porcentaje', 5, 2)->default(0.00);
            $table->integer('tiempo_dedicado_minutos')->default(0);
            $table->integer('calificacion_estudiante')->nullable(); // 1-5 estrellas
            $table->text('comentarios_estudiante')->nullable();
            $table->timestamp('fecha_actualizacion')->useCurrent()->useCurrentOnUpdate();
            
            $table->foreign('id_recomendacion')->references('id_recomendacion')->on('recomendaciones_ia');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seguimiento_intervenciones');
    }
};
