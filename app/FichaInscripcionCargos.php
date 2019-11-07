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
        'estado',
        'fecha_limite_pago',
        'fecha_efectuo_pago',
        'frecuencia_aplicada',
        'monto_mora_aplicada'
    ];

    protected $appends = [
        'status'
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

    public function getStatusAttribute(){
        switch($this->estado){
            case 0:
                return 'Pendiente';
            break;
            case 1:
                return 'Pagado';
            break;
            case 2:
                return 'Expulsado';
            break;
            case 3:
                return 'Cambio de grado';
            break;
            case 4:
                return 'Abono';
            break;
            case 5:
                return 'Abono completo';
            break;
            default:
                return 'N/D';
        }
    }

    //Mutators
    public function setMontoMoraAplicadaAttribute($value)
    {
        if (empty($value)) {
            $this->attributes['monto_mora_aplicada'] = $this->attributes['monto_mora_aplicada'];
        } else {
            $this->attributes['monto_mora_aplicada'] = $value;
        }

    }
}
