@php
  $cargos = array_map(function ($cargo) {
      $renglones = explode("\n", wordwrap($cargo['cargo_completo'], 29, "\n"));
      return $cargo + ['nombre' => implode('<br>', array_map('e', $renglones)), 'relleno' => str_repeat('&nbsp;<br>', count($renglones) - 1)];
  }, $recibo['cargos']);
  $activo = $recibo['estado'] == 1;
@endphp
<tr class="{{ $esPar ? 'par' : 'impar' }}">
  <td class="col-recibo"><b>{{ $recibo['recibo'] }}</b><br><span class="gris">{{ $recibo['fecha'] }}</span></td>
  <td class="col-estudiante"><b>{{ $recibo['estudiante'] }}</b><br><span class="gris">{{ $recibo['grado'] }}</span></td>
  <td class="col-cargo renglones">@foreach($cargos as $cargo){!! $cargo['nombre'] !!}<br>@endforeach @if($cargos)<b>Total</b>@endif</td>
  <td class="col-cantidad renglones derecha">@foreach($cargos as $cargo){{ $cargo['cantidad'] }}<br>{!! $cargo['relleno'] !!}@endforeach</td>
  <td class="col-monto renglones derecha">@foreach($cargos as $cargo){{ $cargo['monto'] }}<br>{!! $cargo['relleno'] !!}@endforeach</td>
  <td class="col-mora renglones derecha">@foreach($cargos as $cargo)@if($cargo['mora_aplicada']){{ $cargo['monto_mora'] }}@else&nbsp;@endif<br>{!! $cargo['relleno'] !!}@endforeach</td>
  <td class="col-subtotal renglones derecha">@foreach($cargos as $cargo){{ $cargo['subtotal'] }}<br>{!! $cargo['relleno'] !!}@endforeach @if($cargos)<span class="{{ $activo ? 'activo' : 'anulado' }}">{{ $activo ? '' : '-' }}{{ $recibo['total'] }}</span>@endif</td>
  <td class="col-estado derecha"><span class="{{ $activo ? 'activo' : 'anulado' }}">{{ $activo ? 'ACTIVO' : 'ANULADO' }}</span><br><span class="gris">{{ $recibo['cajero'] }}</span></td>
</tr>
