<?php

namespace App\Http\Controllers;

use App\Impl\ReciboFelImpl;
use App\Recibos;
use App\Traits\ResponseStandardization;
use Illuminate\Http\Request;

class TestController extends Controller
{
    use ResponseStandardization;

    public function test(Request $request)
    {
        return $this->successResponse($request->input('caption'));
    }

    public function testFel()
    {
        $fel = new ReciboFelImpl();
        $recibo = Recibos::find(4);

        return response()->json($fel->toSign($recibo), 200);

    }

    public function testAnulacion(Request $request){
        $fel = new ReciboFelImpl();
        $recibo = Recibos::find(23938);
        return response()->json($fel->toCancelSign($recibo, $request->motivo_anulacion), 200);
    }
}
