<table class="{{ $boleta->tieneMuchosCursos() ? 'cuadro-compacto' : 'cuadro' }}">
  <thead>
    <tr>
      <th rowspan="2" width="7%" class="colorprimario">No.</th>
      <th rowspan="2" class="colorprimario">Curso</th>
      <th colspan="{{ count($boleta->bimestres()) }}" class="colorsecundario">Bimestres</th>
      @if($conPromedio)
      <th rowspan="2" width="13%" class="colorprimario">Promedio</th>
      @endif
      @if($conRecuperacion)
      <th rowspan="2" width="15%" class="colorprimario">Recuperación</th>
      @endif
    </tr>
    <tr>
      @foreach($boleta->bimestres() as $bimestre)
      <th width="8%" class="colorsecundario">{{ $bimestre }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach($boleta->cursos() as $i => $curso)
    <tr>
      <td class="centro">{{ $i + 1 }}</td>
      <td>{{ $curso['curso'] }}</td>
      @each('layouts.reportes.notas.pdfboletas.nota', $curso['notas'], 'nota')
      @if($conPromedio)
      @include('layouts.reportes.notas.pdfboletas.nota', ['nota' => $curso['promedio']])
      @endif
      @if($conRecuperacion)
      @include('layouts.reportes.notas.pdfboletas.nota', ['nota' => $curso['recuperacion']])
      @endif
    </tr>
    @endforeach
    @if($conPromedio)
    <tr>
      <td colspan="2" class="centro">Promedio</td>
      @each('layouts.reportes.notas.pdfboletas.nota', $boleta->promediosPorBimestre(), 'nota')
      <td></td>
      @if($conRecuperacion)
      <td></td>
      @endif
    </tr>
    @endif
  </tbody>
</table>
