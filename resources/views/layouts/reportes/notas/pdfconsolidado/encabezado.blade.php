<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <title>Reporte consolidado {{ $nombrereporte }} {{ Session::get('datosestablecimiento')['piepagina'] }}</title>
    <style type="text/css">
      @include('layouts.reportes.pdf.estilos')
      @page { margin-top: 12mm; header: _blank; }
      .lista { margin-bottom: 5mm; }
      .lista td { vertical-align: middle; }
      .lista th.seccion { background-color: #14808f; font-size: 10pt; text-align: center; }
      .lista th.curso { font-size: 6.5pt; text-align: center; padding: 5px 1px; }
      .lista td.nota { text-align: center; padding: 5px 1px; }
      .lista td.reprobada { background-color: #fbe3df; color: #c0392b; font-weight: bold; }
    </style>
  </head>
  <body>
    @include('layouts.reportes.pdf.pie', ['titulo' => 'Reporte consolidado'])
    @include('layouts.reportes.pdf.colegio', ['titulo' => 'Reporte consolidado', 'subtitulo' => $nombrereporte])
    <table class="resumen">
      <tr>
        <td width="50%"><div class="etiqueta">GRADOS</div><div class="valor">{{ $secciones }}</div></td>
        <td width="50%"><div class="etiqueta">ESTUDIANTES</div><div class="valor">{{ $estudiantes }}</div></td>
      </tr>
    </table>
