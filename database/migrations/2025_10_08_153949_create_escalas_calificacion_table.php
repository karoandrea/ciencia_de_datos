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
        Schema::create('escalas_calificacion', function (Blueprint $table) {
            $table->id('id_escala');
            $table->string('codigo', 5)->unique(); // AD, A, B, C
            $table->string('descripcion', 100);
            $table->decimal('rango_minimo', 5, 2);
            $table->decimal('rango_maximo', 5, 2);
            $table->boolean('aprobado');
            $table->integer('orden');
            $table->timestamp('fecha_creacion')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('escalas_calificacion');
    }
};
