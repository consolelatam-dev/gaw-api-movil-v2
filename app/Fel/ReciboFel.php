<?php

namespace App\Fel;

use App\Fel\CommonUtilsFel;
use App\Fel\ReceptorFel;
use App\Recibos;
use Carbon\Carbon;

class ReciboFel
{
    public static function xml(Recibos $recibos)
    {

        // TEST $created_at = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now());
        $created_at = Carbon::createFromFormat('Y-m-d H:i:s', $recibos->created_at);
        $fechaEmison = $created_at->format('Y-m-d');
        $horaEmision = $created_at->format('H:i:s');

        $estudiante = $recibos->ficha->estudiante;
        $correoReceptor = ReceptorFel::correoReceptor($estudiante->email);
        $nitReceptor = ReceptorFel::nitReceptor($estudiante->nit);
        $nombreReceptor = ReceptorFel::nombreReceptor($estudiante->nombre_completo);
        $direccionReceptor = ReceptorFel::direccionReceptor($estudiante->direccion);
        $codigoPostalReceptor = ReceptorFel::codigoPostalReceptor($estudiante->codigo_postal);
        $municipioReceptor = ReceptorFel::municipioReceptor($estudiante->municipio->descripcion);
        $departamentoReceptor = ReceptorFel::departamentoReceptor($estudiante->municipio->departamento->nombre);
        $paisReceptor = ReceptorFel::paisReceptor($estudiante->municipio->departamento->pais->descripcion);

        $grado = $recibos->ficha->gradoa->grado->nombre . " " . $recibos->ficha->gradoa->seccion->letra;
        $ciclo = $recibos->ficha->gradoa->ciclo->ciclo;

        $xml = '<?xml version="1.0" encoding="UTF-8"?>
        <dte:GTDocumento xmlns:ds="http://www.w3.org/2000/09/xmldsig#" xmlns:dte="http://www.sat.gob.gt/dte/fel/0.2.0" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" Version="0.1" xsi:schemaLocation="http://www.sat.gob.gt/dte/fel/0.2.0">
        <dte:SAT ClaseDocumento="dte">
          <dte:DTE ID="DatosCertificados">
            <dte:DatosEmision ID="DatosEmision">
              <dte:DatosGenerales CodigoMoneda="GTQ" FechaHoraEmision="' . $fechaEmison . 'T' . $horaEmision . '-06:00" Tipo="RECI"></dte:DatosGenerales>
              <dte:Emisor AfiliacionIVA="' . session()->get('PARAMETROS')['CERTIFICADOR.INFILE.AFILIACION_IVA'] . '" CodigoEstablecimiento="' . session()->get('PARAMETROS')['CERTIFICADOR.INFILE.CODIGO_ESTABLECIMIENTO'] . '" CorreoEmisor="' . session()->get('PARAMETROS')['CORREO'] . '" NITEmisor="' . session()->get('PARAMETROS')['NIT_EMISOR'] . '" NombreComercial="' . session()->get('PARAMETROS')['NOMBRE_COMERCIAL'] . '" NombreEmisor="' . session()->get('PARAMETROS')['NOMBRE_EMISOR'] . '">
                <dte:DireccionEmisor>
                  <dte:Direccion>' . session()->get('PARAMETROS')['DIRECCION'] . '</dte:Direccion>
                  <dte:CodigoPostal>' . session()->get('PARAMETROS')['CODIGO_POSTAL'] . '</dte:CodigoPostal>
                  <dte:Municipio>' . session()->get('PARAMETROS')['MUNICIPIO'] . '</dte:Municipio>
                  <dte:Departamento>' . session()->get('PARAMETROS')['DEPARTAMENTO'] . '</dte:Departamento>
                  <dte:Pais>' . session()->get('PARAMETROS')['PAIS'] . '</dte:Pais>
                </dte:DireccionEmisor>
              </dte:Emisor>
              <dte:Receptor CorreoReceptor="' . $correoReceptor . '" IDReceptor="' . $nitReceptor . '" NombreReceptor="' . $nombreReceptor . '">
                <dte:DireccionReceptor>
                  <dte:Direccion>' . $direccionReceptor . '</dte:Direccion>
                  <dte:CodigoPostal>' . $codigoPostalReceptor . '</dte:CodigoPostal>
                  <dte:Municipio>' . $municipioReceptor . '</dte:Municipio>
                  <dte:Departamento>' . $departamentoReceptor . '</dte:Departamento>
                  <dte:Pais>' . $paisReceptor . '</dte:Pais>
                </dte:DireccionReceptor>
              </dte:Receptor>
              <dte:Frases>
              ' . CommonUtilsFel::dteFrases() . '
              </dte:Frases>
              <dte:Items>
              ' . CommonUtilsFel::dteItems($recibos) . '
              </dte:Items>
              <dte:Totales>
                <dte:GranTotal>' . round($recibos['total_receipt_sin_mora'], 5) . '</dte:GranTotal>
              </dte:Totales>
            </dte:DatosEmision>
          </dte:DTE>
          <dte:Adenda>
            <Carnet>' . $estudiante->carnet . '</Carnet>
            <Estudiante>' . $estudiante->nombre_completo . '</Estudiante>
            <Grado>' . $grado . '</Grado>
            <Ciclo>' . $ciclo . '</Ciclo>
          </dte:Adenda>
        </dte:SAT>
      </dte:GTDocumento>';
        return $xml;
    }

    public static function xmlNull(Recibos $recibos, $motivoAnulacion)
    {

        // TEST $created_at = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now());
        $created_at = Carbon::createFromFormat('Y-m-d H:i:s', $recibos->created_at);
        $fechaEmison = $created_at->format('Y-m-d');
        $horaEmision = $created_at->format('H:i:s');

        $fechaHoraAnulacion = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now());
        $fechaAnulacion = $fechaHoraAnulacion->format('Y-m-d');
        $horaAnulacion = $fechaHoraAnulacion->format('H:i:s');

        $estudiante = $recibos->ficha->estudiante;
        $nitReceptor = ReceptorFel::nitReceptor($estudiante->nit);
        $motivo = ReceptorFel::motivoAnulacion($motivoAnulacion);
        
        $xml = '<dte:GTAnulacionDocumento xmlns:ds="http://www.w3.org/2000/09/xmldsig#" xmlns:dte="http://www.sat.gob.gt/dte/fel/0.1.0" xmlns:n1="http://www.altova.com/samplexml/other-namespace" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" Version="0.1" xsi:schemaLocation="http://www.sat.gob.gt/dte/fel/0.1.0">
          <dte:SAT>
            <dte:AnulacionDTE ID="DatosCertificados">
              <dte:DatosGenerales FechaEmisionDocumentoAnular="' . $fechaEmison . 'T' . $horaEmision . '-06:00" FechaHoraAnulacion="' . $fechaAnulacion . 'T' . $horaAnulacion . '-06:00" ID="DatosAnulacion" IDReceptor="' . $nitReceptor . '" MotivoAnulacion="' . $motivo . '" NITEmisor="' . session()->get('PARAMETROS')['NIT_EMISOR'] . '" NumeroDocumentoAAnular="' . $recibos->uuid . '"></dte:DatosGenerales>
            </dte:AnulacionDTE>
          </dte:SAT>
        </dte:GTAnulacionDocumento>';

        return $xml;
    }

}
