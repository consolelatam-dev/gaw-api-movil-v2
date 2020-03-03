<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CajaSesiones extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'caja_sesiones';

    protected $fillable = [
    	'caja_user_id',
    	'fecha_hora_abrio',
    	'fecha_hora_cerro',
    	'efectivo_abrio',
    	'efectivo_cerro',
    	'diferencia',
    	'no_transacciones',
    	'observaciones_abrio',
    	'observaciones_cerro',
    	'backup_abrio',
    	'backup_cerro',
    	'ip_abrio',
    	'latitud_abrio',
    	'longitud_abrio',
    	'ip_cerro',
    	'latitud_cerro',
    	'longitud_cerro',
    	'cantidad_accesos',
        'estado'
    ];


    public function caja()
    {
        return $this->hasOne('App\Cajas','user_id','caja_user_id')->with('cajero');
    }
    
    public function recibosreportes()
    {
        return $this->hasMany('App\Recibos','caja_sesion_id','id')->with('estudiante','detalle');
    }
    
    public function detalles()
    {
        return $this->hasMany('App\Recibos','caja_sesion_id','id')->with('detalle');
    }

    public static function incTransaction(){
        return ++$this->no_transacciones;
    }

}
