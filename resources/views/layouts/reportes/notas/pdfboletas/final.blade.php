<div class="final">
  <table>
    <tr>
      <td>Permisos: ______ &nbsp;&nbsp; Inasistencias: ______ &nbsp;&nbsp; Faltas: ______</td>
      @if($conPromedio)
      <td class="derecha">Promedio considerado: {{ $boleta->promedioConsiderado() }}</td>
      @endif
    </tr>
  </table>
  @if($parametros['NOTAS_OBSERVACIONES'] === 'TRUE')
  <div style="margin-top: 3mm">Observaciones:</div>
  <div class="renglon"></div>
  <div class="renglon"></div>
  <div class="renglon"></div>
  <div class="renglon"></div>
  @endif
  @if($parametros['NOTAS_FIRMA_SELLO'] === 'TRUE')
  <div class="firma">Firma y sello</div>
  @endif
</div>
