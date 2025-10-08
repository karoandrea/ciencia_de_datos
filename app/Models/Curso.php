<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $table = 'cursos';
    protected $primaryKey = 'id_curso';

    protected $fillable = [
        'nombre_curso', 'codigo_curso', 'descripcion', 'creditos', 'estado', 'fecha_creacion'
    ];

    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class, 'id_curso', 'id_curso');
    }
}
