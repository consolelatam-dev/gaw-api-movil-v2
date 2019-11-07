<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cargos extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'cargos';

    protected $fillable = [
        'descripcion',
        'monto',
        'aplica_becados',
        'monto_becado',
        'mes_pago',
        'tipo_cargo',
        'activo',
        'es_promocion',
        'fecha_inicia_promo',
        'fecha_fin_promo',
        'id_cargo_sin_promo',
        'nivel_aplica',
        'es_cargo',
        'aplicar_moratoria',
        'dia_vencimiento_pago',
        'frecuencia_moratoria',
        'monto_frecuencia'
    ];

    protected $appends =[
        'short_description',
        'month_and_day_late_payment'
    ];

    public function getShortDescriptionAttribute(){
        if(strlen($this->descripcion) > 30){
            return str_limit($this->descripcion, 29);
        }
        return $this->descripcion;
    }

    public function setMontoBecadoAttribute($value)
    {
        if (empty($value)) {
            $this->attributes['monto_becado'] = $this->attributes['monto'];
        } else {
            $this->attributes['monto_becado'] = $value;
        }

    }

    public function setMontoFrecuenciaAttribute($value)
    {
        if (empty($value)) {
            $this->attributes['monto_frecuencia'] = $this->attributes['monto_frecuencia'];
        } else {
            $this->attributes['monto_frecuencia'] = $value;
        }

    }

    public function setDescripcionAttribute($value)
    {
        $this->attributes['descripcion'] = ucfirst(mb_strtolower($value));
    }

    public function getMonthAndDayLatePaymentAttribute(){
        return str_pad($this->attributes['mes_pago'], 2, "0", STR_PAD_LEFT) . "-" . str_pad($this->attributes['dia_vencimiento_pago'], 2, "0", STR_PAD_LEFT);
    }
}
