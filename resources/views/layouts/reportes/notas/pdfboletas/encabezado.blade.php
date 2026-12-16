@php
  $colores = Session::get('PARAMETROS')['CONFIGURACION_BOLETA_NOTA'];
@endphp
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <title>{{ Session::get('PARAMETROS')['PIE_PAGINA'] }} - BOLETA DE NOTAS</title>
    <style type="text/css">
      @page { margin: 14mm 18mm 14mm 18mm; }
      body { font-family: times; font-size: 9.5pt; font-weight: bold; color: #001028; }
      table { width: 100%; border-collapse: collapse; }
      .centro { text-align: center; }
      .derecha { text-align: right; }

      .membrete td { vertical-align: top; }
      .colegio { font-size: 15pt; }
      .dato { font-size: 11pt; line-height: 1.6; }
      .espacio { font-size: 20pt; }
      .titulo { font-size: 15pt; }
      .semestre { font-size: 13pt; line-height: 1.5; }

      .cuadro, .cuadro-compacto { margin-top: 6mm; }
      .cuadro td, .cuadro th, .cuadro-compacto td, .cuadro-compacto th, .numero td { border: 0.25mm solid #b8c4d0; padding: 6px; }
      .cuadro-compacto td, .cuadro-compacto th { padding: 3px 6px; }
      .numero td { text-align: center; padding: 5px; }
      .colorprimario { background-color: {{ $colores['colorprimario'] }}; }
      .colorsecundario { background-color: {{ $colores['colorsecundario'] }}; }
      .nota { text-align: center; }
      .aprobada { color: {{ $colores['colornotagano'] }}; }
      .reprobada { color: {{ $colores['colornotaperdio'] }}; }

      .final { position: absolute; left: 18mm; right: 18mm; bottom: 14mm; font-size: 10pt; }
      .renglon { border-bottom: 0.25mm solid #001028; height: 7mm; }
      .firma { margin-top: 10mm; text-align: right; }
    </style>
  </head>
  <body>
