@php
  $tipos = [1 => ['Entrada', '#1b7f4b'], 2 => ['Salida', '#c0392b'], 3 => ['Permiso', '#1d5fa8']];
@endphp
<table class="lista">
  @foreach($asistencias as $i => $asistencia)
  @php
    list($tipo, $color) = array_get($tipos, $asistencia->estado, ['', 'black']);
  @endphp
  <tr class="{{ ($desde + $i) % 2 == 0 ? 'par' : 'impar' }}">
    <td class="col-numero gris">{{ $desde + $i }}</td>
    <td class="col-carnet">{{ $asistencia->carnet }}</td>
    @if($tipo_consulta == 1)
    <td class="col-estudiante"><b>{{ $asistencia->estudiante }}</b></td>
    <td class="col-grado gris">{{ $asistencia->grado }}</td>
    @else
    <td class="col-usuario"><b>{{ $asistencia->usuario }}</b></td>
    @endif
    <td class="col-tipo"><b style="color: {{ $color }}">{{ $tipo }}</b></td>
    <td class="col-fecha derecha">{!! str_replace(' ', '<br>', e($asistencia->fecha)) !!}</td>
  </tr>
  @endforeach
</table>
