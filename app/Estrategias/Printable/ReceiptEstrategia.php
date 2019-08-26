<?php

namespace App\Estrategias\Printable;

use App\PrintTransacciones;

class ReceiptEstrategia implements Estrategia
{
    private $result = false;
    private $message = 'Message';
    private $records = array();
    private $statusCode = 200;

    public function run(PrintTransacciones $transaction)
    {
       try
       {    
            $document = $transaction->document;
            $printer = $transaction->code;
            //$receipt = PrintTransacciones::with(['recibo' => function($query) use ($printer){
                
            //}])


            $company = [
                "name" => "Liceo de Computación Siglo 21",
                "address" => "1ra Avenida 0-20 zona 1",
                "url" => "http://www.liceosiglo21.com",
                "mail" => "info.liceosiglo21.com",
                "phone" => "7870-3456",
                "tax_description" => "Excento del iva del 5%."
            ];

            $student = [
                "license" => "2019081302184",
                "name" => "MARIA NATALIA POZ CHAN",
                "carer" => "Primero Básico A Basico Matutino",
            ];

            $items = [ array(
                "description" => 'Inscripción',
                "quantity" => "1",
                "value" => "Q295.00",
                "subtotal" => "Q295.00",
            )];

            $receipt = [
                "uuid" => 'owurwrouw9r0820840804uwrwuorw',
                "number" => "1234567",
                "total" => "Q295.00",
                "student" => $student,
                "created_by" => 'SAdmin',
                "created_at" => '26/08/2019 12:18:32',
                "items" => $items
            ];

            $data = [
                "type" => (int) $transaction->document,
                "printable" => true,
                "company" => $company,
                "receipt" => $receipt,
            ];

            $this->result = true;
            $this->records = $data;
            $this->message = "Send receipt...";
            $this->statusCode = 200;
       } 
       catch(\Exception $e)
       {
           $this->result = false;
           $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
           $this->statusCode = 200;
       }
       finally
       {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
       }
    }
}
