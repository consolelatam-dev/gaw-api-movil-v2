<table class="lista">
  <tr>
    <th class="col-numero">No.</th>
    <th class="col-carnet">Identificación</th>
    @if($tipo_consulta == 1)
    <th class="col-estudiante">Estudiante</th>
    <th class="col-grado">Grado</th>
    @else
    <th class="col-usuario">Usuario</th>
    @endif
    <th class="col-tipo">Tipo</th>
    <th class="col-fecha derecha">Fecha / Hora</th>
  </tr>
</table>
