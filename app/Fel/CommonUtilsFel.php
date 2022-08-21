<?php

namespace App\Fel;

use App\FelFrases;
use App\Recibos;

class CommonUtilsFel
{
    public static function dteFrases()
    {
        $frases = "";

        $felFrases = FelFrases::all();

        if (count($felFrases) <= 0) {
            throw new \Exception("No hay frases configuradas");
        }

        foreach ($felFrases as $frase) {
            $frases .= '<dte:Frase CodigoEscenario="' . $frase->codigo_escenario . '" TipoFrase="' . $frase->tipo_frase . '"></dte:Frase>';
        }
        return $frases;
    }

    public static function dteItems(Recibos $recibo)
    {
        $dteItem = "";
        if (count($recibo->detalle) <= 0) {
            throw new \Exception("No existen items del recibo");
        }

        foreach ($recibo->detalle as $key => $item) {
            $description = $item->ficha_cargo->cargo ? $item->ficha_cargo->cargo->short_description : ($item->ficha_cargo->cargo_grado ? $item->ficha_cargo->cargo_grado->cargo->short_description : 'N/D');

            $dteItem .= '<dte:Item BienOServicio="S" NumeroLinea="' . (++$key) . '">
            <dte:Cantidad>' . $item['cantidad'] . '</dte:Cantidad>
            <dte:UnidadMedida>UND</dte:UnidadMedida>
            <dte:Descripcion>' . $description . '</dte:Descripcion>
            <dte:PrecioUnitario>' . round($item['monto'], 5) . '</dte:PrecioUnitario>
            <dte:Precio>' . round($item['monto'], 5) . '</dte:Precio>
            <dte:Descuento>0.00</dte:Descuento>
            <dte:Total>' . round($item['sub_total_sin_mora'], 5) . '</dte:Total>
          </dte:Item>';
        }

        return $dteItem;
    }
}
