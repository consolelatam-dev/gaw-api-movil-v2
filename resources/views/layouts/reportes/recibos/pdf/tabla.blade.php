<table class="lista"@if(isset($total)) style="page-break-inside: avoid"@endif>
  @foreach($recibos as $recibo)
  @include('layouts.reportes.recibos.pdf.recibo', ['esPar' => ($inicio + $loop->index) % 2 == 1])
  @endforeach
  @if(isset($total))
  <tr class="total">
    <td colspan="5">TOTAL</td>
    <td colspan="3" class="derecha">{{ $total }}</td>
  </tr>
  @endif
</table>
