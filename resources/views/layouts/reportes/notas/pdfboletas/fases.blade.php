<table class="{{ $boleta->tieneMuchosCursos() ? 'cuadro-compacto' : 'cuadro' }}">
  <thead>
    <tr>
      <th rowspan="2" width="7%" class="colorprimario">No.</th>
      <th rowspan="2" class="colorprimario">Curso</th>
      <th colspan="4" class="colorsecundario">Fases</th>
    </tr>
    <tr>
      @foreach(\App\Reportes\BoletaDeNotas::NUMEROS as $fase)
      <th width="11.25%" class="colorsecundario">{{ $fase }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach($boleta->fases() as $i => $curso)
    <tr>
      <td class="centro">{{ $i + 1 }}</td>
      <td>{{ $curso['curso'] }}</td>
      @each('layouts.reportes.notas.pdfboletas.nota', $curso['notas'], 'nota')
    </tr>
    @endforeach
  </tbody>
</table>
