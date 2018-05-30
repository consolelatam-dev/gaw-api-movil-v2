<?php
$moneda = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);
?>

<style type="text/css">
      table, th, td {
          border: 1px solid #000;
          
      }
</style>
<table>
	<thead>
            <tr>
                  <td width="10"><h2><i>No.</i></h2></td>
                  <td width="40"><h2><i>Estudiante</i></h2></td>
                  <td width="40"><h2><i>Grado</i></h2></td>
                  <td width="40"><h2><i>Cajero</i></h2></td>
                  <td width="40"><h2><i>Estado</i></h2></td>
                  <td width="20"><h2><i>Fecha</i></h2></th>
            </tr>
	</thead>
      <tbody>
            <?php $total = 0; ?>
            @foreach($recibos as $recibo)
               <tr style="background-color: #d9edf7;"> <!-- style="background-color: #70b9eb;"-->
                  <td width="10"><h3><strong>{{$recibo['norecibo']}}</strong></h3></td>
                  <td width="40"><h3><strong>{{$recibo['estudiante']}}</strong></h3></td>
                  <td width="40"><h3><strong>{{$recibo['grado']}}</strong></h3></td>
                  <td width="40"><h3><strong>{{$recibo['cajero']}}</strong></h3></td>
                  <td width="40" style='color:{{ $recibo["estado"] == 1 ? "#4BB277" : "#CF5F50" }}'><h3><strong>{{$recibo['estado'] == 1 ? "ACTIVO" : "ANULADO"}}</strong></h3></td>
                  <td width="20"><h3><strong>{{$recibo['fecha']}} </strong></h3></td>
               </tr>
               @if(count($recibo['cargos']) > 0 )
                  <tr>
                     <td width="10"><strong></strong></td>
                     <td width="10"><strong></strong></td>
                     <td width="40"><strong>Cargo</strong></td>
                     <td width="40"><strong>Cantidad</strong></td>
                     <td width="40"><strong>Monto</strong></td>
                     <td width="20"><strong>Subtotal</strong></td>
                  </tr>
                  <?php $sumasubtotal = 0; ?>
                  @foreach($recibo['cargos'] as $cargo)
                     <?php
                        $sumasubtotal +=  $subtotal = ($cargo['cantidad'] * $cargo['monto'])
                        
                      ?>
                     <tr>
                           <td width="10"></td>
                           <td width="10"></td>
                           <td width="40">{{ $cargo['cargo']}}</td>
                           <td width="40" style="text-align:left">{{ $cargo['cantidad']}}</td>
                           <td width="40">{{ $moneda->formatCurrency($cargo['monto'], 'GTQ') }}</td>
                           <td width="20">{{ $moneda->formatCurrency($subtotal, 'GTQ') }}</td>
                     </tr>
                  @endforeach
                     <tr>
                       <td colspan="4"></td>
                       <td>Total</td>
                       <td style="border-top:1px solid gray; color:{{ $recibo['estado'] == 1 ? '#4BB277' : '#CF5F50' }}">{{ $recibo['estado'] ==  1 ?  $moneda->formatCurrency($sumasubtotal, 'GTQ') : "-".$moneda->formatCurrency($sumasubtotal, 'GTQ') }}</td>
                     </tr>
                     <?php 
                        if($recibo["estado"] == 1)
                              $total += $sumasubtotal; 
                     ?>
               @endif
            @endforeach
            <tr style="background-color:#d9edf7;">
              <td colspan="5" height="20" style="text-align:right"><h2>TOTAL</h2></td>
              <td height="20"><h2>{{ $moneda->formatCurrency($total, 'GTQ') }}</h2></td>
            </tr>
      </tbody>
</table>