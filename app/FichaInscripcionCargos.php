<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Traits\MorosidadTrait as Morosidad;
//use Illuminate\Database\Eloquent\SoftDeletes;

class FichaInscripcionCargos extends Model
{
    //use SoftDeletes;
    use Morosidad;

    const ESTADO_CAMBIO_DE_GRADO = 3;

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
        'monto_mora_aplicada',
        'total_mora_atrasada'
    ];

    protected $appends = [
        'status',
        'pago_vencido',
        'cobrar_mora',
        'total_frecuencia_atrasada'
    ];

    //protected $primaryKey = ['ficha_inscripcion_id','ciclo_grado_cargo_id'];

    //public $incrementing = false;

    //Relationship
    public function cargo_grado()
    {
        return $this->hasOne('App\CicloGradoCargos', 'id', 'ciclo_grado_cargo_id')->with('cargo');
    }

    public function cargo()
    {
        return $this->hasOne('App\Cargos', 'id', 'cargo_id');
    }

    /**
     * Un recibo, aunque esté anulado, conserva su detalle apuntando al cargo:
     * ese cargo ya no se puede borrar sin perder el historial de caja.
     */
    public function tieneDetallesDeRecibo()
    {
        return ReciboDetalles::withTrashed()->where('ficha_inscripcion_cargo_id', $this->id)->exists();
    }

    //Mutators
    public function setMontoMoraAplicadaAttribute($value)
    {
        if (empty($value) || $value === 0) {
            $this->attributes['monto_mora_aplicada'] = 0;
        } else {
            $this->attributes['monto_mora_aplicada'] = $value;
        }
    }

    public function setTotalMoraAtrasadaAttribute($value)
    {
        if (empty($value) || $value === 0) {
            $this->attributes['total_mora_atrasada'] = 0;
        } else {
            $this->attributes['total_mora_atrasada'] = $value;
        }
    }

    //Accesors
    public function getFechaLimitePagoAttribute()
    {
        if (empty($this->attributes['fecha_limite_pago'])) {
            return '';
        }
        return Carbon::parse($this->attributes['fecha_limite_pago'])->format('d-m-Y');
    }


    public function getFrecuenciaAplicadaAttribute()
    {
        $this->aplicarMorosidad();
        return $this->frecuenciaDescripcion;
    }

    public function getStatusAttribute()
    {
        switch ($this->estado) {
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

    public function getPagoVencidoAttribute()
    {
        return $this->pagoVencido($this->attributes['fecha_limite_pago']);
    }

    public function getCobrarMoraAttribute()
    {
        if(is_null($this->attributes['cargo_id'])){
            if ($this->cargo_grado->cargo->aplicar_moratoria) {
                return true;
            }
        }

        if(is_null($this->attributes['ciclo_grado_cargo_id'])){
            if ($this->cargo->aplicar_moratoria) {
                return true;
            }
        }
        return false;
    }

    public function getTotalMoraAtrasadaAttribute()
    {
        if ($this->getCobrarMoraAttribute() && $this->getPagoVencidoAttribute()) {
            $this->aplicarMorosidad();
            return $this->totalMora;
        }
        return 0;
    }

    public function getTotalFrecuenciaAtrasadaAttribute()
    {
        $this->aplicarMorosidad();
        return $this->frecuenciaAtrasada;
    }

    private function aplicarMorosidad()
    {
        $this->getMorosidad($this->attributes['frecuencia_aplicada'], $this->attributes['fecha_limite_pago'], $this->attributes['monto_mora_aplicada']);
    }
}
