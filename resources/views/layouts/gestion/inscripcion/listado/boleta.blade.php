<div class="tab-pane" id="boleta-notas">
    <div class="block block-bordered" id="Block-ficha-notas">
        <div class="block-header bg-flat-light">
            <h2 class="block-title text-center text-white">Notas</h2>
        </div>
        <div class="block-content">
              <div class="block">
                <div class="block-header">
                    <ul class="block-options">
                        <li>
                            <button type="button" id="btn-print-report-card-student" title="Imprimir boleta de calificaciones"><i class="si si-printer"></i> Imprimir</button>
                        </li>
                    </ul>
                </div>
                <div class="block-content block-content-narrow" id="report-card-student">
                      <div id="header">
                        <div id="logo" style="float: right;">
                          <img src="{{Session::get('PARAMETROS')['LOGO']}}" width="75px" data-parametro-src="LOGO">
                        </div>
                        <h1 class="text-center" style="font-family: serif;" data-parametro="ESTABLECIMIENTO">{{Session::get('PARAMETROS')['ESTABLECIMIENTO']}}</h1>
                      </div>
                      <div id="main"  style="font-weight: bold;">
                          <br><br><br>
                        <h2 class="text-center">Boleta de calificaciones </h2>
                        <section>
                          <div>
                            <table class="tablahead tablenota" width="100%">
                              <tr>
                                <td class="colorprimario">Estudiante</td>
                                <td width="100%;" id="estudiante-boleta-nota-nombre">Estudiante</td>
                              </tr>
                            </table>
                          </div>
                        </section>
                        <section>
                            <div  style="float:left;">
                                <table  class="tablenota">
                                  <thead>
                                    <tr>
                                      <td class="colorprimario" style="padding: 10px;" width="200px" >Grado</td>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td style="padding:10px;" id="estudiante-boleta-nota-grado">Posición nombre grado</td>
                                    </tr>
                                  </tbody>
                                </table>
                            </div>
                        </section>
                        <div style=" clear: left;"></div>
                            <section>
                                 <div id="estudiante-boleta-nota-tabla">

                                 </div>
                            </section>
                        </div>
                      <div id="footer">
                               <div style="width:6cm;text-align: center;">Promedio considerado: <span id="contenido-promediocuadrodehonor"></span></div><br>
                             <section>
                                 <div style="float:right;">
                                    <p>Firma y sello</p>
                                 </div>
                                <div style=" clear: right;"></div>
                             </section>
                      </div>
                </div>
            </div>
        </div>
    </div>
</div>