<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\MorosidadTrait as Morosidad;
use Carbon\Carbon;

class Cargos extends Model
{
    use SoftDeletes;
    use Morosidad;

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

    protected $appends = [
        'short_description',
        'cobrar_mora'
    ];

    //Accesors
    public function setDescripcionAttribute($value)
    {
        $this->attributes['descripcion'] = ucfirst(mb_strtolower($value));
    }

    public function getShortDescriptionAttribute()
    {
        if (strlen($this->descripcion) > 30) {
            return str_limit($this->descripcion, 29);
        }
        return $this->descripcion;
    }

    public function getCobrarMoraAttribute()
    {
        if ($this->aplicar_moratoria) {
            return true;
        }
        return false;
    }

    //Mutators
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

    public function concatMonthAndDayLatePayment()
    {
        return str_pad($this->attributes['mes_pago'], 2, "0", STR_PAD_LEFT) . "-" . str_pad($this->attributes['dia_vencimiento_pago'], 2, "0", STR_PAD_LEFT);
    }

    public function totalMoraAtrasada($ciclo)
    {
        if (!$this->aplicar_moratoria || !($this->latePay($ciclo)) ) {
            return 0;
        }

        $this->aplicarMorosidad($ciclo);
        return $this->totalMora;
    }

    public function frecuenciaAplicada($ciclo)
    {
        if (!$this->aplicar_moratoria) {
            return '';
        }

        $this->aplicarMorosidad($ciclo);
        return $this->frecuenciaDescripcion;
    }



    public function totalFrecuenciaAtrasada($ciclo)
    {
        if (!$this->aplicar_moratoria || !($this->latePay($ciclo)) ) {
            return '';
        }

        $this->aplicarMorosidad($ciclo);
        return $this->frecuenciaAtrasada;
    }

    public function latePay($ciclo)
    {
        return $this->pagoVencido($ciclo . "-" . $this->concatMonthAndDayLatePayment());
    }

    public function dateLimitPay($ciclo)
    {
        if (!$this->aplicar_moratoria) {
            return '';
        }
        return Carbon::parse($ciclo . "-" . $this->concatMonthAndDayLatePayment())->format('d-m-Y');
    }

    private function aplicarMorosidad($ciclo)
    {
        $fecha_limite = $ciclo . "-" . $this->concatMonthAndDayLatePayment();
        $this->getMorosidad($this->attributes['frecuencia_moratoria'], $fecha_limite, $this->attributes['monto_frecuencia']);
    }
}
