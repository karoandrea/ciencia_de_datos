<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seccion extends Model
{
    protected $table = 'secciones';
    protected $primaryKey = 'id_seccion';

    protected $fillable = [
        'nombre_seccion', 'descripcion', 'estado', 'fecha_creacion'
    ];

    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class, 'id_seccion', 'id_seccion');
    }
}
