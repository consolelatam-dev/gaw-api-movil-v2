<?php

namespace App\Estrategias\Printable;

use App\PrintTransacciones;
use Hashids;
use App\Parametros;
use App\Establecimiento\ParametrosPorNivel;
use App\FelFrases;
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
           $currency = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);
            $query = PrintTransacciones::with(['recibo' => function($recibo) use ($transaction){
                $recibo->with(['cajasesion' => function($sesion) use ($transaction){
                    $sesion->whereHas('caja', function($caja) use ($transaction){
                        $caja->where('id_cod_equipo', $transaction->code);
                    });
                }]);
            }])->where('estado','<',3)->where('cod_documento', $transaction->document)->first();
            
            if(!$this->isValidQuery($query)){
                return $this->message;
            }

            /* $company = [
                "name" => "Instituto Privado Mixto Jose Ernesto Monzon",
                "address" => "2da. Av. final Norte 1-27 zona 1 Mazatenango, Suchitepequez.",
                "url" => "http://institutojem.edu.gt",
                "mail" => "",
                "phone" => "7871-8805",
                "legal_name" => "",
                "vat" => "NIT 106082655 EXENTO DE IVA",
                "tax_description" => "Presentar este recibo cuando la direccion lo solicite (exigir que sellen su tarjeta de pago)"
            ]; */

            /* $company = [
                "name" => "LICEO DE COMPUTACION SIGLO 21 No. 1",
                "address" => "12 avenida 13-67 zona 1 Guatemala",
                "url" => "http://www.liceosiglo21guate.com",
                "mail" => "info@liceosiglo21guate.com",
                "phone" => "2508-7494",
                "legal_name" => "ARESE S.A.",
                "vat" => "Nit. 1188443-6",
                "tax_description" => "NOTA: Después de extenderse este recibo no se acepta ninguna devolución.Entidad excenta del IVA según Res. AD 99-024068 del 26-04-99"
            ]; */

            $nivel = $query->recibo->ficha->gradoa->grado->nivel;
            $parametros = ParametrosPorNivel::aplicar(Parametros::getAll(), $nivel);

            $company = [
                "name" => $parametros['ESTABLECIMIENTO'],
                "address" => $parametros['DIRECCION'],
                "url" => $parametros['PAGINA'],
                "mail" => $parametros['CORREO'],
                "phone" => $parametros['TELEFONO'],
                "legal_name" => $parametros['NOMBRE_COMERCIAL'],
                "vat" => $parametros['NIT_EMISOR'],
                "tax_description" => $parametros['PIE']
            ];

            
            $student = [
                "license" => $query->recibo->ficha->estudiante->carnet ?: '',
                "name" => $query->recibo->ficha->estudiante->nombre_completo ?: '',
                "carer" => $query->recibo->ficha->gradoa->grado->nombre ." ".$query->recibo->ficha->gradoa->seccion->letra,
            ];

            $items = array();
            
            $total = 0;
            foreach($query->recibo->detalle as $item){
                if(!$this->isValidItemReceipt($item)){
                    return $this->message;
                }

                $description = $item->ficha_cargo->cargo ? $item->ficha_cargo->cargo->short_description : ( $item->ficha_cargo->cargo_grado ? $item->ficha_cargo->cargo_grado->cargo->short_description : 'N/D' ) ;
                $subtotal = ($item->monto * $item->cantidad) + $item->monto_mora;
                $total += $subtotal;
                $line = [
                    "description" => $description,
                    "quantity" => (String) $item->cantidad,
                    "value" => $currency->formatCurrency($item->monto, 'GTQ'),
                    "late_payment" => $currency->formatCurrency($item->monto_mora, 'GTQ'),
                    "subtotal" => $currency->formatCurrency($subtotal, 'GTQ')
                ];
                array_push($items, $line);
            }

            $emisorFel = $parametros['EMISOR_FEL'] === "TRUE" ? true : false;
            
            $felFrases = FelFrases::all();
            $frases = array();
            foreach ($felFrases as $key => $value) {                
                $frase = [
                    "frase" => $value->detalle()->descripcion
                ];
                array_push($frases, $frase);
            }
            $fel = [
                "emisor_fel" => $emisorFel,
                "certificate" => $query->recibo->certificate,
                "uuid" => $query->recibo->uuid,
                "serie" => $query->recibo->serie,
                "numero" => $query->recibo->numero,
                "url_document" => $parametros['CERTIFICADOR.INFILE.URL.DOCUMENTO'].$query->recibo->uuid,
                "nombre_comercial" => $parametros['NOMBRE_COMERCIAL'],
                "nombre_emisor" => $parametros['NOMBRE_EMISOR'],
                "direccion_comercial" => $parametros['DIRECCION'].', '.$parametros['MUNICIPIO'].', '.$parametros['DEPARTAMENTO'],
                "certificador" => $parametros['CERTIFICADOR.INFILE.NOMBRE'],
                "nit_certificador" => $parametros['CERTIFICADOR.INFILE.NIT'],
                "frases" => $frases
            ];

            $receipt = [
                "uuid" => Hashids::encode($query->recibo->id),
                "description" => $query->recibo->document->descripcion,
                "number" => $query->recibo->no_recibo,
                "total" => $currency->formatCurrency($total, 'GTQ'),
                "student" => $student,
                "created_by" => $query->recibo->cajasesion->caja->cajero->short_name ?: '',
                "created_at" =>  $query->recibo->created_format,
                "items" => $items,
                "fel" => $fel
            ];

            $data = [
                "type" => (int) $transaction->document,
                "printable" => true,
                "company" => $company,
                "receipt" => $receipt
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

    private function isValidQuery($query)
    {
        if(!$query){
            $this->message = 'No hay recibos para imprimir en la cola ;)';
            return false;
        }

        if(!$query->recibo){
            $this->message = 'This receipt is null :(';
            return false;
        }

        if(!$query->recibo->cajasesion){
            $this->message = 'Not having box session or null :( '.$query->recibo->id;
            return false;
        }

        if(!$query->recibo->cajasesion->caja){
            $this->message = 'The box register is null :( '.$query->recibo->cajasesion->id;
            return false;
        }

        if(!$query->recibo->cajasesion->caja->cajero){
            $this->message = 'User the box is null :( '.$query->recibo->cajasesion->caja->user_id;
            return false;
        }

        if(!$query->recibo->detalle){
            $this->message = 'Receipt not having items :( '.$query->recibo->id;
            return false;
        }

        if(!$query->recibo->ficha){
            $this->message = 'Inscription is null :( '.$query->recibo->id;
            return false;
        }

        if(!$query->recibo->ficha->estudiante){
            $this->message = 'Student from inscription is null :( '.$query->recibo->ficha->id;
            return false;
        }

        if(!$query->recibo->ficha->gradoa){
            $this->message = 'Student from inscription and grade is null :( '.$query->recibo->ficha->id;
            return false;
        }

        if(!$query->recibo->ficha->gradoa->grado){
            $this->message = 'The grade is null :( '.$query->recibo->ficha->gradoa->id;
            return false;
        }

        if(!$query->recibo->ficha->gradoa->seccion){
            $this->message = 'The section is null :( '.$query->recibo->ficha->gradoa->id;
            return false;
        }

        if(!$query->recibo->ficha->gradoa->ciclo){
            $this->message = 'The period of class is null :( '.$query->recibo->ficha->gradoa->id;
            return false;
        }

        return true;
    }

    private function isValidItemReceipt($item)
    {
        if(!$item->ficha_cargo){
            $this->message = 'Charge from inscription is null :( '.$item->id;
            return false;
        }

        if(!($item->ficha_cargo->cargo_grado || $item->ficha_cargo->cargo)){
            $this->message = 'Charge and charge grade is null :( '.$item->ficha_cargo->id;
            return false;
        }

        if($item->ficha_cargo->cargo_grado && !$item->ficha_cargo->cargo_grado->cargo){
            $this->message = 'Charge grade is null and inside charge from grade is null :( '.$item->ficha_cargo->id;
            return false;
        }

        return true;
    }
}
