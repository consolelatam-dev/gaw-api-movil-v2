<?php

namespace App\Estrategias\Printable;

use App\PrintTransacciones;

class SolvenciesEstrategia implements Estrategia
{
    public function run(PrintTransacciones $transaction)
    {
        $response = [
            "result" => false,
            "records" => array(),
            "message" => 'Documento de solvencias en desarrollo.'
        ];
        return response()->json($response, 200);
    }
}