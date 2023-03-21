<?php


namespace App\Fel;
use Log;
class ServiceFel 
{
    public static function procesoUnificado($xml, $identificador){
        $mensaje = "";
		$resultado = false;
		$records = array();
        try {
            $url = "https://certificador.feel.com.gt/fel/procesounificado/transaccion/v2/xml";
            $headers = self::getHeaders($identificador);

            Log::info("HEADERS ". print_r($headers, true));
            Log::info("XML ". $xml);
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
            curl_setopt($ch,  CURLOPT_HTTPHEADER,$headers);
            curl_setopt($ch,  CURLOPT_POST,1);
            curl_setopt($ch,  CURLOPT_POSTFIELDS,$xml);
            //curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            //Execute the POST request and send our XML.
            $respuesta = json_decode(curl_exec($ch),true);
            Log::info("RESPUESTA PROCESO UNIFICADO ". print_r($respuesta, true));
            curl_close($ch);
            if($respuesta['resultado']){
                $resultado = true;
                $mensaje = $respuesta['descripcion'];
                $records   = array(
                    'uuid'  => $respuesta['uuid'],
                    'serie' => $respuesta['serie'],
                    'numero' => $respuesta['numero'],
                    'xml_certificado' => $respuesta['xml_certificado'],
                    'xml_enviado' => $xml
                );
            } else {
                $resultado = false;
                $mensaje = self::getErrors($respuesta);
                Log::error("Error en infile ".$mensaje);
            }
        } catch(\Exception $e){
            $resultado = false;
            $mensaje = "Ocurrio un error en solicitud remota , COMUNICARSE CON ADMINISTRACION DE SISTEMAS ".$e->getMessage();
            Log::error("Error en infile ".$mensaje);
        } finally {
            return array(
                'resultado' => $resultado,
                'mensaje'   => $mensaje,
                'records'   => $records 
            );
        }
    }

    private static function getHeaders($identificador){
        return array(
            'Content-Type:application/xml',
            'UsuarioAPI:'. session()->get('PARAMETROS')['CERTIFICADOR.INFILE.USUARIO_API'],
            'LlaveAPI:'. session()->get('PARAMETROS')['CERTIFICADOR.INFILE.LLAVE_WS'],
            'UsuarioFirma:'. session()->get('PARAMETROS')['CERTIFICADOR.INFILE.USUARIO_FIRMA'],
            'LlaveFirma:'. session()->get('PARAMETROS')['CERTIFICADOR.INFILE.TOKEN_SIGNER'],
            'Identificador:'. $identificador
        );
    }

    private static function getErrors($respuesta){
        $errores = "";
        if($respuesta['cantidad_errores'] > 0){
            foreach($respuesta['descripcion_errores'] as $err){
                $errores .= $err['mensaje_error']."\n";
            }
        }
        return $errores;
    }
}
