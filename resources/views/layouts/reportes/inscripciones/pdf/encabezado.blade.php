<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <title>Reporte de inscripciones {{ Session::get('datosestablecimiento')['piepagina'] }}</title>
    <style type="text/css">
      @include('layouts.reportes.pdf.estilos')
      .lista td { vertical-align: middle; }
      .lista th.centro, .lista td.centro { text-align: center; }
      .col-numero { width: 12mm; }
      .col-estudiante { width: 46mm; }
      .col-edad { width: 11mm; }
      .col-encargado { width: 34mm; }
      .col-grado { width: 47mm; }
      .col-estado { width: 27mm; }
      .col-becado { width: 15mm; }
    </style>
  </head>
  <body>
    <htmlpageheader name="columnas">
      @include('layouts.reportes.inscripciones.pdf.columnas')
    </htmlpageheader>
    @include('layouts.reportes.pdf.pie', ['titulo' => 'Reporte de inscripciones'])
    @include('layouts.reportes.pdf.colegio', ['titulo' => 'Reporte de inscripciones'])
    <table class="resumen">
      <tr>
        <td width="50%"><div class="etiqueta">INSCRIPCIONES</div><div class="valor">{{ $cantidad }}</div></td>
        <td width="50%"><div class="etiqueta">FECHA</div><div class="valor">{{ date('d - m - Y') }}</div></td>
      </tr>
    </table>
    @include('layouts.reportes.inscripciones.pdf.columnas')
