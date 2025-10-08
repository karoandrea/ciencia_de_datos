<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grado extends Model
{
    protected $table = 'grados';
    protected $primaryKey = 'id_grado';

    protected $fillable = [
        'nombre_grado', 'nivel', 'orden', 'estado', 'fecha_creacion'
    ];

    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class, 'id_grado', 'id_grado');
    }
}
