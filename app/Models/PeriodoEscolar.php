<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodoEscolar extends Model
{
    protected $table = 'periodos_escolares';
    protected $primaryKey = 'id_periodo';

    protected $fillable = [
        'nombre_periodo', 'anio_escolar', 'fecha_inicio', 'fecha_fin', 'estado', 'fecha_creacion'
    ];

    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class, 'id_periodo', 'id_periodo');
    }
}
