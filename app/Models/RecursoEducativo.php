<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecursoEducativo extends Model
{
    protected $table = 'recursos_educativos';
    protected $primaryKey = 'id_recurso';

    protected $fillable = [
        'titulo', 'descripcion', 'tipo_recurso', 'url', 'id_curso', 'nivel_dificultad',
        'duracion_minutos', 'fecha_creacion', 'estado'
    ];

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'id_curso', 'id_curso');
    }
}
