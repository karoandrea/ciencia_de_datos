<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('estudiantes', function (Blueprint $table) {
            $table->index(['id_grado', 'id_seccion'], 'idx_estudiante_grado');
        });
        
        Schema::table('calificaciones', function (Blueprint $table) {
            $table->index(['id_estudiante', 'id_periodo'], 'idx_calificaciones_estudiante');
        });
        
        Schema::table('predicciones_rendimiento', function (Blueprint $table) {
            $table->index(['id_estudiante', 'id_periodo'], 'idx_predicciones_estudiante');
        });
        
        Schema::table('asistencia', function (Blueprint $table) {
            $table->index(['id_estudiante', 'fecha'], 'idx_asistencia_estudiante');
        });
        
        Schema::table('usuarios', function (Blueprint $table) {
            $table->index(['id_rol', 'estado'], 'idx_usuarios_rol');
        });
        
        Schema::table('auditoria', function (Blueprint $table) {
            $table->index(['id_usuario', 'fecha_accion'], 'idx_auditoria_usuario');
        });
    }

    public function down()
    {
        Schema::table('estudiantes', function (Blueprint $table) {
            $table->dropIndex('idx_estudiante_grado');
        });
        
        Schema::table('calificaciones', function (Blueprint $table) {
            $table->dropIndex('idx_calificaciones_estudiante');
        });
        
        Schema::table('predicciones_rendimiento', function (Blueprint $table) {
            $table->dropIndex('idx_predicciones_estudiante');
        });
        
        Schema::table('asistencia', function (Blueprint $table) {
            $table->dropIndex('idx_asistencia_estudiante');
        });
        
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropIndex('idx_usuarios_rol');
        });
        
        Schema::table('auditoria', function (Blueprint $table) {
            $table->dropIndex('idx_auditoria_usuario');
        });
    }
};