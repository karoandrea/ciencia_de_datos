<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EscalaCalificacion extends Model
{
    protected $table = 'escalas_calificacion';
    protected $primaryKey = 'id_escala';

    protected $fillable = [
        'codigo', 'descripcion', 'rango_minimo', 'rango_maximo', 'aprobado', 'orden', 'fecha_creacion'
    ];

    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class, 'id_escala', 'id_escala');
    }
}
