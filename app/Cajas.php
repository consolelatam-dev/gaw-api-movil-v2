<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cajas extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'cajas';

    protected $fillable = [
        'user_id',
        'sesion_activa',
        'autorizado_por',
        'codigo',
    	'clave',
        'estado',
        'id_cod_equipo'
    ];

    protected $primaryKey = 'user_id';

    public $incrementing = false;

    protected $hidden = [
    	'clave'
    ];

    public function sesion()
    {
        return $this->hasOne('App\CajaSesiones','id','sesion_activa');
    }

    public function cajero()
    {
        return $this->hasOne('App\User','id','user_id');
    }

    public function asigno()
    {
        return $this->hasOne('App\User','id','autorizado_por');
    }

    

    /*public function setClaveAttribute($value)
    {
    	$this->attributes['clave'] = $value;// bcrypt($value);
    }*/

    /*public function getEstadoAttribute()
    {
        if($this->attributes['estado'] == 0)
            return strtoupper("abierta");
        else
            return strtoupper("cerrada");
    }*/
}
