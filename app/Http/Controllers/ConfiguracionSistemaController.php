<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConfiguracionSistemaController extends Controller
{
    
    public function obtenerSesionDatosEstablecimiento(Request $request)
    {
        try 
        {
    		$datosestablecimiento = json_decode($request->datosestablecimiento, true);
            if($request->session()->has('datosestablecimiento'))
            {
                $request->session()->forget('datosestablecimiento');
            }

            $request->session()->put('datosestablecimiento',$datosestablecimiento);
            
            if($request->session()->has('datosestablecimiento'))
            {
                $this->message = "sesion iniciada correctamente";
                $this->records = $datosestablecimiento;
                $this->result = true;
                $this->statusCode = 200;
            }
            else
            {
                throw new \Exception("No se inicio la sesion");
            }
            
        } 
        catch (\Exception $e) 
        {
              $this->message = $e->getMessage(); 
              $this->result = false;
              $this->statusCode = 200; 
        }
        finally {
            $response = [
                'message' => $this->message,
                'records' => $this->records,
                'result'  => $this->result
            ];

            return response()->json($response,$this->statusCode);
        }
    }

    public function obtenerSesionUsarDecimales(Request $request){
        try{
            if($request->session()->has('usardecimalesenreportes'))
            {
                $request->session()->forget('usardecimalesenreportes');
            }
            $request->session()->put('usardecimalesenreportes',array('es_decimal' => $request->es_decimal));
            
            if($request->session()->has('usardecimalesenreportes'))
            {
                $this->result = true;
                $this->message = "Se cambio la configuración correctamente.";
                $this->statusCode = 200;
                $this->records = $request->session()->get('usardecimalesenreportes');
            }
            else
            {
                $this->message = "No fue posible cambiar la configuración.";
                $this->result = false;
                $this->statusCode = 200;
            }
            
        } 
        catch (\Exception $e) 
        {
              $this->message = $e->getMessage(); 
              $this->result = false;
              $this->statusCode = 200; 
        }
        finally {
            $response = [
                'message' => $this->message,
                'records' => $this->records,
                'result'  => $this->result
            ];

            return response()->json($response,$this->statusCode);
        }
    }

    public function obtenerSesionImpresionTickets(Request $request){
        try{
            if($request->session()->has('imprimirticket'))
            {
                $request->session()->forget('imprimirticket');
            }
            $request->session()->put('imprimirticket',array('imprimeticket' => $request->imprimeticket));
            
            if($request->session()->has('imprimirticket'))
            {
                $this->result = true;
                $this->message = "Se cambio la configuración correctamente.";
                $this->statusCode = 200;
                $this->records = $request->session()->get('imprimirticket');
            }
            else
            {
                $this->message = "No fue posible cambiar la configuración.";
                $this->result = false;
                $this->statusCode = 200;
            }
            
        } 
        catch (\Exception $e) 
        {
              $this->message = $e->getMessage(); 
              $this->result = false;
              $this->statusCode = 200; 
        }
        finally {
            $response = [
                'message' => $this->message,
                'records' => $this->records,
                'result'  => $this->result
            ];

            return response()->json($response,$this->statusCode);
        }
    }

    public function obtenerSesionImprimirEncabezadosRecibosPago(Request $request){
        try{
            if($request->session()->has('encabezadosenreportes'))
            {
                $request->session()->forget('encabezadosenreportes');
            }
            $request->session()->put('encabezadosenreportes',array('ver_encabezado' => $request->ver_encabezado));
            
            if($request->session()->has('encabezadosenreportes'))
            {
                $this->result = true;
                $this->message = "Se cambio la configuración correctamente.";
                $this->statusCode = 200;
                $this->records = $request->session()->get('encabezadosenreportes');
            }
            else
            {
                $this->message = "No fue posible cambiar la configuración.";
                $this->result = false;
                $this->statusCode = 200;
            }
            
        } 
        catch (\Exception $e) 
        {
              $this->message = $e->getMessage(); 
              $this->result = false;
              $this->statusCode = 200; 
        }
        finally {
            $response = [
                'message' => $this->message,
                'records' => $this->records,
                'result'  => $this->result
            ];

            return response()->json($response,$this->statusCode);
        }
        
    }
}
