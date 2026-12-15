<style type="text/css">
      table, th, td {
          border: 1px solid #000;
      }
</style>

@if($tipo_consulta == 1)
<table>
	<thead>
		<tr>
			<td colspan="6" align="center"><h1>Reporte de asistencias {{ Session::get('datosestablecimiento')['piepagina']}} </h1></td>
		</tr>
		<tr>
         <td width="10"><h2><i>No.</i></h2></td>
         <td width="40"><h2><i>Identificación</i></h2></td>
         <td width="40"><h2><i>Estudiante</i></h2></td>
         <td width="40"><h2><i>Grado</i></h2></td>
         <td width="15"><h2><i>Tipo</i></h2></td>
         <td width="40"><h2><i>Fecha / Hora</i></h2></td>
    </tr>
	</thead>
      <tbody>
            <?php $total = 1; ?>
           @foreach($asistencias as $asistencia)
				<tr>
					<td width="10"><h3><strong>{{ $total++}}</strong></h3></td>
					<td width="40"><h3><strong>{{ $asistencia->carnet}}</strong></h3></td>
					<td width="40"><h3><strong>{{ $asistencia->estudiante}}</strong></h3></td>
					<td width="40"><h3><strong>{{ $asistencia->grado}}</strong></h3></td>
					@if($asistencia->estado == 1)
						<td width="15" style="background:green;color:white;"><h3><strong>Entrada</strong></h3></td>
					@elseif($asistencia->estado == 2)
						<td width="15" style="background:red;color:white;"><h3><strong>Salida</strong></h3></td>
					@elseif($asistencia->estado == 3)
						<td width="15" style="background:blue;color:white;"><h3><strong>Permiso</strong></h3></td>
					@endif
					<td width="40"><h3><strong>{{ $asistencia->fecha}}</strong></h3></td>
					
				</tr>
				
           @endforeach
      </tbody>
</table>
@else 
<table>
	<thead>
		<tr>
			<td colspan="6" align="center"><h1>Reporte de asistencias {{ Session::get('datosestablecimiento')['piepagina']}} </h1></td>
		</tr>
		<tr>
         <td width="10"><h2><i>No.</i></h2></td>
         <td width="40"><h2><i>Identificación</i></h2></td>
         <td width="40"><h2><i>Usuario</i></h2></td>
         <td width="15"><h2><i>Tipo</i></h2></td>
         <td width="40"><h2><i>Fecha / Hora</i></h2></td>
    </tr>
	</thead>
      <tbody>
            <?php $total = 1; ?>
           @foreach($asistencias as $asistencia)
				<tr>
					<td width="10"><h3><strong>{{ $total++}}</strong></h3></td>
					<td width="40"><h3><strong>{{ $asistencia->carnet}}</strong></h3></td>
					<td width="40"><h3><strong>{{ $asistencia->usuario}}</strong></h3></td>
					@if($asistencia->estado == 1)
						<td width="15" style="background:green;color:white;"><h3><strong>Entrada</strong></h3></td>
					@elseif($asistencia->estado == 2)
						<td width="15" style="background:red;color:white;"><h3><strong>Salida</strong></h3></td>
					@elseif($asistencia->estado == 3)
						<td width="15" style="background:blue;color:white;"><h3><strong>Permiso</strong></h3></td>
					@endif
					<td width="40"><h3><strong>{{ $asistencia->fecha}}</strong></h3></td>
					
				</tr>
				
           @endforeach
      </tbody>
</table>
	
	
@endif