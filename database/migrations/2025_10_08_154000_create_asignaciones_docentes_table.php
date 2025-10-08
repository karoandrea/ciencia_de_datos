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
        Schema::create('asignaciones_docentes', function (Blueprint $table) {
            $table->id('id_asignacion');
            $table->unsignedBigInteger('id_docente');
            $table->unsignedBigInteger('id_curso');
            $table->unsignedBigInteger('id_grado');
            $table->unsignedBigInteger('id_seccion');
            $table->unsignedBigInteger('id_periodo');
            $table->timestamp('fecha_asignacion')->useCurrent();
            $table->boolean('estado')->default(true);
            
            $table->foreign('id_docente')->references('id_docente')->on('docentes');
            $table->foreign('id_curso')->references('id_curso')->on('cursos');
            $table->foreign('id_grado')->references('id_grado')->on('grados');
            $table->foreign('id_seccion')->references('id_seccion')->on('secciones');
            $table->foreign('id_periodo')->references('id_periodo')->on('periodos_escolares');
            
            $table->unique(['id_docente', 'id_curso', 'id_grado', 'id_seccion', 'id_periodo'], 'unique_asignacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asignaciones_docentes');
    }
};
