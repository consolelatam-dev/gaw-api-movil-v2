<style type="text/css">
      table, th, td {
          border: 1px solid #000;
      }
</style>

<table>
	<thead>
		<tr>
			<td colspan="9" align="center"><h1>Reporte de inscripciones {{ Session::get('datosestablecimiento')['piepagina']}} </h1></td>
		</tr>
		<tr>
         <td width="10"><h2><i>No.</i></h2></td>
         <td width="20"><h2><i>Carnet</i></h2></td>
         <td width="40"><h2><i>Estudiante</i></h2></td>
         <td width="20"><h2><i>Edad Estudiante</i></h2></td>
         <td width="40"><h2><i>Encargado</i></h2></td>
         <td width="40"><h2><i>Grado</i></h2></td>
         <td width="40"><h2><i>Inscribio</i></h2></td>
         <td width="10"><h2><i>Es becado</i></h2></td>
         <td width="10"><h2><i>Estado</i></h2></td>
    </tr>
	</thead>
      <tbody>
            <?php $total = 1; ?>
           @foreach($inscripciones as $inscripcion)
				<tr>
					<td width="10"><h3><strong>{{ $total++}}</strong></h3></td>
					<td width="20"><h3><strong>{{ $inscripcion['carnet']}}</strong></h3></td>
					<td width="40"><h3><strong>{{ $inscripcion['estudiante']}}</strong></h3></td>
					<td width="20'"><h3><strong>{{ $inscripcion['edad_estudiante']}}</strong></h3></td>
					<td width="40"><h3><strong>{{ $inscripcion['encargado']}}</strong></h3></td>
					<td width="40"><h3><strong>{{ $inscripcion['grado']}}</strong></h3></td>
					<td width="40"><h3><strong>{{ $inscripcion['inscribio']}}</strong></h3></td>
					@if($inscripcion['esbecado'] == 0)
						<td width="10">No</td>
					@else 
						<td width="10">Si</td>
					@endif
					@if($inscripcion['estado'] == 1)
						<td width="10" style="background:green;color:white;">Activo</td>
					@elseif($inscripcion['estado'] == 2)
						<td width="10" style="background:yellow;color:white;">De baja</td>
					@elseif($inscripcion['estado'] == 3)
						<td width="10" style="background:red;color:white;">Expulsado</td>
					@elseif($inscripcion['estado'] == 4)
						<td width="10" style="background:#3675c5;color:white;">Cambio de grado</td>
					@endif
				</tr>
				
           @endforeach
      </tbody>
</table>