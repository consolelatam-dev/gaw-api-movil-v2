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
        //'ciclo_aplica_promocion',
        'es_cargo',
    ];

    protected $appends =[
        'short_description'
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

    public function setDescripcionAttribute($value)
    {
        $this->attributes['descripcion'] = ucfirst(mb_strtolower($value));
    }
}
