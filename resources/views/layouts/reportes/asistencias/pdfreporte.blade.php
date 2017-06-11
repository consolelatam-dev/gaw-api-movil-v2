<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Reporte de asistencias {{ Session::get('datosestablecimiento')['piepagina']}}</title>
    <link rel="stylesheet" href="assets/css/pdf/style.css" media="all" />
  </head>
  <body>
    <header class="clearfix">
      <div id="logo">
        <img src="{{Session::get('datosestablecimiento')['logo']}}">
      </div>
      <h1>Reporte de asistencias {{ Session::get('datosestablecimiento')['piepagina']}}</h1>
      <div id="project">
        @include('layouts.reportes.encabezadosreporte')
        <div><span>Fecha</span>{{ date('d - m - Y')}}</div>
      </div>
    </header>
    <main>

      <table>
        <thead>
          <tr>
               <th><h2><i>No.</i></h2></th>
               <th><h2><i>Identificación</i></h2></th>
               <th><h2><i>Estudiante</i></h2></th>
               <th><h2><i>Grado</i></h2></th>
               <th><h2><i>Estado</i></h2></th>
               <th><h2><i>Fecha / Hora</i></h2></th>
          </tr>
        </thead>
            <tbody>
                  <?php $total = 1; ?>
                 @foreach($asistencias as $asistencia)
              <tr>
                <td>{{ $total++}}</td>
                <td>{{ $asistencia['carnet']}}</td>
                <td>{{ $asistencia['estudiante']}}</td>
                <td>{{ $asistencia['grado']}}</td>
                @if($asistencia['estado'] == 1)
                  <td style="color:green;">Asistio</td>
                @elseif($asistencia['estado'] == 2)
                  <td style="color:yellow;">Retirado</td>
                @elseif($asistencia['estado'] == 3)
                  <td style="color:red;">Otros</td>
                @endif
                <td>{{ $asistencia['fecha']}}</td>
                
              </tr>
              
                 @endforeach
            </tbody>
      </table>      
    </main>
    <footer>
     Reporte de asistencias generado desde {{ Session::get('datosestablecimiento')['piepagina']}}   
    </footer>
  </body>
</html>