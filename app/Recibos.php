<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Recibos extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'recibos';

    protected $fillable = [
    	'ficha_inscripcion_id',
    	'caja_sesion_id',
    	'no_recibo',
        'vuelto',
        'estado'
    ];

    public function detalle()
    {
    	return $this->hasMany('App\ReciboDetalles','recibo_id','id')->with('ficha_cargo');
    }

    public function detallerecibo()
    {
        return $this->hasMany('App\ReciboDetalles','recibo_id','id');
    }



    public function estudiante()
    {
        return $this->hasOne('App\FichaInscripciones','id','ficha_inscripcion_id')->with('solo_estudiante','ciclogrado_reporte');
    }
    public function cajasesion()
    {
        return $this->hasOne('App\CajaSesiones','id','caja_sesion_id')->with('caja');
    }


}
