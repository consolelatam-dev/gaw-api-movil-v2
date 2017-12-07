<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Hashids;
class SolicitudCredenciales extends Model
{
    protected $table = 'solicitud_credenciales';

    //campo usuario resolvio y usuario al que se le asigno.
    protected $fillable = [
        'usuario_asignado',
    	'usuario_resolvio',    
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
    
    protected $appends = [
        'idhash'
    ];

    public function getIdHashAttribute(){
        return Hashids::encode($this->attributes['id']);
    }

    public function usuarioasignado(){
        return $this->hasOne('App\User','id','usuario_asignado');
    }

    public function usuarioresolvio(){
        return $this->hasOne('App\user','id','usuario_resolvio');
    }


}
