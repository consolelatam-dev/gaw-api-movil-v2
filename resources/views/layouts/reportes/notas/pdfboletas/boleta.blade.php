@php
  $parametros = Session::get('PARAMETROS');
  $boleta = new \App\Reportes\BoletaDeNotas($estudiante, $parametros['DECIMALES_REPORTE_NOTAS'] === 'TRUE');
  $conPromedio = $parametros['NOTAS_PROMEDIO'] === 'TRUE';
  $conRecuperacion = $parametros['NOTAS_RECUPERACION'] === 'TRUE';
@endphp
@include('layouts.reportes.notas.pdfboletas.membrete')
<table class="cuadro">
  <tr>
    <td width="13%" class="colorprimario">Estudiante</td>
    <td width="50%">{{ $estudiante['nombre'] }}</td>
    <td width="11%" class="colorprimario">Carnet</td>
    <td width="26%">{{ $estudiante['carnet'] }}</td>
  </tr>
  <tr>
    <td class="colorprimario">Grado</td>
    <td colspan="3">{{ $estudiante['grado']['nombre'] }}</td>
  </tr>
</table>
@include('layouts.reportes.notas.pdfboletas.cursos')
@if(count($boleta->fases()) > 0)
@include('layouts.reportes.notas.pdfboletas.fases')
@endif
@include('layouts.reportes.notas.pdfboletas.final')
