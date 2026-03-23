<?php 
  $colorprimario = Session::get('PARAMETROS')['CONFIGURACION_BOLETA_NOTA']['colorprimario'];
  $colorsecundario = Session::get('PARAMETROS')['CONFIGURACION_BOLETA_NOTA']['colorsecundario'];
  $colornotaperdio = Session::get('PARAMETROS')['CONFIGURACION_BOLETA_NOTA']['colornotaperdio'];
  $colornotagano = Session::get('PARAMETROS')['CONFIGURACION_BOLETA_NOTA']['colornotagano'];
 ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>{{ Session::get('PARAMETROS')['PIE_PAGINA']}} - BOLETA DE NOTAS </title>


  <style type="text/css">
    .page-break {
      page-break-after: always;
    }

    .textcenter {
      text-align: center;
    }

    header {
      padding: 5px 0;
      margin-bottom: 10px;
    }

    footer {
      color: #5D6975;
      width: 100%;
      height: 80px;
      position: absolute;
      bottom: 0;
      padding: 5px 0;
    }

    body {
      position: relative;
      width: 18cm;
      height: 27.9cm;
      margin: 0 auto;
      color: #001028;
      background: #FFFFFF;
      font-family: Arial, sans-serif;
      font-size: 11px;
      font-family: Arial;
      font-weight: bold;
    }

    #logo {
      float: right;
      text-align: right;
      margin-bottom: 10px;
    }

    #logo img {
      width: 90px;
    }

    #foto {
      float: left;
      margin-top: 60px;
      margin-left: -70px;
    }

    #foto img {
      width: 90px;
    }

    #leftnum {
      float: left;
      text-align: left;
      margin-bottom: 10px;
    }

    table {
      border-collapse: collapse;
      border-spacing: 0;
    }

    table td,
    th {
      border: black 1px solid;
    }

    .tablahead td,
    th {
      padding: 3px;
    }

    .colorprimario {
      background: {{$colorprimario}};
    }

    .colorsecundario {
      background: {{$colorsecundario}};
    }

    .colornotagano {
      color: {{$colornotagano}};
    }

    .colornotaperdio {
      color : {{$colornotaperdio}};
    }

    section {
      display: block;
      padding: 5px 15px;
    }
  </style>
</head>

<body>
  <?php $correlativoestudiante = 0;?>
  @foreach($arraynew as $estudiante)
  <?php $correlativoestudiante++; ?>
  <?php $noessemestral =  ($estudiante['grado']['es_semestral'] != 1 && ($estudiante['grado']['nivel'] !=9 && $estudiante['grado']['nivel'] !=10 ))  ?>

  <?php $cantidadingresonotas = ($estudiante['grado']['cantidad_ingreso_notas']); ?>

  <?php $promediocuadrodehonor = 0; ?>
  <?php
    $tienePromedio = (Session('PARAMETROS')['NOTAS_PROMEDIO'] === "TRUE");
    $tieneRecuperacion = (Session('PARAMETROS')['NOTAS_RECUPERACION'] === "TRUE");
    $tieneColumnasExtra = ($tienePromedio || $tieneRecuperacion);
  ?>
  <header>
    <div id="logo">
      <img src="{{Session::get('PARAMETROS')['LOGO']}}">
    </div>
    <div id="leftnum">
      <table>
        <thead>
          <tr>
            <th style="width:60px; text-align:center;">{{$correlativoestudiante}}</th>
          </tr>
        </thead>
        <tbody>
          <tr style="width:60px; text-align:center;">
            <td class="colorprimario">Número</td>
          </tr>
        </tbody>
      </table>
    </div>
    <div id="foto">
      <img src="{{$estudiante['foto']}}">
    </div>
    <div class="textcenter">
      <h2 style="font-family: serif;">{{Session::get('PARAMETROS')['ESTABLECIMIENTO']}}</h2>
      <h3 style="font-family: serif;">{{Session::get('PARAMETROS')['DIRECCION']}}</h3>
      <h3 style="font-family: serif;">{{Session::get('PARAMETROS')['TELEFONO']}}</h3>
    </div>
  </header>
  <main>
    <h2 class="textcenter">BOLETA DE CALIFICACIONES {{ date('Y')}}</h2>
    @if($estudiante['grado']['es_semestral'])
    <h2 class="textcenter">SEMESTRE {{$estudiante['grado']['semestre']}}</h2>
    @endif
    <section>
      <div>
        <table class="tablahead" width="100%">
          <tr>
            <td class="colorprimario">Estudiante</td>
            <td width="100%;">{{$estudiante['nombre']}}</td>
            <td class="colorprimario">Carnet</td>
            <td width="100%;">{{$estudiante['carnet']}}</td>
          </tr>
        </table>
      </div>
    </section>
    <section>
      <div style="float:left;">
        <table height="200px;">
          <thead>
            <tr>
              <td class="colorprimario" style="padding: 10px;" width="200px">Grado</td>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td style="padding:10px;">{{$estudiante['grado']['nombre']}}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
    <div style=" clear: left;"></div>
    <section>

      <div>
        <table width="100%;" class="tablahead">
          <thead>
            <tr>
              <th rowspan="2" style="vertical-align: middle; text-align: center; width: 40px;" class="colorprimario">No.</th>
              <th rowspan="2" style="vertical-align: middle; text-align: center;{{ $tieneColumnasExtra ? '' : ' width: 70%;' }}" class="colorprimario">Curso</th>

              <th colspan="{{ $cantidadingresonotas }}" style="vertical-align: middle; text-align: center;"
                class="colorsecundario">Bimestres</th>
              @if($tienePromedio)
              <th rowspan="2" style="vertical-align: middle; text-align: center; width: 60px;" class="colorprimario">Promedio</th>
              @endif
              @if($tieneRecuperacion)
               <th rowspan="2" style="vertical-align: middle; text-align: center; width: 80px;" class="colorprimario">Recuperación</th>
              @endif
            </tr>
            <tr>
              @if($cantidadingresonotas == 1 || $cantidadingresonotas == 2 || $cantidadingresonotas == 3 ||
              $cantidadingresonotas == 4)
              <th style="text-align: center; width: 35px;" class="colorsecundario">I</th>
              @endif
              @if($cantidadingresonotas ==2 || $cantidadingresonotas == 3 || $cantidadingresonotas == 4)
              <th style="text-align: center; width: 35px;" class="colorsecundario">II</th>
              @endif
              @if($cantidadingresonotas == 3 || $cantidadingresonotas == 4)
              <th style="text-align: center; width: 35px;" class="colorsecundario">III</th>
              @endif
              @if($cantidadingresonotas == 4)
              <th style="text-align: center; width: 35px;" class="colorsecundario">IV</th>
              @endif
            </tr>
          </thead>
          <tbody>
            <?php  $cont = 1;?>
            <?php 
                    $cantidadcursos = count($estudiante['notas']); 
                    $sumatorianota1 = 0;
                    $sumatorianota2 = 0;
                    $sumatorianota3 = 0;
                    $sumatorianota4 = 0;

                ?>
            @foreach($estudiante['notas'] as $nota)
            <?php  
                      
                      $nota1 = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? round($nota['nota1'],2) : round($nota['nota1']));
                      $nota2 = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? round($nota['nota2'],2) : round($nota['nota2']));
                      $nota3 = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? round($nota['nota3'],2) : round($nota['nota3']));
                      $nota4 = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? round($nota['nota4'],2) : round($nota['nota4']));
                      $recuperacion = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? round($nota['recuperacion'],2) : round($nota['recuperacion']));

                      switch ($cantidadingresonotas) {
                        case 1:
                          $promedio = ($nota1)/1;
                        break;
                        case 2:
                          $promedio = ($nota1 + $nota2) /2;
                        break;
                        case 3:
                          $promedio = ($nota1 + $nota2 + $nota3) /3;
                        break;
                        case 4:
                          $promedio = ($nota1 + $nota2 + $nota3 + $nota4)/4;
                        break;
                      }

                      if(Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "FALSE"){
                         $promedio =  round($promedio);
                      }else{
                        $promedio =  round($promedio,2);
                      }

                      $sumatorianota1 += $nota1;
                      $sumatorianota2 += $nota2;
                      $sumatorianota3 += $nota3;
                      $sumatorianota4 += $nota4;
                      
                  ?>
            <tr>
              <td>{{ $cont++ }}</td>
              <td>{{ $nota['curso']}}</td>
              @if($cantidadingresonotas == 1 || $cantidadingresonotas == 2 || $cantidadingresonotas == 3 ||
              $cantidadingresonotas == 4)
              <td style=" color : {{ ($nota1) < 60 ? "$colornotaperdio" : "$colornotagano" }}">{{$nota1}}</td>
              @endif
              @if($cantidadingresonotas == 2 || $cantidadingresonotas == 3 || $cantidadingresonotas == 4)
              <td style="color : {{ ($nota2) < 60 ? "$colornotaperdio" : "$colornotagano" }}">{{$nota2}}</td>
              @endif
              @if($cantidadingresonotas == 3 || $cantidadingresonotas == 4)
              <td style="color : {{ ($nota3) < 60 ? "$colornotaperdio" : "$colornotagano" }}">{{$nota3}}</td>

              @endif
              @if($cantidadingresonotas == 4)
              <td style="color : {{ ($nota4) < 60 ? "$colornotaperdio" : "$colornotagano" }}">{{$nota4}}</td>
              @endif

              @if(Session('PARAMETROS')['NOTAS_PROMEDIO'] === "TRUE")
              <td style="color : {{ ($promedio) < 60 ? "$colornotaperdio" : "$colornotagano" }}">{{$promedio}}
              </td>
              @endif

              @if(Session('PARAMETROS')['NOTAS_RECUPERACION'] === "TRUE")
              <td style="color : {{ ($recuperacion) < 60 ? "$colornotaperdio" : "$colornotagano" }}">{{$recuperacion}}
              </td>
              @endif
            </tr>
            @endforeach
            <?php
                    $prom1 = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ?  round(($sumatorianota1/$cantidadcursos),2) : round(($sumatorianota1/$cantidadcursos)));
                    $prom2 = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ?  round(($sumatorianota2/$cantidadcursos),2) : round(($sumatorianota2/$cantidadcursos)));
                    $prom3 = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ?  round(($sumatorianota3/$cantidadcursos),2) : round(($sumatorianota3/$cantidadcursos)));
                    $prom4 = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ?  round(($sumatorianota4/$cantidadcursos),2) : round(($sumatorianota4/$cantidadcursos)));

                    if($cantidadingresonotas >= 3){
                      $promediocuadrodehonor = ($prom1+$prom2+$prom3)/3;
                    }else{
                      $promediocuadrodehonor = ($prom1+$prom2)/2;
                    }

                    if(Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "FALSE"){
                      $promediocuadrodehonor = round($promediocuadrodehonor);
                    }else{
                      $promediocuadrodehonor = round($promediocuadrodehonor,2);
                    }
                ?>
              @if(Session('PARAMETROS')['NOTAS_PROMEDIO'] === "TRUE")
              <tr>
                   <td colspan="2" style="text-align:center;">Promedio</td>
                    @if($cantidadingresonotas == 1 || $cantidadingresonotas == 2 || $cantidadingresonotas == 3 || $cantidadingresonotas == 4)
                      <td style="color : {{ ($prom1) < 60 ? "$colornotaperdio" : "$colornotagano" }}">{{$prom1}}</td>
            @endif
            @if($cantidadingresonotas == 2 || $cantidadingresonotas == 3 || $cantidadingresonotas == 4)
            <td style="color : {{ ($prom2) < 60 ? "$colornotaperdio" : "$colornotagano" }}">{{$prom2}}</td>
            @endif
            @if($cantidadingresonotas == 3 || $cantidadingresonotas == 4)
            <td style="color : {{ ($prom3) < 60 ? "$colornotaperdio" : "$colornotagano" }}">{{$prom3}}</td>
            @endif
            @if($cantidadingresonotas == 4)
            <td style="color : {{ ($prom4) < 60 ? "$colornotaperdio" : "$colornotagano" }}">{{$prom4}}</td>
            @endif
            <td></td>
            <td></td>
            </tr>
            @endif
          </tbody>
        </table>
      </div>
    </section>
    @if(isset($estudiante['notas_especiales']) && count($estudiante['notas_especiales']) > 0)
      <div style="padding: 5px 15px;">
        <table width="100%;" class="tablahead">
          <thead>
            <tr>
              <th rowspan="2" style="vertical-align: middle; text-align: center; width: 40px;" class="colorprimario">No.</th>
              <th rowspan="2" style="vertical-align: middle; text-align: center;{{ $tieneColumnasExtra ? '' : ' width: 70%;' }}" class="colorprimario">Curso</th>
              <th colspan="4" style="vertical-align: middle; text-align: center;" class="colorsecundario">Fases</th>
            </tr>
            <tr>
              <th style="text-align: center; width: 35px;" class="colorsecundario">I</th>
              <th style="text-align: center; width: 35px;" class="colorsecundario">II</th>
              <th style="text-align: center; width: 35px;" class="colorsecundario">III</th>
              <th style="text-align: center; width: 35px;" class="colorsecundario">IV</th>
            </tr>
          </thead>
          <tbody>
            <?php $contEsp = 1; ?>
            @foreach($estudiante['notas_especiales'] as $notaEsp)
            <?php
              $ne1 = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? round($notaEsp['nota1'],2) : round($notaEsp['nota1']));
              $ne2 = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? round($notaEsp['nota2'],2) : round($notaEsp['nota2']));
              $ne3 = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? round($notaEsp['nota3'],2) : round($notaEsp['nota3']));
              $ne4 = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? round($notaEsp['nota4'],2) : round($notaEsp['nota4']));
            ?>
            <tr>
              <td style="text-align: center;">{{ $contEsp++ }}</td>
              <td>{{ $notaEsp['curso'] }}</td>
              <td style="text-align: center; color: {{ $ne1 < 60 ? $colornotaperdio : $colornotagano }}">{{ $ne1 }}</td>
              <td style="text-align: center; color: {{ $ne2 < 60 ? $colornotaperdio : $colornotagano }}">{{ $ne2 }}</td>
              <td style="text-align: center; color: {{ $ne3 < 60 ? $colornotaperdio : $colornotagano }}">{{ $ne3 }}</td>
              <td style="text-align: center; color: {{ $ne4 < 60 ? $colornotaperdio : $colornotagano }}">{{ $ne4 }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </main>
  <footer>
    <div style="padding: 0 15px;">
      <div style="color:black; margin-bottom: 5px;">
        Permisos:_____  Inasistencias:_____  Faltas:_____
      </div>
      @if(Session('PARAMETROS')['NOTAS_PROMEDIO'] === "TRUE")
       <div style="width:6cm;text-align: center;">Promedio considerado : {{ $promediocuadrodehonor }}</div>
      @endif
      @if(Session('PARAMETROS')['NOTAS_OBSERVACIONES'] === "TRUE")
      <div style="color:black; margin-top: 3px;">
        Observaciones: _______________________________________________________________________<br>
        ____________________________________________________________________________________<br>
        ____________________________________________________________________________________<br>
      </div>
      @endif
      @if(Session('PARAMETROS')['NOTAS_FIRMA_SELLO'] === "TRUE")
      <div style="float:right; color:black;">
        <p style="margin: 3px 0;">Firma y sello</p>
      </div>
      @endif
      <div style="clear: right;"></div>
    </div>
  </footer>
  @if(!$loop->last)
  <div class="page-break"></div>
  @endif
  @endforeach
</body>

</html>