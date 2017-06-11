<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
//use Illuminate\Database\Eloquent\SoftDeletes;

class FichaInscripcionCargos extends Model
{
    //use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'ficha_inscripcion_cargos';

    protected $fillable = [
    	'ficha_inscripcion_id',
    	'ciclo_grado_cargo_id',
        'cargo_id',
    	'monto',
    	'estado'
    ];

    //protected $primaryKey = ['ficha_inscripcion_id','ciclo_grado_cargo_id'];

    //public $incrementing = false;

    public function cargo_grado()
    {
    	return $this->hasOne('App\CicloGradoCargos','id','ciclo_grado_cargo_id')->with('cargo');
    }

    public function cargo()
    {
        return $this->hasOne('App\Cargos','id','cargo_id');
    }
}
