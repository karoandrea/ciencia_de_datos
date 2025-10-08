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
        Schema::create('asistencia', function (Blueprint $table) {
            $table->id('id_asistencia');
            $table->unsignedBigInteger('id_estudiante');
            $table->unsignedBigInteger('id_curso');
            $table->date('fecha');
            $table->enum('estado_asistencia', ['Presente', 'Ausente', 'Tardanza', 'Justificado']);
            $table->text('observaciones')->nullable();
            $table->unsignedBigInteger('id_docente_registro');
            $table->timestamp('fecha_registro')->useCurrent();
            
            $table->foreign('id_estudiante')->references('id_estudiante')->on('estudiantes');
            $table->foreign('id_curso')->references('id_curso')->on('cursos');
            $table->foreign('id_docente_registro')->references('id_docente')->on('docentes');
            
            $table->unique(['id_estudiante', 'id_curso', 'fecha'], 'unique_asistencia');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencia');
    }
};
