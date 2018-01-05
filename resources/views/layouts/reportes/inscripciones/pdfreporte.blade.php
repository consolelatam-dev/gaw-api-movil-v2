<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Reporte de inscripciones {{ Session::get('datosestablecimiento')['piepagina']}}</title>
    <link rel="stylesheet" href="assets/css/pdf/style.css" media="all" />
  </head>
  <body>
    <header class="clearfix">
      <div id="logo">
        <img src="{{Session::get('datosestablecimiento')['logo']}}">
      </div>
      <h1>Reporte de inscripciones {{ Session::get('datosestablecimiento')['piepagina']}} </h1>
      <div id="project">
        @include('layouts.reportes.encabezadosreporte')
        <div><span>Fecha</span>{{ date('d - m - Y')}}</div>
      </div>
    </header>
    <main>        
      <table>
        <thead>
          <tr>
               <th width="10"><h2><i>No.</i></h2></th>
               <td width="20"><h2><i>Carnet</i></h2></td>
               <th width="20"><h2><i>Estudiante</i></h2></th>
               <th width="5"><h2><i>Edad Estudiante</i></h2></th>
               <th width="30"><h2><i>Encargado</i></h2></th>
               <th width="40"><h2><i>Grado</i></h2></th>
               <th width="30"><h2><i>Inscribio</i></h2></th>
               <th width="10"><h2><i>Es becado</i></h2></th>
               <th width="10"><h2><i>Estado</i></h2></th>
          </tr>
        </thead>
            <tbody>
                  <?php $total = 1; ?>
                 @foreach($inscripciones as $inscripcion)
                    <tr>
                      <td width="10">{{ $total++}}</td>
                      <td width="20">{{ $inscripcion['carnet']}}</td>
                      <td width="20">{{ $inscripcion['estudiante']}}</td>
                      <td width="5">{{ $inscripcion['edad_estudiante']}}</td>
                      <td width="30">{{ $inscripcion['encargado']}}</td>
                      <td width="40">{{ $inscripcion['grado']}}</td>
                      <td width="30">{{ $inscripcion['inscribio']}}</td>
                      @if($inscripcion['esbecado'] == 0)
                        <td width="10">No</td>
                      @else 
                        <td width="10">Si</td>
                      @endif
                      @if($inscripcion['estado'] == 1)
                        <td style="color : green;" width="10">Activo</td>
                      @elseif($inscripcion['estado'] == 2)
                        <td style="color : yellow;" width="10">De baja</td>
                      @elseif($inscripcion['estado'] == 3)
                        <td style="color : red;" width="10">Expulsado</td>
                      @elseif($inscripcion['estado'] == 4)
                        <td style="color : blue;" width="10">Cambio de grado</td>
                      @endif
                    </tr>
                 @endforeach
            </tbody>
      </table>
    </main>
    <footer>
     Reporte de inscripciones generado desde {{ Session::get('datosestablecimiento')['piepagina']}}   
    </footer>
  </body>
</html>