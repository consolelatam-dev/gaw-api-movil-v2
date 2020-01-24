<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>cobros-report-{{ date('d-m-Y')}} </title>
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
        <div><span>Fecha</span>{{ $records['date_request'] }}</div>
        <div><span>Generado por</span>{{ $records['user_request'] }}</div>
        <div><span>Cobros</span>{{ $records['count_receipt'] }}</div>
        <div><span>Total</span><h2>{{ $records['total'] }}</h2></div>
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
            @foreach($records['receipts'] as $receipt)
               <tr class="recibos">
                  <td class="service">{{$receipt['recibo']}}</td>
                  <td class="desc">{{$receipt['estudiante']}}</td>
                  <td>{{$receipt['grado']}}</td>
                  <td>{{$receipt['cajero']}}</td>
                  <td style='color: {{ $receipt["estado"] == 1 ? "#4BB277" : "#CF5F50" }} '>{{$receipt['estado'] == 1 ? "ACTIVO" : "ANULADO"}}</td>
                  <td>{{$receipt['fecha']}}</td>
               </tr>
               @if(count($receipt['cargos']) > 0 )
                  <tr>
                     <td><strong></strong></td>
                     <td class="desc"><strong>Cargo</strong></td>
                     <td><strong>Cantidad</strong></td>
                     <td><strong>Monto</strong></td>
                     <td><strong>Mora</strong></td>
                     <td><strong>Subtotal</strong></td>
                  </tr>
                  @foreach($receipt['cargos'] as $cargo)
                     <tr>
                           <td></td>
                           <td class="desc">{{ $cargo['cargo'] }}</td>
                           <td>{{ $cargo['cantidad'] }}</td>
                           <td>{{ $cargo['monto'] }}</td>
                           <td>{{ $cargo['mora_aplicada'] ? $cargo['monto_mora'] : "" }}</td>
                           <td>{{ $cargo['subtotal'] }}</td>
                     </tr>
                  @endforeach
                  <tr>
                    <td colspan="5">Total</td>
                    <td style="border-top:1px solid gray; color: {{ $receipt['estado'] == 1 ? '#4BB277' : '#CF5F50' }};'">{{ $receipt["estado"] ==  1 ?   $receipt['total'] :  "-". $receipt['total'] }}</td>
                  </tr>
               @endif
            @endforeach
            <tr>
              <td colspan="5" class="grand total">TOTAL</td>
              <td class="grand total">{{ $records['total']}}</td>
            </tr>
        </tbody>
      </table>
    </main>
    <footer>
     Reporte de recibos generado desde {{ Session::get('datosestablecimiento')['piepagina']}} 
    </footer>
  </body>
</html>