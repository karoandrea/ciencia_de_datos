<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrediccionRendimiento extends Model
{
    protected $table = 'predicciones_rendimiento';
    protected $primaryKey = 'id_prediccion';

    protected $fillable = [
        'id_estudiante', 'id_periodo', 'probabilidad_aprobacion', 'nivel_riesgo',
        'cursos_en_riesgo', 'factores_riesgo', 'fecha_prediccion', 'modelo_ia_version'
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'id_estudiante', 'id_estudiante');
    }

    public function periodo()
    {
        return $this->belongsTo(PeriodoEscolar::class, 'id_periodo', 'id_periodo');
    }
}
