@if($desde > 1)
<pagebreak />
@endif
<table>
  <thead>
    <tr>
      <th width="4%">No.</th>
      <th width="10%">Carnet</th>
      <th width="18%">Estudiante</th>
      <th width="5%">Edad</th>
      <th width="17%">Encargado</th>
      <th width="20%">Grado</th>
      <th width="12%">Inscribió</th>
      <th width="6%">Becado</th>
      <th width="8%">Estado</th>
    </tr>
  </thead>
  <tbody>
    @foreach($inscripciones as $i => $inscripcion)
    <tr>
      <td>{{ $desde + $i }}</td>
      <td>{{ $inscripcion['carnet']}}</td>
      <td>{{ $inscripcion['estudiante']}}</td>
      <td>{{ $inscripcion['edad_estudiante']}}</td>
      <td>{{ $inscripcion['encargado']}}</td>
      <td>{{ $inscripcion['grado']}}</td>
      <td>{{ $inscripcion['inscribio']}}</td>
      <td>{{ $inscripcion['esbecado'] == 0 ? 'No' : 'Si' }}</td>
      @if($inscripcion['estado'] == 1)
        <td style="color: green;">Activo</td>
      @elseif($inscripcion['estado'] == 2)
        <td style="color: yellow;">De baja</td>
      @elseif($inscripcion['estado'] == 3)
        <td style="color: red;">Expulsado</td>
      @elseif($inscripcion['estado'] == 4)
        <td style="color: blue;">Cambio de grado</td>
      @else
        <td></td>
      @endif
    </tr>
    @endforeach
  </tbody>
</table>
