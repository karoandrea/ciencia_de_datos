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
        Schema::create('calificaciones', function (Blueprint $table) {
            $table->id('id_calificacion');
            $table->unsignedBigInteger('id_estudiante');
            $table->unsignedBigInteger('id_curso');
            $table->unsignedBigInteger('id_periodo');
            $table->decimal('nota_numerica', 5, 2);
            $table->unsignedBigInteger('id_escala');
            $table->text('observaciones')->nullable();
            $table->timestamp('fecha_registro')->useCurrent();
            $table->unsignedBigInteger('id_docente_registro');
            $table->timestamp('fecha_modificacion')->nullable()->useCurrentOnUpdate();
            
            $table->foreign('id_estudiante')->references('id_estudiante')->on('estudiantes');
            $table->foreign('id_curso')->references('id_curso')->on('cursos');
            $table->foreign('id_periodo')->references('id_periodo')->on('periodos_escolares');
            $table->foreign('id_escala')->references('id_escala')->on('escalas_calificacion');
            $table->foreign('id_docente_registro')->references('id_docente')->on('docentes');
            
            $table->unique(['id_estudiante', 'id_curso', 'id_periodo'], 'unique_calificacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calificaciones');
    }
};
