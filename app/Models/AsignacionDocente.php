<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsignacionDocente extends Model
{
    protected $table = 'asignaciones_docentes';
    protected $primaryKey = 'id_asignacion';

    protected $fillable = [
        'id_docente', 'id_curso', 'id_grado', 'id_seccion', 'id_periodo', 'fecha_asignacion', 'estado'
    ];

    public function docente()
    {
        return $this->belongsTo(Docente::class, 'id_docente', 'id_docente');
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'id_curso', 'id_curso');
    }

    public function grado()
    {
        return $this->belongsTo(Grado::class, 'id_grado', 'id_grado');
    }

    public function seccion()
    {
        return $this->belongsTo(Seccion::class, 'id_seccion', 'id_seccion');
    }

    public function periodo()
    {
        return $this->belongsTo(PeriodoEscolar::class, 'id_periodo', 'id_periodo');
    }
}
