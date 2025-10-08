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
        Schema::create('administradores', function (Blueprint $table) {
            $table->id('id_administrador');
            $table->unsignedBigInteger('id_usuario')->unique();
            $table->string('codigo_admin', 20)->unique();
            $table->string('cargo', 100);
            $table->enum('nivel_acceso', ['Super', 'Alto', 'Medio'])->default('Medio');
            $table->string('departamento', 100)->nullable();
            $table->date('fecha_nombramiento');
            
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('administradores');
    }
};
