<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <title>cobros-report-{{ date('d-m-Y') }}</title>
    <style type="text/css">
      @include('layouts.reportes.pdf.estilos')
      .activo { color: #1b7f4b; font-weight: bold; }
      .anulado { color: #c0392b; font-weight: bold; }
      .lista .renglones { white-space: nowrap; }
      .col-recibo { width: 19mm; }
      .col-estudiante { width: 43mm; }
      .col-cargo { width: 48mm; }
      .col-cantidad { width: 10mm; }
      .col-monto { width: 17mm; }
      .col-mora { width: 15mm; }
      .col-subtotal { width: 20mm; }
      .col-estado { width: 20mm; }
      .lista .total td { background-color: #16324f; color: #ffffff; font-size: 11pt; font-weight: bold; padding: 8px; }
    </style>
  </head>
  <body>
    <htmlpageheader name="columnas">
      @include('layouts.reportes.recibos.pdf.columnas')
    </htmlpageheader>
    @include('layouts.reportes.pdf.pie', ['titulo' => 'Reporte de recibos'])
    @include('layouts.reportes.pdf.colegio', ['titulo' => 'Reporte de recibos'])
    <table class="resumen">
      <tr>
        <td width="25%"><div class="etiqueta">RECIBOS</div><div class="valor">{{ $records['count_receipt'] }}</div></td>
        <td width="27%"><div class="etiqueta">TOTAL</div><div class="valor">{{ $records['total'] }}</div></td>
        <td width="25%"><div class="etiqueta">GENERADO POR</div><div class="texto">{{ $records['user_request'] }}</div></td>
        <td width="23%"><div class="etiqueta">FECHA</div><div class="texto">{{ $records['date_request'] }}</div></td>
      </tr>
    </table>
    @include('layouts.reportes.recibos.pdf.columnas')
