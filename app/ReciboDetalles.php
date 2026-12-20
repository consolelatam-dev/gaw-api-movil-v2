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

    protected $appends = [
        'description',
        'sub_total',
        'sub_total_sin_mora'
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

    //apends
    public function getDescriptionAttribute(){
        if( is_null( $this->ficha_cargo->cargo_grado ) ){
            return $this->ficha_cargo->cargo->short_description;
        }

        if( is_null( $this->ficha_cargo->cargo ) ){
            return $this->ficha_cargo->cargo_grado->cargo->short_description;
        }
        return '';
    }

    public function getFullDescriptionAttribute()
    {
        $origen = $this->ficha_cargo->cargo_grado ?: $this->ficha_cargo;
        $descripcion = $origen->cargo ? $origen->cargo->descripcion : '';

        return trim(preg_replace('/\s+/u', ' ', $descripcion));
    }

    public function getSubTotalAttribute(){
        return ( ($this->monto * $this->cantidad) + $this->monto_mora);
    }

    public function getSubTotalSinMoraAttribute(){
        return $this->monto * $this->cantidad;
    }

    //Mutators
    public function setMontoMoraAttribute($value)
    {
        if (empty($value) || $value === 0) {
            $this->attributes['monto_mora'] = 0;
        } else {
            $this->attributes['monto_mora'] = $value;
        }
    }

}
