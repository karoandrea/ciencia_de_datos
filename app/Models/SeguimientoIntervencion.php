<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeguimientoIntervencion extends Model
{
    protected $table = 'seguimiento_intervenciones';
    protected $primaryKey = 'id_seguimiento';

    protected $fillable = [
        'id_recomendacion', 'progreso_porcentaje', 'tiempo_dedicado_minutos',
        'calificacion_estudiante', 'comentarios_estudiante', 'fecha_actualizacion'
    ];

    public function recomendacion()
    {
        return $this->belongsTo(RecomendacionIa::class, 'id_recomendacion', 'id_recomendacion');
    }
}
