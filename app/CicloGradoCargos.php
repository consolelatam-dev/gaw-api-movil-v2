<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CicloGradoCargos extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'ciclo_grado_cargos';

    protected $fillable = [
    	'ciclo_id',
    	'grado_id',
    	'cargo_id',
    	'monto',
        'estado'
    ];

    public function ciclo()
    {
    	return $this->belongsTo('App\Ciclos','ciclo_id');
    }

    public function grado()
    {
    	return $this->belongsTo('App\Grados','grado_id');
    }

    public function cargo()
    {
    	return $this->belongsTo('App\Cargos','cargo_id')->orderBy('mes_pago','asc');
    }

    /*public function cargos_reporte_consolidado(){
        return $this->hasOne('App\Cargos','id','cargo_id');
    }*/

    public function fichainscripcioncargos()
    {
        return $this->hasMany('App\FichaInscripcionCargos','ciclo_grado_cargo_id','id');
    }
}
