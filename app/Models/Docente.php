<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    protected $table = 'docentes';
    protected $primaryKey = 'id_docente';

    protected $fillable = [
        'id_usuario', 'codigo_docente', 'especialidad', 'titulo_profesional',
        'anios_experiencia', 'fecha_contratacion', 'tipo_contrato', 'estado_laboral'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function asignaciones()
    {
        return $this->hasMany(AsignacionDocente::class, 'id_docente', 'id_docente');
    }
}
