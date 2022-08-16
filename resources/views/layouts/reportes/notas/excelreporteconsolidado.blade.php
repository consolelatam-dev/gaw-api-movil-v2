<style type="text/css">
      table, th, td {
          border: 1px solid #000;
      }
      .grados  td{
		background-color:#cdefdb;
      }
      
</style>

<table>
	<thead>
		<tr>
			<td colspan="{{($columnamayor+3)}}" align="center"><h1>Reporte consolidado  {{$nombrereporte}} {{ Session::get('datosestablecimiento')['piepagina']}} </h1></td>
		</tr>
		<tr>
         <td width="10"><h2><i>No.</i></h2></td>
         <td width="40" colspan="{{$columnamayor+2}}"><h2><i>Grado</i></h2></td>
    </tr>
	</thead>
      <tbody>
			@foreach($consolidados as $grado)
					<?php $totalcursosxgrado = count($grado['cursos']); ?>
					<tr class="grados">
						<td width="10"></td>
						<td colspan="{{ count($grado['cursos'])+2 }}">{{$grado['nombre']}}</td>
					</tr>
					<tr>
						<td></td>
						<td><strong>Estudiantes</strong></td>
						 @foreach($grado['cursos'] as $curso)
						 	<td width="20"><strong>{{$curso['curso']}}</strong></td>
						 @endforeach
						<td><strong>Promedio</strong></td>
					</tr>
					@foreach($grado['estudiantes'] as $estudiante)
						<?php $sumatorianotas = 0; ?>
						<tr>
							<td></td>
							<td>{{$estudiante['nombre']}}</td>
							@foreach($estudiante['notas'] as $nota)
								<?php
		                          $nota = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? round($nota['nota'],2) : round($nota['nota']));
		                          $sumatorianotas += $nota;
			                     ?>
								<td style="background-color : {{ ($nota) <= 60 ? "#d26a5c" : "#46c37b" }}">{{$nota}}</td>				
							@endforeach
							 <?php 
		                      $promedio = $sumatorianotas/$totalcursosxgrado;

		                      $promedio = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? round($promedio,2) : round($promedio));

		                     ?>
							<td style="background-color : {{ ($promedio) <= 60 ? "#d26a5c" : "#46c37b" }}">{{$promedio}}</td>	
						</tr>
					@endforeach
			@endforeach
      </tbody>
</table>