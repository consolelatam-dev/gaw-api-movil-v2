<?php

namespace App\Http\Controllers;

use App\Traits\ResponseStandardization;
use Illuminate\Http\Request;

class TestController extends Controller
{
    use ResponseStandardization;

    public function test(Request $request)
    {
        return $this->successResponse($request->input('caption'));
    }
}
