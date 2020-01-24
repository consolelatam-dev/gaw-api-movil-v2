<style type="text/css">
      table, th, td {
          border: 1px solid #000;
      }
</style>
<table>
	<thead>
            <tr>
                  <th width="10"><h2><i>No.</i></h2></th>
                  <th width="40"><h2><i>Estudiante</i></h2></th>
                  <th width="40"><h2><i>Grado</i></h2></th>
                  <th width="40"><h2><i>Cajero</i></h2></th>
                  <th width="40"><h2><i>Estado</i></h2></th>
                  <th width="30"><h2><i>Fecha</i></h2></th>
            </tr>
	</thead>
      <tbody>
            @foreach($records['receipts'] as $receipt)
               <tr> 
                  <td width="10" style="background-color: #d9edf7;"><h3><strong>{{ $receipt['recibo'] }}</strong></h3></td>
                  <td width="40" style="background-color: #d9edf7;"><h3><strong>{{ $receipt['estudiante'] }}</strong></h3></td>
                  <td width="40" style="background-color: #d9edf7;"><h3><strong>{{ $receipt['grado'] }}</strong></h3></td>
                  <td width="40" style="background-color: #d9edf7;"><h3><strong>{{ $receipt['cajero'] }}</strong></h3></td>
                  <td width="40" style="background-color: #d9edf7; color:{{ $receipt['estado'] == 1 ? '#4BB277' : '#CF5F50' }}"><h3><strong>{{ $receipt['estado'] == 1 ? "ACTIVO" : "ANULADO"}}</strong></h3></td>
                  <td width="30" style="background-color: #d9edf7;"><h3><strong>{{ $receipt['fecha'] }} </strong></h3></td>
               </tr>
               @if(count($receipt['cargos']) > 0 )
                  <tr>
                     <th width="10"><strong></strong></th>
                     <th width="40"><strong>Cargo</strong></th>
                     <th width="40"><strong>Cantidad</strong></th>
                     <th width="40"><strong>Monto</strong></th>
                     <th width="40"><strong>Mora</strong></th>
                     <th width="30"><strong>Subtotal</strong></th>
                  </tr>
                  @foreach($receipt['cargos'] as $cargo)
                     <tr>
                           <td width="10"></td>
                           <td width="40">{{ $cargo['cargo']}}</td>
                           <td width="40" style="text-align:left">{{ $cargo['cantidad']}}</td>
                           <td width="40">{{ $cargo['monto'] }}</td>
                           <td width="40">{{ $cargo['mora_aplicada'] ? $cargo['monto_mora'] : '' }}</td>
                           <td width="30">{{ $cargo['subtotal'] }}</td>
                     </tr>
                  @endforeach
                     <tr>
                       <td colspan="5" style="text-align:right">Total</td>
                       <td style="border-top:1px solid gray; color:{{ $receipt['estado'] == 1 ? '#4BB277' : '#CF5F50' }}">{{ $receipt['estado'] ==  1 ?  $receipt['total']  : "-".$receipt['total']  }}</td>
                     </tr>
               @endif
            @endforeach
            <tr>
              <td colspan="5" height="20" style="background-color: #d9edf7; text-align:right"><h2>TOTAL</h2></td>
              <td height="20" style="background-color: #d9edf7;"><h2>{{ $records['total']  }}</h2></td>
            </tr>
      </tbody>
</table>