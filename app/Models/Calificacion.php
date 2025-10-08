<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calificacion extends Model
{
    protected $table = 'calificaciones';
    protected $primaryKey = 'id_calificacion';

    protected $fillable = [
        'id_estudiante', 'id_curso', 'id_periodo', 'nota_numerica', 'id_escala',
        'observaciones', 'fecha_registro', 'id_docente_registro', 'fecha_modificacion'
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'id_estudiante', 'id_estudiante');
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'id_curso', 'id_curso');
    }

    public function periodo()
    {
        return $this->belongsTo(PeriodoEscolar::class, 'id_periodo', 'id_periodo');
    }

    public function escala()
    {
        return $this->belongsTo(EscalaCalificacion::class, 'id_escala', 'id_escala');
    }

    public function docente()
    {
        return $this->belongsTo(Docente::class, 'id_docente_registro', 'id_docente');
    }
}
