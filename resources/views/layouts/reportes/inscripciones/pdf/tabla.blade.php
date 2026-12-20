@php
  $estados = [1 => ['Activo', '#008000'], 2 => ['De baja', '#c0392b'], 3 => ['Expulsado', '#7b1e1e'], 4 => ['Cambio de grado', '#1f5fa8']];
@endphp
<table class="lista">
  @foreach($inscripciones as $i => $inscripcion)
  @php
    list($estado, $color) = array_get($estados, $inscripcion['estado'], ['', 'black']);
  @endphp
  <tr class="{{ ($desde + $i) % 2 == 0 ? 'par' : 'impar' }}">
    <td class="col-numero gris">{{ $desde + $i }}</td>
    <td class="col-estudiante"><b>{{ $inscripcion['estudiante'] }}</b><br><span class="gris">{{ $inscripcion['carnet'] }}</span></td>
    <td class="col-edad centro">{{ $inscripcion['edad_estudiante'] }}</td>
    <td class="col-encargado">{{ $inscripcion['encargado'] }}</td>
    <td class="col-grado">{{ $inscripcion['grado'] }}</td>
    <td class="col-estado"><b style="color: {{ $color }}">{{ $estado }}</b><br><span class="gris">{{ $inscripcion['inscribio'] }}</span></td>
    <td class="col-becado centro">{{ $inscripcion['esbecado'] == 0 ? 'No' : 'Si' }}</td>
  </tr>
  @endforeach
</table>
