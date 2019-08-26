<?php

namespace App\Estrategias\Printable;

use App\PrintTransacciones;

class MiscellaneousEstrategia implements Estrategia
{
    public function run(PrintTransacciones $transaction)
    {
        $response = [
            "result" => false,
            "records" => array(),
            "message" => 'Documento de pagos varios en desarrollo.'
        ];
        return response()->json($response, 200);
    }
}