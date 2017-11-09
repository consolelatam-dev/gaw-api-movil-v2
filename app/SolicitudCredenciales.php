<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SolicitudCredenciales extends Model
{
    protected $table = 'solicitud_credenciales';


    protected $fillable = [
    	'codigo_solicitud',
    	'tipousuario',
    	'first_name',
    	'last_name',
    	'email',
    	'fecha_nacimiento',
    	'telefonos',
    	'identificacion',
    	'estado',
    	'comentario_usuario',
    	'comentario_admin'
    ];
}
