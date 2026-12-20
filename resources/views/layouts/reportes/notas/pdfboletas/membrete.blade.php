<table class="membrete">
  <tr>
    <td width="22%">
      <table class="numero" style="width: 21mm">
        <tr><td>{{ $numero }}</td></tr>
        <tr><td class="colorprimario">Número</td></tr>
      </table>
    </td>
    <td width="56%" rowspan="2" class="centro">
      <div class="colegio">{{ $parametros['ESTABLECIMIENTO'] }}</div>
      <div class="dato">{{ $parametros['DIRECCION'] }}</div>
      <div class="dato">{{ $parametros['TELEFONO'] }}</div>
      <div class="espacio">&nbsp;</div>
      <div class="titulo">BOLETA DE CALIFICACIONES {{ $estudiante['grado']['ciclo'] }}</div>
      @if($estudiante['grado']['es_semestral'])
      <div class="semestre">SEMESTRE {{ $estudiante['grado']['semestre'] }}</div>
      @endif
    </td>
    <td width="22%" rowspan="2" class="derecha"><img src="{{ $parametros['LOGO'] }}" width="90"></td>
  </tr>
  <tr>
    <td style="padding-top: 2mm"><img src="{{ $estudiante['foto'] }}" style="max-width: 21mm; max-height: 26mm"></td>
  </tr>
</table>
