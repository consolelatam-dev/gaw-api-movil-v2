<?php

namespace App\Http\Controllers\Api\Service\Printer;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\PrintTransacciones;
use Carbon\Carbon;
use Hashids;

class PrintedReceiptController extends Controller
{
    private $result = false;
    private $message = '';
    private $records = array();
    private $statusCode = 200;

    public function __invoke($id)
    {
        try{
            \DB::beginTransaction();
            $id = Hashids::decode($id)[0];
            $transaction = PrintTransacciones::find($id);
            $transaction->fecha_ejecucion = Carbon::now();
            $transaction->estado = 3;
            $transaction->save();
            
            if(!$transaction){
                throw new \Exception("It was not possible to update the receipt status.");
            } else {
                \DB::commit();
                $this->result = true;
                $this->records = $transaction;
                $this->message = "The receipt status was updated correctly.";
                $this->statusCode = 200;
            }
        } catch (\Exception $e){
            \DB::rollback();
            $this->result = false;
            $this->message = env('APP_DEBUG') ? $e.getMessage()  : 'Ocurrio un error con el servidor.';
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }
}
