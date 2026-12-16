<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <title>cobros-report-{{ date('d-m-Y') }}</title>
    <style type="text/css">
      @page {
        margin: 21.5mm 12mm 17mm 12mm;
        margin-header: 12mm;
        margin-footer: 7mm;
        header: html_columnas;
        footer: html_pie;
      }
      @page :first {
        margin-top: 12mm;
        header: _blank;
      }
      body { font-family: helvetica; font-size: 8.5pt; color: #1f2933; }
      table { width: 100%; border-collapse: collapse; }
      .derecha { text-align: right; }
      .gris { color: #5f6c7b; }
      .activo { color: #1b7f4b; font-weight: bold; }
      .anulado { color: #c0392b; font-weight: bold; }

      .colegio { border-bottom: 0.6mm solid #16324f; }
      .colegio td { vertical-align: middle; padding-bottom: 6px; }
      .nombre { font-size: 13pt; font-weight: bold; color: #16324f; }
      .dato { font-size: 7.5pt; color: #5f6c7b; }
      .titulo { font-size: 15pt; font-weight: bold; color: #16324f; text-align: right; }

      .resumen { margin-top: 3mm; margin-bottom: 4mm; }
      .resumen td { background-color: #f1f5f9; padding: 6px 10px; vertical-align: top; }
      .etiqueta { font-size: 7pt; color: #5f6c7b; }
      .valor { font-size: 11pt; font-weight: bold; color: #16324f; }
      .texto { font-size: 9pt; }

      .lista th { background-color: #16324f; color: #ffffff; font-size: 8pt; font-weight: bold; padding: 6px 5px; text-align: left; }
      .lista td { padding: 5px; vertical-align: top; }
      .lista th.derecha { text-align: right; }
      .lista .renglones { white-space: nowrap; }
      .lista .par td { background-color: #f1f5f9; }

      .col-recibo { width: 19mm; }
      .col-estudiante { width: 43mm; }
      .col-cargo { width: 48mm; }
      .col-cantidad { width: 10mm; }
      .col-monto { width: 17mm; }
      .col-mora { width: 15mm; }
      .col-subtotal { width: 20mm; }
      .col-estado { width: 20mm; }

      .lista .total td { background-color: #16324f; color: #ffffff; font-size: 11pt; font-weight: bold; padding: 8px; }

      .pie { border-top: 0.3mm solid #cbd5e1; }
      .pie td { font-size: 7.5pt; color: #5f6c7b; padding-top: 4px; }
    </style>
  </head>
  <body>
    <htmlpageheader name="columnas">
      @include('layouts.reportes.recibos.pdf.columnas')
    </htmlpageheader>
    <htmlpagefooter name="pie">
      <table class="pie">
        <tr>
          <td>Reporte de recibos generado desde {{ Session::get('datosestablecimiento')['piepagina'] }}</td>
          <td class="derecha">Hoja {PAGENO} de {nbpg}</td>
        </tr>
      </table>
    </htmlpagefooter>
    <table class="colegio">
      <tr>
        <td width="13%">
          @if(!empty(Session::get('datosestablecimiento')['logo']))
          <img src="{{ Session::get('datosestablecimiento')['logo'] }}" width="62">
          @endif
        </td>
        <td width="50%">
          <div class="nombre">{{ Session::get('PARAMETROS')['ESTABLECIMIENTO'] }}</div>
          <div class="dato">{{ Session::get('PARAMETROS')['DIRECCION'] }} &nbsp;|&nbsp; Tel. {{ Session::get('PARAMETROS')['TELEFONO'] }}</div>
          <div class="dato">{{ Session::get('PARAMETROS')['CORREO'] }} &nbsp;|&nbsp; {{ Session::get('PARAMETROS')['PAGINA'] }}</div>
          <div class="dato">Director: {{ Session::get('PARAMETROS')['NOMBRE'] }}</div>
        </td>
        <td width="37%" class="titulo">Reporte de recibos</td>
      </tr>
    </table>
    <table class="resumen">
      <tr>
        <td width="25%"><div class="etiqueta">RECIBOS</div><div class="valor">{{ $records['count_receipt'] }}</div></td>
        <td width="27%"><div class="etiqueta">TOTAL</div><div class="valor">{{ $records['total'] }}</div></td>
        <td width="25%"><div class="etiqueta">GENERADO POR</div><div class="texto">{{ $records['user_request'] }}</div></td>
        <td width="23%"><div class="etiqueta">FECHA</div><div class="texto">{{ $records['date_request'] }}</div></td>
      </tr>
    </table>
    @include('layouts.reportes.recibos.pdf.columnas')
