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
        Schema::create('docentes', function (Blueprint $table) {
            $table->id('id_docente');
            $table->unsignedBigInteger('id_usuario')->unique();
            $table->string('codigo_docente', 20)->unique();
            $table->string('especialidad', 100)->nullable();
            $table->string('titulo_profesional', 150)->nullable();
            $table->integer('anios_experiencia')->default(0);
            $table->date('fecha_contratacion');
            $table->enum('tipo_contrato', ['Permanente', 'Temporal', 'Contratado'])->default('Contratado');
            $table->enum('estado_laboral', ['Activo', 'Licencia', 'Suspendido', 'Retirado'])->default('Activo');
            
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('docentes');
    }
};
