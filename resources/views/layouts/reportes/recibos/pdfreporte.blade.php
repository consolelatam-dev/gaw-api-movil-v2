<?php
  $moneda = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Reporte recibos {{ date('d - m - Y')}} </title>
    <link rel="stylesheet" href="assets/css/pdf/style.css" media="all" />
  </head>
  <body>
    <header class="clearfix">
      <div id="logo">
        <img src="{{Session::get('datosestablecimiento')['logo']}}">
      </div>
      <h1>Reporte de recibos {{ Session::get('datosestablecimiento')['piepagina']}} </h1>
      <div id="project">
        @include('layouts.reportes.encabezadosreporte')
        <div><span>Fecha</span>{{ date('d - m - Y')}}</div>
      </div>
    </header>
    <main>
      <table>
        <thead>
          <tr>
           <th class="service"><h2><i>No.</i></h2></th>
           <th class="desc"><h2><i>Estudiante</i></h2></th>
           <th><h2><i>Grado</i></h2></th>
           <th><h2><i>Cajero</i></h2></th>
           <th><h2><i>Estado</i></h2></th>
           <th><h2><i>Fecha</i></h2></th>
          </tr>
        </thead>
        <tbody>
             <?php $total = 0; ?>
            @foreach($recibos as $recibo)
               <tr class="recibos">
                  <td class="service">{{$recibo['norecibo']}}</td>
                  <td class="desc">{{$recibo['estudiante']}}</td>
                  <td>{{$recibo['grado']}}</td>
                  <td>{{$recibo['cajero']}}</td>
                  <td style='color: {{ $recibo["estado"] == 1 ? "#4BB277" : "#CF5F50" }} '>{{$recibo['estado'] == 1 ? "ACTIVO" : "ANULADO"}}</td>
                  <td>{{$recibo['fecha']}}</td>
               </tr>
               @if(count($recibo['cargos']) > 0 )
                  <tr>
                     <td><strong></strong></td>
                     <td class="desc"><strong>Cargo</strong></td>
                     <td><strong>Cantidad</strong></td>
                     <td><strong>Monto</strong></td>
                     <td><strong>Subtotal</strong></td>
                  </tr>
                  <?php $sumasubtotal = 0; ?>
                  @foreach($recibo['cargos'] as $cargo)
                     <?php
                        $sumasubtotal +=  $subtotal = ($cargo['cantidad'] * $cargo['monto'])
                      ?>
                     <tr>
                           <td></td>
                           <td class="desc">{{ $cargo['cargo']}}</td>
                           <td>{{ $cargo['cantidad']}}</td>
                           <td>{{$moneda->formatCurrency($cargo['monto'], 'GTQ')}}</td>
                           <td>{{ $moneda->formatCurrency($subtotal, 'GTQ') }}</td>
                     </tr>
                  @endforeach
                  <tr>
                    <td colspan="3"></td>
                    <td>Total</td>
                    <td style="border-top:1px solid gray; color: {{ $recibo['estado'] == 1 ? '#4BB277' : '#CF5F50' }};'">{{ $recibo["estado"] ==  1 ?  $moneda->formatCurrency($sumasubtotal, 'GTQ') :  "-".$moneda->formatCurrency($sumasubtotal, 'GTQ') }}</td>
                  </tr>
                  <?php 
                      if($recibo["estado"] == 1)
                            $total += $sumasubtotal;
                   ?>
               @endif
            @endforeach
            <tr>
              <td colspan="4" class="grand total">TOTAL</td>
              <td class="grand total">{{ $moneda->formatCurrency($total, 'GTQ') }}</td>
            </tr>
        </tbody>
      </table>
    </main>
    <footer>
     Reporte de recibos generado desde {{ Session::get('datosestablecimiento')['piepagina']}} 
    </footer>
  </body>
</html>