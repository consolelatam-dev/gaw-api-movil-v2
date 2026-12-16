<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <title>Reporte de asistencias {{ Session::get('datosestablecimiento')['piepagina'] }}</title>
    <style type="text/css">
      @include('layouts.reportes.pdf.estilos')
      .lista td { vertical-align: middle; }
      .col-numero { width: 12mm; }
      .col-carnet { width: 28mm; }
      .col-estudiante { width: 55mm; }
      .col-grado { width: 52mm; }
      .col-usuario { width: 107mm; }
      .col-tipo { width: 17mm; }
      .col-fecha { width: 28mm; }
    </style>
  </head>
  <body>
    <htmlpageheader name="columnas">
      @include('layouts.reportes.asistencias.pdf.columnas')
    </htmlpageheader>
    @include('layouts.reportes.pdf.pie', ['titulo' => 'Reporte de asistencias'])
    @include('layouts.reportes.pdf.colegio', ['titulo' => 'Reporte de asistencias', 'subtitulo' => $tipo_consulta == 1 ? 'Estudiantes' : 'Personal'])
    <table class="resumen">
      <tr>
        <td width="25%"><div class="etiqueta">REGISTROS</div><div class="valor">{{ $cantidad }}</div></td>
        <td width="45%"><div class="etiqueta">PERÍODO</div><div class="valor">{{ $periodo }}</div></td>
        <td width="30%"><div class="etiqueta">GENERADO</div><div class="valor">{{ date('d/m/Y') }}</div></td>
      </tr>
    </table>
    @include('layouts.reportes.asistencias.pdf.columnas')
