                <?php $totalcursosxgrado = count($grado['cursos']); ?>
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
                          $nota = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? $nota['nota'] : round($nota['nota']));

                          $sumatorianotas += $nota;
                      ?>
                      <td style="color: {{ $nota <= 60 ? "#d26a5c" : "#46c37b" }}">{{$nota}}</td> 
                    @endforeach
                    <?php 
                      $promedio = $sumatorianotas/$totalcursosxgrado;

                      $promedio = (Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? $promedio : round($promedio));

                     ?>
                    
                    <td style="color: {{ $promedio <= 60 ? "#d26a5c" : "#46c37b" }}">{{$promedio}}</td>

                  </tr>
                @endforeach
        </tbody>
      </table>
