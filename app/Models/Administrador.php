<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrador extends Model
{
    protected $table = 'administradores';
    protected $primaryKey = 'id_administrador';

    protected $fillable = [
        'id_usuario', 'codigo_admin', 'cargo', 'nivel_acceso', 'departamento', 'fecha_nombramiento'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}
