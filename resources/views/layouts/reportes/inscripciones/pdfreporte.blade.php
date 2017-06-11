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
               <th><h2><i>No.</i></h2></th>
               <th><h2><i>Estudiante</i></h2></th>
               <th><h2><i>Encargado</i></h2></th>
               <th><h2><i>Grado</i></h2></th>
               <th><h2><i>Inscribio</i></h2></th>
               <th><h2><i>Es becado</i></h2></th>
               <th><h2><i>Estado</i></h2></th>
          </tr>
        </thead>
            <tbody>
                  <?php $total = 1; ?>
                 @foreach($inscripciones as $inscripcion)
                    <tr>
                      <td>{{ $total++}}</td>
                      <td>{{ $inscripcion['estudiante']}}</td>
                      <td>{{ $inscripcion['encargado']}}</td>
                      <td>{{ $inscripcion['grado']}}</td>
                      <td>{{ $inscripcion['inscribio']}}</td>
                      @if($inscripcion['esbecado'] == 0)
                        <td>No</td>
                      @else 
                        <td>Si</td>
                      @endif
                      @if($inscripcion['estado'] == 1)
                        <td style="color : green;">Activo</td>
                      @elseif($inscripcion['estado'] == 2)
                        <td style="color : yellow;">De baja</td>
                      @elseif($inscripcion['estado'] == 3)
                        <td style="color : red;">Expulsado</td>
                      @elseif($inscripcion['estado'] == 4)
                        <td style="color : blue;">Cambio de grado</td>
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