<?php

namespace App\Movil\Http;

use App\Http\Controllers\Controller;
use App\Movil\Nucleo\Avisos\AvisarPagos;
use App\Movil\Nucleo\Avisos\Aviso;
use App\Movil\Nucleo\Avisos\Encargado;
use App\Movil\Nucleo\Avisos\FamiliaQueDebe;
use App\Movil\Nucleo\Avisos\VerQuienDebe;
use App\Movil\Nucleo\Inicio\ResumenDeHijo;
use DateTimeImmutable;
use Illuminate\Http\Request;

/** La pantalla Gestión > Avisos de pago. Es parte de la web de gaw, no de la API. */
class AvisosDePagoController extends Controller
{
    public function pantalla()
    {
        return view('layouts.gestion.avisospago.index');
    }

    public function familias(VerQuienDebe $verQuienDebe)
    {
        $ahora = new DateTimeImmutable();

        return response()->json(array_map(function (FamiliaQueDebe $familia) use ($ahora) {
            return [
                'encargado' => $familia->encargado ? $this->encargado($familia->encargado) : null,
                'hijos' => array_map([$this, 'hijo'], $familia->hijos),
                'cobros_vencidos' => $familia->cobrosVencidos(),
                'centavos_vencidos' => $familia->centavosVencidos(),
                'de_este_anio' => $familia->deEsteAnio,
                'se_puede_avisar' => config('movil.avisos_de_pago') && $familia->sePuedeAvisar($ahora),
                'ultimo_aviso' => $familia->encargado && $familia->encargado->ultimoAviso
                    ? $this->aviso($familia->encargado->ultimoAviso)
                    : null,
            ];
        }, $verQuienDebe->ejecutar($ahora)));
    }

    public function avisar(Request $request, AvisarPagos $avisarPagos)
    {
        return response()->json(
            $avisarPagos->ejecutar($request->input('encargados'), $request->user()->id, new DateTimeImmutable())
        );
    }

    private function encargado(Encargado $encargado)
    {
        return [
            'id' => $encargado->id,
            'nombre' => $this->nombreDeLista($encargado),
            'telefonos' => $encargado->telefonos,
            'le_llega' => $encargado->leLlega,
        ];
    }

    private function hijo(ResumenDeHijo $hijo)
    {
        return [
            'id' => $hijo->alumno->id,
            'nombre' => $this->nombreDeLista($hijo->alumno),
            'cobros_vencidos' => $hijo->cobrosVencidos,
            'centavos_vencidos' => $hijo->centavosVencidos,
            'vencido_desde' => $hijo->vencidoDesde,
        ];
    }

    private function aviso(Aviso $aviso)
    {
        $desde = $aviso->seRepiteDesde();

        return [
            'estado' => $aviso->estado,
            'fecha' => $aviso->pedidoEn->format('d/m/Y'),
            'pedido_por' => $aviso->pedidoPor,
            'enviado_en' => $aviso->enviadoEn ? $aviso->enviadoEn->format('d/m/Y H:i') : null,
            'se_repite_desde' => $desde ? $desde->format('d/m/Y') : null,
        ];
    }

    private function nombreDeLista($persona)
    {
        return trim("$persona->apellidos, $persona->nombres", ', ');
    }
}
