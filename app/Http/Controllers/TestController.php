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
}
