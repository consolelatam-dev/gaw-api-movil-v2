<?php

namespace App\Http\Controllers\Api\Service\Printer;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\PrintDocumentRequest;

use App\PrintTransacciones;
use DocumentTypes;

class PrintController extends Controller
{
    public function __invoke(PrintDocumentRequest $request)
    {
        $transaction = new PrintTransacciones();
        $transaction->document = $request->document;
        $transaction->code = $request->code;
        return DocumentTypes::toPrint($request->document, $transaction);
    }
}
