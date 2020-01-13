<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReciboDetalles extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'recibo_detalles';

    protected $fillable = [
    	'recibo_id',
    	'ficha_inscripcion_cargo_id',
    	'monto',
        'cantidad',
        'estado',
        'mora_aplicada',
        'monto_mora'
    ];

    /*protected $primaryKey = [
    	'recibo_id',
    	'ficha_inscripcion_cargo_id',
    ];

    public $incrementing = false;*/

    public function recibo(){
        return $this->hasOne('App\Recibos','id','recibo_id');
    }

    public function ficha_cargo()
    {
        return $this->hasOne('App\FichaInscripcionCargos','id','ficha_inscripcion_cargo_id')->with('cargo_grado','cargo');
    }

    //Mutators
    public function setMontoMoraAttribute($value)
    {
        if (empty($value)) {
            $this->attributes['monto_mora'] = $this->attributes['monto_mora'];
        } else {
            $this->attributes['monto_mora'] = $value;
        }
    }

}
