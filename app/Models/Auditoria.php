<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auditoria extends Model
{
    protected $table = 'auditoria';
    protected $primaryKey = 'id_auditoria';

    protected $fillable = [
        'id_usuario', 'accion', 'tabla_afectada', 'id_registro_afectado',
        'datos_anteriores', 'datos_nuevos', 'ip_address', 'user_agent', 'fecha_accion'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}
