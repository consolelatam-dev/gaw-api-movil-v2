<?php

namespace App\Traits;
use Carbon\Carbon;


trait MorosidadTrait
{
	private $dateLimitPay;

	private $frecuenciaDescripcion = '';

    private $totalMora = 0;

	private $frecuenciaAtrasada = ''; 
	
	private function pagoVencido($fecha_limite_pago){
		return Carbon::today() > $fecha_limite_pago;
	}

	private function getMorosidad($frecuencia, $fecha_limite_pago, $monto_mora)
    {
		$this->dateLimitPay = $fecha_limite_pago;
        switch ($frecuencia) {
            case 1:
                $this->totalMora = $this->daysBetweenDayLimitPayAndToday() * $monto_mora;
                $this->frecuenciaAtrasada = $this->daysBetweenDayLimitPayAndToday()." dia(s).";
                $this->frecuenciaDescripcion = "Diaria";
                break;
            case 2:
                $this->totalMora = $this->weeksBetweenDayLimitPayAndToday() * $monto_mora;
                $this->frecuenciaAtrasada = $this->weeksBetweenDayLimitPayAndToday()." semana(s).";
                $this->frecuenciaDescripcion = "Semanal";
                break;
            case 3:
                $this->totalMora = $this->monthsBetweenDayLimitPayAndToday() * $monto_mora;
                $this->frecuenciaAtrasada = $this->monthsBetweenDayLimitPayAndToday()." mes(es).";
                $this->frecuenciaDescripcion = "Mensual";
                
                break;
            case 4:
                $this->totalMora = $this->yearsBetweenDayLimitPayAndToday() * $monto_mora;
                $this->frecuenciaAtrasada = $this->yearsBetweenDayLimitPayAndToday()." año(s).";
                $this->frecuenciaDescripcion = "Anual";
                break;
            default:
                return 0;
                break;
        }
    }

	
	private function daysBetweenDayLimitPayAndToday()
    {
        if($this->pagoVencido($this->dateLimitPay)){
            return Carbon::today()->diffInDays($this->dateLimitPay);
        }
        return 0;
    }

    private function weeksBetweenDayLimitPayAndToday()
    {
        if($this->pagoVencido($this->dateLimitPay)){
            return Carbon::today()->diffInWeeks($this->dateLimitPay);
        }
        return 0;
    }

    private function monthsBetweenDayLimitPayAndToday()
    {
        if($this->pagoVencido($this->dateLimitPay)){
            return Carbon::today()->diffInMonths($this->dateLimitPay);
        }
        return 0;
    }

    private function yearsBetweenDayLimitPayAndToday()
    {
        if($this->pagoVencido($this->dateLimitPay)){
            return Carbon::today()->diffInYears($this->dateLimitPay);
        }
        return 0;
	}
	
}

