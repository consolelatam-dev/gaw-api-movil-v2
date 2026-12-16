<table class="colegio">
  <tr>
    <td width="13%">
      @if(!empty(Session::get('datosestablecimiento')['logo']))
      <img src="{{ Session::get('datosestablecimiento')['logo'] }}" width="62">
      @endif
    </td>
    <td width="50%">
      <div class="nombre">{{ Session::get('PARAMETROS')['ESTABLECIMIENTO'] }}</div>
      <div class="dato">{{ Session::get('PARAMETROS')['DIRECCION'] }} &nbsp;|&nbsp; Tel. {{ Session::get('PARAMETROS')['TELEFONO'] }}</div>
      <div class="dato">{{ Session::get('PARAMETROS')['CORREO'] }} &nbsp;|&nbsp; {{ Session::get('PARAMETROS')['PAGINA'] }}</div>
      <div class="dato">Director: {{ Session::get('PARAMETROS')['NOMBRE'] }}</div>
    </td>
    <td width="37%" class="titulo">{{ $titulo }}@if(!empty($subtitulo))<br><span class="subtitulo">{{ $subtitulo }}</span>@endif</td>
  </tr>
</table>
