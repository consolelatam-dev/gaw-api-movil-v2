@if(!$esPrimera)
<pagebreak />
@endif
<table>
  <thead>
    <tr>
      <th class="service" width="9%">No.</th>
      <th class="desc" width="29%">Estudiante</th>
      <th width="27%">Grado</th>
      <th width="13%">Cajero</th>
      <th width="10%">Estado</th>
      <th width="12%">Fecha</th>
    </tr>
  </thead>
  <tbody>
    @foreach($recibos as $recibo)
    <tr class="recibos">
      <td class="service">{{ $recibo['recibo'] }}</td>
      <td class="desc">{{ $recibo['estudiante'] }}</td>
      <td>{{ $recibo['grado'] }}</td>
      <td>{{ $recibo['cajero'] }}</td>
      <td style="color: {{ $recibo['estado'] == 1 ? '#4BB277' : '#CF5F50' }};">{{ $recibo['estado'] == 1 ? 'ACTIVO' : 'ANULADO' }}</td>
      <td>{{ $recibo['fecha'] }}</td>
    </tr>
    @if(count($recibo['cargos']) > 0)
    <tr>
      <td></td>
      <td class="desc"><strong>Cargo</strong></td>
      <td><strong>Cantidad</strong></td>
      <td><strong>Monto</strong></td>
      <td><strong>Mora</strong></td>
      <td><strong>Subtotal</strong></td>
    </tr>
    @foreach($recibo['cargos'] as $cargo)
    <tr>
      <td></td>
      <td class="desc">{{ $cargo['cargo'] }}</td>
      <td>{{ $cargo['cantidad'] }}</td>
      <td>{{ $cargo['monto'] }}</td>
      <td>{{ $cargo['mora_aplicada'] ? $cargo['monto_mora'] : '' }}</td>
      <td>{{ $cargo['subtotal'] }}</td>
    </tr>
    @endforeach
    <tr>
      <td colspan="5">Total</td>
      <td style="border-top: 1px solid gray; color: {{ $recibo['estado'] == 1 ? '#4BB277' : '#CF5F50' }};">{{ $recibo['estado'] == 1 ? '' : '-' }}{{ $recibo['total'] }}</td>
    </tr>
    @endif
    @endforeach
  </tbody>
</table>
