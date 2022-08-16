<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Reporte consolidado notas {{ Session::get('datosestablecimiento')['piepagina']}} </title>
    <link rel="stylesheet" href="assets/css/pdf/style.css" media="all" />
    <style type="text/css">
      table td{
        padding: 1px;
      }


      body {
        position: relative;
        width: 25cm;  
        height: 29.7cm; 
        margin: 0 auto; 
        color: #001028;
        background: #FFFFFF; 
        font-family: Arial, sans-serif; 
        font-size: 11px; 
        font-family: Arial;
      }


    </style>
  </head>
  <body>
    <header class="clearfix">
      <div id="logo">
        <img src="{{Session::get('datosestablecimiento')['logo']}}">
      </div>
      <h1>Reporte Consolidado  {{$nombrereporte}} {{ Session::get('datosestablecimiento')['piepagina']}}</h1>
      <div id="project">
        @include('layouts.reportes.encabezadosreporte')
      </div>
    </header>
    <main>
      <table id="tablaconsolidados">
        <thead>
          <tr>
           <td class="service"></td>
           <td class="desc" colspan="{{$columnamasgrande+2}}"><center><h2><i>Grado</i></h2></center></td>
          </tr>
        </thead>
        <tbody>
            @foreach($arrayconsolidados as $grado)
                <?php $totalcursosxgrado = count($grado['cursos']); ?>
                <tr>
                  <td class="service"></td>
                  <td class="desc" colspan="{{ $columnamasgrande+2 }}" style="background-color: #14adc4;"><h3><center>{{$grado['nombre']}}</center></h3></td>
                </tr>
                <tr>
                  <td></td>
                  <td><strong>Estudiante</strong></td>
                  @foreach($grado['cursos'] as $curso)
                  <td style="rotate(90deg)"><strong>{{$curso['curso']}}</strong></td>
                   @endforeach
                  <td><strong>Promedio</strong> </td>
                </tr>
                @foreach($grado['estudiantes'] as $estudiante)
                  <?php $sumatorianotas = 0; ?>
                  <tr>
                    <td></td>
                    <td>{{$estudiante['nombre']}}</td>
                    @foreach($estudiante['notas'] as $nota)
                      <?php
                          $nota = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? $nota['nota'] : round($nota['nota']));

                          $sumatorianotas += $nota;
                      ?>
                      <td style="color : {{ $nota <= 60 ? "#d26a5c" : "#46c37b" }}">{{$nota}}</td> 
                    @endforeach
                    <?php 
                      $promedio = $sumatorianotas/$totalcursosxgrado;

                      $promedio = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? $promedio : round($promedio));

                     ?>
                    
                    <td style="color : {{ $promedio <= 60 ? "#d26a5c" : "#46c37b" }}">{{$promedio}}</td>

                  </tr>
                @endforeach
            @endforeach
        </tbody>
      </table>
    </main>
    <footer>
     Reporte de consolidado generado desde {{ Session::get('datosestablecimiento')['piepagina']}}  
    </footer>
  </body>
</html>