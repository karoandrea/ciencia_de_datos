<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecomendacionIa extends Model
{
    protected $table = 'recomendaciones_ia';
    protected $primaryKey = 'id_recomendacion';

    protected $fillable = [
        'id_estudiante', 'id_prediccion', 'id_recurso', 'motivo_recomendacion',
        'prioridad', 'estado', 'fecha_recomendacion', 'fecha_completado'
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'id_estudiante', 'id_estudiante');
    }

    public function prediccion()
    {
        return $this->belongsTo(PrediccionRendimiento::class, 'id_prediccion', 'id_prediccion');
    }

    public function recurso()
    {
        return $this->belongsTo(RecursoEducativo::class, 'id_recurso', 'id_recurso');
    }
}
