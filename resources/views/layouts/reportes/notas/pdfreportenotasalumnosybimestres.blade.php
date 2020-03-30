<?php 
  $colorprimario = Session::get('datosestablecimiento')['configuracionboletanota']['colorprimario'];
  $colorsecundario = Session::get('datosestablecimiento')['configuracionboletanota']['colorsecundario'];
  $colornotaperdio = Session::get('datosestablecimiento')['configuracionboletanota']['colornotaperdio'];
  $colornotagano = Session::get('datosestablecimiento')['configuracionboletanota']['colornotagano'];
 ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Reporte consolidado notas {{ Session::get('datosestablecimiento')['piepagina']}} </title>
    

    <style type="text/css">
      .page-break {
          page-break-after: always;
      }
      .textcenter{
        text-align: center;
      }
      header {
        padding: 10px 0;
        margin-bottom: 30px;
      }
      footer {
          color: #5D6975;
          width: 100%;
          height: 100px;
          position: absolute;
          bottom: 0;
          padding: 8px 0;
      }
      body {
        position: relative;
        width: 18cm;  
        height: 29.7cm; 
        margin: 0 auto; 
        color: #001028;
        background: #FFFFFF; 
        font-family: Arial, sans-serif; 
        font-size: 12px; 
        font-family: Arial;
      }
      #logo{
          float:  right;
          text-align: right;
          margin-bottom: 10px;
      }
      #logo img {
          width: 90px;
      }

      #leftnum{
        float: left;
        text-align: left;
        margin-bottom: 10px;
      }
      table{
        border-collapse: collapse;
        border-spacing: 0;
      }
      table td ,th{
        border: black 1px solid;
      }      
      .tablahead  td,th{
        padding: 5px;   
      }
      .colorprimario{
        background: {{ $colorprimario }};
      }
      .colorsecundario{
        background: {{ $colorsecundario }};
      }
      .colornotagano {
        color: {{$colornotagano}};
      }
      .colornotaperdio {
        color : {{$colornotaperdio}};
      }

      section{
        display: block;
        padding: 15px ; 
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
      <header>
        <div id="logo">
          <img src="{{Session::get('datosestablecimiento')['logo']}}">
        </div>
        <div id="leftnum">
          <table>
            <thead>
              <tr>
                <th style="width:60px;">{{$correlativoestudiante}}</th>
              </tr>
            </thead>
            <tbody>
              <tr  style="width:60px;">
                <td class="colorprimario">No.</td>
              </tr>
            </tbody>
          </table>
        </div>
        <h3 class="textcenter" style="font-family: serif;">{{ Session::get('datosestablecimiento')['establecimiento']}}</h3>
        <h5 class="textcenter" style="font-family: serif;">{{Session::get('datosestablecimiento')['direccion']}}</h5>
        <h5 class="textcenter" style="font-family: serif;">Tel: {{Session::get('datosestablecimiento')['telefono']}}</h5>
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
              </tr>
            </table>
          </div>
        </section>
        <section>
            <div  style="float:left;">
                <table height="200px;">
                  <thead>
                    <tr>
                      <td class="colorprimario" style="padding: 10px;" width="200px" >Grado</td>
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
                  <th rowspan="2" style="vertical-align: middle; text-align: center;" class="colorprimario">No.</th>
                  <th rowspan="2" style="vertical-align: middle; text-align: center;" class="colorprimario">Curso</th>
                  
                  <th colspan="{{ $cantidadingresonotas }}" style="vertical-align: middle; text-align: center;" class="colorsecundario">Bimestres</th>
                  
                  {{--  <th rowspan="2" style="vertical-align: middle; text-align: center;" class="colorprimario">Promedio</th>  --}}
                </tr>
                <tr>
                  @if($cantidadingresonotas == 1 || $cantidadingresonotas == 2 || $cantidadingresonotas == 3 || $cantidadingresonotas == 4)
                    <th style="text-align: center;" class="colorsecundario">I</th>
                  @endif
                  @if($cantidadingresonotas ==2  || $cantidadingresonotas == 3 || $cantidadingresonotas == 4)
                    <th style="text-align: center;" class="colorsecundario">II</th>
                  @endif
                  @if($cantidadingresonotas == 3 || $cantidadingresonotas == 4)
                   <th style="text-align: center;" class="colorsecundario">III</th>
                  @endif
                  @if($cantidadingresonotas == 4)
                    <th style="text-align: center;" class="colorsecundario">IV</th>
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
                      
                      $nota1 = (Session('usardecimalesenreportes')['es_decimal'] == 1 ? round($nota['nota1'],2) : round($nota['nota1']));
                      $nota2 = (Session('usardecimalesenreportes')['es_decimal'] == 1 ? round($nota['nota2'],2) : round($nota['nota2']));
                      $nota3 = (Session('usardecimalesenreportes')['es_decimal'] == 1 ? round($nota['nota3'],2) : round($nota['nota3']));
                      $nota4 = (Session('usardecimalesenreportes')['es_decimal'] == 1 ? round($nota['nota4'],2) : round($nota['nota4']));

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

                      if(Session('usardecimalesenreportes')['es_decimal'] == 0){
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
                      @if($cantidadingresonotas == 1 || $cantidadingresonotas == 2 || $cantidadingresonotas == 3 || $cantidadingresonotas == 4)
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
                      {{--  <td style="color : {{ ($promedio) < 60 ? "$colornotaperdio" : "$colornotagano" }}">{{$promedio}}</td>  --}}
                    </tr>
                @endforeach
                <?php
                    $prom1 = (Session('usardecimalesenreportes')['es_decimal'] == 1 ?  round(($sumatorianota1/$cantidadcursos),2) : round(($sumatorianota1/$cantidadcursos)));
                    $prom2 = (Session('usardecimalesenreportes')['es_decimal'] == 1 ?  round(($sumatorianota2/$cantidadcursos),2) : round(($sumatorianota2/$cantidadcursos)));
                    $prom3 = (Session('usardecimalesenreportes')['es_decimal'] == 1 ?  round(($sumatorianota3/$cantidadcursos),2) : round(($sumatorianota3/$cantidadcursos)));
                    $prom4 = (Session('usardecimalesenreportes')['es_decimal'] == 1 ?  round(($sumatorianota4/$cantidadcursos),2) : round(($sumatorianota4/$cantidadcursos)));

                    if($cantidadingresonotas >= 3){
                      $promediocuadrodehonor = ($prom1+$prom2+$prom3)/3;
                    }else{
                      $promediocuadrodehonor = ($prom1+$prom2)/2;
                    }

                    if(Session('usardecimalesenreportes')['es_decimal'] == 0){
                      $promediocuadrodehonor = round($promediocuadrodehonor);
                    }else{
                      $promediocuadrodehonor = round($promediocuadrodehonor,2);
                    }
                ?>
                {{--  <tr>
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
                </tr>  --}}
              </tbody>
            </table>
         </div>
        </section>
      </main>
      <footer>
         <section>
           {{--  <div style="width:6cm;text-align: center;">Promedio considerado : {{ $promediocuadrodehonor }} </div><br>  --}}
          <div style="float:left; color:black;">
            Observaciones: _______________________________________________________________________<br><br>
            ____________________________________________________________________________________<br><br>
            ____________________________________________________________________________________<br><br>
            ____________________________________________________________________________________<br><br>
          </div>
          <div style="float:right; color:black;">
            <p>Firma y sello</p>
          </div>
          <div style=" clear: right;"></div>
         </section> 
      </footer>
      <div class="page-break"></div>
    @endforeach
  </body>
</html>
