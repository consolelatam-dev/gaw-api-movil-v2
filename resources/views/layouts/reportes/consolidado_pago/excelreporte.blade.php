<style type="text/css">
      table, th, td {
          border: 1px solid #000;
      }
      .grados  td{
		background-color:#cdefdb;
      }
      
</style>

<?php
$cantidad_datos_mostrar = 1;
	if($consolidado['datos_mostrar']['fecha_inscripcion'])
		$cantidad_datos_mostrar++;
	if($consolidado['datos_mostrar']['nombres'])
		$cantidad_datos_mostrar++;
	if($consolidado['datos_mostrar']['fecha_nacimiento'])
		$cantidad_datos_mostrar++;
	if($consolidado['datos_mostrar']['edad'])
		$cantidad_datos_mostrar++;
	if($consolidado['datos_mostrar']['sexo'])
		$cantidad_datos_mostrar++;
	if($consolidado['datos_mostrar']['seccion'])
		$cantidad_datos_mostrar++;
	if($consolidado['datos_mostrar']['telefono'])
		$cantidad_datos_mostrar++;
	if($consolidado['datos_mostrar']['encargado'])
		$cantidad_datos_mostrar++;
	if($consolidado['datos_mostrar']['telefono_encargado'])
		$cantidad_datos_mostrar++;
	if($consolidado['datos_mostrar']['direccion'])
		$cantidad_datos_mostrar++;
	$cantidad_datos_mostrar += count($consolidado['cargos']);
?> 

<table>
	<thead>
		<tr>
			<td colspan="{{$cantidad_datos_mostrar }}">Consolidado de pagos: {{$consolidado['nombre']}}</td>
		</tr>
		<tr>
			<th>No.</th>
			@if($consolidado['datos_mostrar']['fecha_inscripcion'])
			<th>Fecha inscripción</th>
			@endif
			@if($consolidado['datos_mostrar']['nombres'])
			<th>Nombre</th>
			@endif
			@if($consolidado['datos_mostrar']['fecha_nacimiento'])
			<th>Fecha Nacimiento</th>
			@endif
			@if($consolidado['datos_mostrar']['edad'])
			<th>Edad</th>
			@endif
			@if($consolidado['datos_mostrar']['sexo'])
			<th>Sexo</th>
			@endif
			@if($consolidado['datos_mostrar']['seccion'])
			<th>Sección</th>
			@endif
			@if($consolidado['datos_mostrar']['telefono'])
			<th>Teléfono</th>
			@endif
			@if($consolidado['datos_mostrar']['encargado'])
			<th>Nombre Encargado</th>
			@endif
			@if($consolidado['datos_mostrar']['telefono_encargado'])
			<th>Teléfono Encargado</th>
			@endif
			@if($consolidado['datos_mostrar']['direccion'])
			<th>Dirección</th>
			@endif
			@foreach($consolidado['cargos'] as $cargo)
				<th>{{$cargo['descripcion']}}</th>
			@endforeach
		</tr>
	</thead>
    <tbody>
    	<?php $cont = 0?>
    	@foreach($consolidado['estudiantes'] as $estudiante)
	    <tr>
	    		<td>{{++$cont}}</td>
			@if($consolidado['datos_mostrar']['fecha_inscripcion'])
				<td>{{$estudiante['fecha_inscripcion']}}</td>
			@endif
			@if($consolidado['datos_mostrar']['nombres'])
				<td>{{$estudiante['nombres']}}</td>
			@endif
			@if($consolidado['datos_mostrar']['fecha_nacimiento'])
				<td>{{$estudiante['fecha_nacimiento']}}</td>
			@endif
			@if($consolidado['datos_mostrar']['edad'])
				<td>{{$estudiante['edad']}}</td>
			@endif
			@if($consolidado['datos_mostrar']['sexo'])
				<td>{{$estudiante['sexo']}}</td>
			@endif
			@if($consolidado['datos_mostrar']['seccion'])
				<td>{{$estudiante['seccion']}}</td>
			@endif
			@if($consolidado['datos_mostrar']['telefono'])
				<td>{{$estudiante['telefono']}}</td>
			@endif
			@if($consolidado['datos_mostrar']['encargado'])
				<td>{{$estudiante['encargado']}}</td>
			@endif
			@if($consolidado['datos_mostrar']['telefono_encargado'])
				<td>{{$estudiante['telefono_encargado']}}</td>
			@endif
			@if($consolidado['datos_mostrar']['direccion'])
				<td>{{$estudiante['direccion']}}</td>
			@endif

			@foreach($consolidado['cargos'] as $head)
				<?php
					$cargosCoincidentes = [];
					foreach($estudiante['cargos'] as $cargo) {
						if($head['id'] === $cargo['id']) {
							$cargosCoincidentes[] = $cargo;
						}
					}
				?>
				@if(count($cargosCoincidentes) > 0)
					<td>
						@foreach($cargosCoincidentes as $index => $cargo)
							R. {{$cargo['recibo']['no_recibo']}} , <br/> P. {{$cargo['recibo']['monto']}}, {!! $cargo['recibo']['mora_aplicada'] ?  ( "<br/>M.". $cargo['recibo']['monto_mora'])."," : '' !!} <br/>F. {{$cargo['recibo']['fecha']}}
							@if($index < count($cargosCoincidentes) - 1)
								<br/>
							@endif
						@endforeach
					</td>
				@else
					<td style="text-align: center; vertical-align: middle;">NP</td>
				@endif
			@endforeach
	    </tr>
    	@endforeach
    </tbody>
</table>