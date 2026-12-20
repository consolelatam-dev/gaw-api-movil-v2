@php
  $condecimales = Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE";
  $cursos = array_column($grado['cursos'], 'curso');
@endphp
<table class="lista">
  <thead>
    <tr><th class="seccion" colspan="{{ count($cursos) + 3 }}">{{ $grado['nombre'] }}</th></tr>
    <tr>
      <th width="3%">No.</th>
      <th width="{{ $medidas['estudiante'] }}%">Estudiante</th>
      @foreach($cursos as $i => $curso)
      <th class="curso" width="{{ $medidas['anchos'][$i] }}%" style="font-size: {{ $medidas['letra'] }}pt">{{ $curso }}</th>
      @endforeach
      <th class="curso" width="{{ end($medidas['anchos']) }}%" style="font-size: {{ $medidas['letra'] }}pt">Promedio</th>
    </tr>
  </thead>
  <tbody>
    @foreach($grado['estudiantes'] as $i => $estudiante)
    @php
      $notas = array_map(function ($nota) use ($condecimales) {
        return \App\Reportes\NotaDeReporte::mostrar($nota['nota'], $condecimales);
      }, $estudiante['notas']);
      $promedio = \App\Reportes\NotaDeReporte::mostrar(array_sum($notas) / max(1, count($cursos)), $condecimales);
    @endphp
    <tr class="{{ $i % 2 == 0 ? 'impar' : 'par' }}">
      <td class="gris">{{ $i + 1 }}</td>
      <td><b>{{ $estudiante['nombre'] }}</b></td>
      @foreach($notas as $nota)
      <td class="{{ \App\Reportes\NotaDeReporte::aprueba($nota) ? 'nota' : 'nota reprobada' }}">{{ $nota }}</td>
      @endforeach
      <td class="{{ \App\Reportes\NotaDeReporte::aprueba($promedio) ? 'nota' : 'nota reprobada' }}"><b>{{ $promedio }}</b></td>
    </tr>
    @endforeach
  </tbody>
</table>
