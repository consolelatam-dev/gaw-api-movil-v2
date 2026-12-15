                <?php
                  $totalcursosxgrado = count($grado['cursos']);
                  $condecimales = Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE";
                ?>
      <table id="tablaconsolidados">
        <tbody>
                <tr>
                  <td class="service"></td>
                  <td class="desc" colspan="{{ $columnamasgrande+2 }}" style="background-color: #14adc4;"><h3><center>{{$grado['nombre']}}</center></h3></td>
                </tr>
                <tr>
                  <td></td>
                  <td><strong>Estudiante</strong></td>
                  @foreach($grado['cursos'] as $curso)
                  <td style="rotate(90deg)"><strong>{{$curso['curso']}}</strong></td>
                   @endforeach
                  <td><strong>Promedio</strong> </td>
                </tr>
                @foreach($grado['estudiantes'] as $estudiante)
                  <?php $sumatorianotas = 0; ?>
                  <tr>
                    <td></td>
                    <td>{{$estudiante['nombre']}}</td>
                    @foreach($estudiante['notas'] as $nota)
                      <?php
                          $nota = \App\Reportes\NotaDeReporte::mostrar($nota['nota'], $condecimales);

                          $sumatorianotas += $nota;
                      ?>
                      <td style="color: {{ \App\Reportes\NotaDeReporte::aprueba($nota) ? "#46c37b" : "#d26a5c" }}">{{$nota}}</td> 
                    @endforeach
                    <?php 
                      $promedio = $sumatorianotas/$totalcursosxgrado;

                      $promedio = \App\Reportes\NotaDeReporte::mostrar($promedio, $condecimales);

                     ?>
                    
                    <td style="color: {{ \App\Reportes\NotaDeReporte::aprueba($promedio) ? "#46c37b" : "#d26a5c" }}">{{$promedio}}</td>

                  </tr>
                @endforeach
        </tbody>
      </table>
