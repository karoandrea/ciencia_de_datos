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
        Schema::create('periodos_escolares', function (Blueprint $table) {
            $table->id('id_periodo');
            $table->string('nombre_periodo', 50);
            $table->integer('anio_escolar');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->boolean('estado')->default(true);
            $table->timestamp('fecha_creacion')->useCurrent();
            
            $table->unique(['nombre_periodo', 'anio_escolar'], 'unique_periodo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periodos_escolares');
    }
};
