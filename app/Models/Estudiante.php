<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'estudiantes';
    protected $primaryKey = 'id_estudiante';

    protected $fillable = [
        'id_usuario', 'codigo_estudiante', 'id_grado', 'id_seccion', 'anio_ingreso',
        'nombre_padre_tutor', 'telefono_emergencia', 'email_padre', 'estado_matricula', 'fecha_matricula'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function grado()
    {
        return $this->belongsTo(Grado::class, 'id_grado', 'id_grado');
    }

    public function seccion()
    {
        return $this->belongsTo(Seccion::class, 'id_seccion', 'id_seccion');
    }

    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class, 'id_estudiante', 'id_estudiante');
    }
}
