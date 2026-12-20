@php
  $esSolvente = $solvencia['esta_solvente'] ?? true;
@endphp
<table class="solvencia">
  <tr>
    <td width="62%" class="franja"><b>{{ Session::get('PARAMETROS')['ESTABLECIMIENTO'] }}</b></td>
    <td width="38%" class="franja mes">{{ $solvencia['nombre_mes_solvencia'] }}</td>
  </tr>
  <tr>
    <td colspan="2" class="estado {{ $esSolvente ? 'solvente' : 'no-solvente' }}">{{ $esSolvente ? 'SOLVENTE' : 'NO SOLVENTE' }}</td>
  </tr>
  <tr>
    <td>
      <div class="etiqueta">ESTUDIANTE</div>
      <div class="principal">{{ $solvencia['nombre_estudiante'] }}</div>
      <div class="espacio">&nbsp;</div>
      <div class="etiqueta">GRADO</div>
      <div class="dato">{{ $solvencia['grado'] }}</div>
    </td>
    <td>
      <div class="etiqueta">CARNET</div>
      <div class="principal">{{ $solvencia['carnet'] }}</div>
      <div class="espacio">&nbsp;</div>
      <div class="etiqueta">GENERADO POR</div>
      <div class="dato">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}<br><span class="gris">{{ date('Y-m-d H:i:s') }}</span></div>
    </td>
  </tr>
</table>
