<div class="modal fade" id="modal-editar-parametros" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Editar ajustes</h3>
                </div>
                <div class="block-content">
                    <div class="pb-10">
                        @if(Session('PARAMETROS')['ENCABEZADO_REPORTES'] === "TRUE")
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Encabezados en reportes</div>
                                <div class="font-s13 font-w400 text-muted">Los reportes, tendran encabezado del
                                    establecimiento.</div>
                            </div>
                            <div class="col-xs-4 text-right">
                                <label class="css-input switch switch-sm switch-primary push-10-t">
                                    <input type="checkbox" checked="" class="cambiarestadodelencabezado"><span></span>
                                </label>
                            </div>
                        </div>
                        @else
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Encabezados en reportes</div>
                                <div class="font-s13 font-w400 text-muted">Los reportes no tendrán encabezado del
                                    establecimiento.</div>
                            </div>
                            <div class="col-xs-4 text-right">
                                <label class="css-input switch switch-sm switch-primary push-10-t">
                                    <input type="checkbox" class="cambiarestadodelencabezado"><span></span>
                                </label>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="pb-10 pt-10">
                        @if(Session('PARAMETROS')['IMPRIMIR_RECIBO'] === "TRUE")
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Imprimir ticket</div>
                                <div class="font-s13 font-w400 text-muted">Se emite ticket.</div>
                            </div>
                            <div class="col-xs-4 text-right">
                                <label class="css-input switch switch-sm switch-primary push-10-t">
                                    <input type="checkbox" checked="" class="cambiarimpresion"><span></span>
                                </label>
                            </div>
                        </div>
                        @else
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Imprimir ticket</div>
                                <div class="font-s13 font-w400 text-muted">No se emite ticket.</div>
                            </div>
                            <div class="col-xs-4 text-right">
                                <label class="css-input switch switch-sm switch-primary push-10-t">
                                    <input type="checkbox" class="cambiarimpresion"><span></span>
                                </label>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="pb-10 pt-10">
                        @if(Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE")
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Decimales en reporte notas.</div>
                                <div class="font-s13 font-w400 text-muted">Los promedios seran con decimales</div>
                            </div>
                            <div class="col-xs-4 text-right">
                                <label class="css-input switch switch-sm switch-primary push-10-t">
                                    <input type="checkbox" checked="" class="botonescambiarsesiondecimales"><span></span>
                                </label>
                            </div>
                        </div>
                        @else
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Decimales en reporte notas.</div>
                                <div class="font-s13 font-w400 text-muted">Los promedios seran aproximados</div>
                            </div>
                            <div class="col-xs-4 text-right">
                                <label class="css-input switch switch-sm switch-primary push-10-t">
                                    <input type="checkbox" class="botonescambiarsesiondecimales"><span></span>
                                </label>
                            </div>
                        </div>
                        @endif
                    </div>
                    <!-- INICIO COLUMNA PROMEDIO -->
                    <div class="pb-10 pt-10">
                        @if(Session('PARAMETROS')['NOTAS_PROMEDIO'] === "TRUE")
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Columna promedio en reporte notas.</div>
                                <div class="font-s13 font-w400 text-muted">La columna promedio será visible en los reportes</div>
                            </div>
                            <div class="col-xs-4 text-right">
                                <label class="css-input switch switch-sm switch-primary push-10-t">
                                    <input type="checkbox" checked="" class="botoncambiarestadocolumnapromedio"><span></span>
                                </label>
                            </div>
                        </div>
                        @else
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Columna promedio en reporte notas.</div>
                                <div class="font-s13 font-w400 text-muted">La columna promedio estará oculta en los reportes</div>
                            </div>
                            <div class="col-xs-4 text-right">
                                <label class="css-input switch switch-sm switch-primary push-10-t">
                                    <input type="checkbox" class="botoncambiarestadocolumnapromedio"><span></span>
                                </label>
                            </div>
                        </div>
                        @endif
                    </div>
                    <!-- FIN COLUMNA PROMEDIO -->

                    <!-- INICIO COLUMNA RECUPERACION -->
                    <div class="pb-10 pt-10">
                        @if(Session('PARAMETROS')['NOTAS_RECUPERACION'] === "TRUE")
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Columna recuperación en reporte notas.</div>
                                <div class="font-s13 font-w400 text-muted">La columna recuperación será visible en los reportes</div>
                            </div>
                            <div class="col-xs-4 text-right">
                                <label class="css-input switch switch-sm switch-primary push-10-t">
                                    <input type="checkbox" checked="" class="botoncambiarestadocolumnarecuperacion"><span></span>
                                </label>
                            </div>
                        </div>
                        @else
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Columna recuperación en reporte notas.</div>
                                <div class="font-s13 font-w400 text-muted">La columna recuperación estará oculta en los reportes</div>
                            </div>
                            <div class="col-xs-4 text-right">
                                <label class="css-input switch switch-sm switch-primary push-10-t">
                                    <input type="checkbox" class="botoncambiarestadocolumnarecuperacion"><span></span>
                                </label>
                            </div>
                        </div>
                        @endif
                    </div>
                    <!-- FIN COLUMNA RECUPERACION -->

                    <!-- INICIO OBSERVACIONES EN NOTAS -->
                    <div class="pb-10 pt-10">
                        @if(Session('PARAMETROS')['NOTAS_OBSERVACIONES'] === "TRUE")
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Sección de observaciones en reporte notas.</div>
                                <div class="font-s13 font-w400 text-muted">La sección observaciones será visible en los reportes</div>
                            </div>
                            <div class="col-xs-4 text-right">
                                <label class="css-input switch switch-sm switch-primary push-10-t">
                                    <input type="checkbox" checked="" class="botoncambiarestadoseccionobservaciones"><span></span>
                                </label>
                            </div>
                        </div>
                        @else
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Sección de observaciones en reporte notas.</div>
                                <div class="font-s13 font-w400 text-muted">La sección observaciones estará oculta en los reportes</div>
                            </div>
                            <div class="col-xs-4 text-right">
                                <label class="css-input switch switch-sm switch-primary push-10-t">
                                    <input type="checkbox" class="botoncambiarestadoseccionobservaciones"><span></span>
                                </label>
                            </div>
                        </div>
                        @endif
                    </div>
                    <!-- FIN OBSERVACIONES EN NOTAS -->

                    <!-- INICIO FIRMA Y SELLO EN NOTAS -->
                    <div class="pb-10 pt-10">
                        @if(Session('PARAMETROS')['NOTAS_FIRMA_SELLO'] === "TRUE")
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Sección firma y sello en reporte notas.</div>
                                <div class="font-s13 font-w400 text-muted">La sección firma y sello será visible en los reportes</div>
                            </div>
                            <div class="col-xs-4 text-right">
                                <label class="css-input switch switch-sm switch-primary push-10-t">
                                    <input type="checkbox" checked="" class="botoncambiarestadoseccionfirmasello"><span></span>
                                </label>
                            </div>
                        </div>
                        @else
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Sección firma y sello en reporte notas.</div>
                                <div class="font-s13 font-w400 text-muted">La sección firma y sello estará oculta en los reportes</div>
                            </div>
                            <div class="col-xs-4 text-right">
                                <label class="css-input switch switch-sm switch-primary push-10-t">
                                    <input type="checkbox" class="botoncambiarestadoseccionfirmasello"><span></span>
                                </label>
                            </div>
                        </div>
                        @endif
                    </div>
                    <!-- FIN FIRMA Y SELLO EN NOTAS -->

                    <!-- INICIO FORMATO SOLVENCIA -->
                    <div class="pb-10 pt-10">
                        @php $formatoSolvencia = strtoupper(Session('PARAMETROS')['FORMATO_SOLVENCIA'] ?? 'INDIVIDUAL'); @endphp
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Formato de solvencia.</div>
                                <div class="font-s13 font-w400 text-muted">Tamaño y cantidad de solvencias por hoja.</div>
                            </div>
                            <div class="col-xs-4">
                                <select class="form-control input-sm cambiarformatosolvencia">
                                    <option value="INDIVIDUAL" {{ $formatoSolvencia === 'INDIVIDUAL' ? 'selected' : '' }}>Individual (1 por hoja)</option>
                                    <option value="MULTIPLE" {{ $formatoSolvencia === 'MULTIPLE' ? 'selected' : '' }}>Múltiple (3 por hoja)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- FIN FORMATO SOLVENCIA -->

                    <!-- INICIO COLORES BOLETA NOTAS -->
                    @php $coloresBoleta = Session('PARAMETROS')['CONFIGURACION_BOLETA_NOTA'] ?? []; @endphp
                    <div class="pb-10 pt-10">
                        <div class="font-s13 font-w600 push-5">Colores de boleta de notas</div>
                        <div class="row push-5">
                            <div class="col-xs-6">
                                <label class="font-s12 text-muted">Color primario</label>
                                <div class="input-group js-colorpicker-boleta">
                                    <input type="text" class="form-control input-sm color-boleta-input" data-color="colorprimario" value="{{ $coloresBoleta['colorprimario'] ?? '#000000' }}">
                                    <span class="input-group-addon"><i style="background: {{ $coloresBoleta['colorprimario'] ?? '#000000' }};"></i></span>
                                </div>
                            </div>
                            <div class="col-xs-6">
                                <label class="font-s12 text-muted">Color secundario</label>
                                <div class="input-group js-colorpicker-boleta">
                                    <input type="text" class="form-control input-sm color-boleta-input" data-color="colorsecundario" value="{{ $coloresBoleta['colorsecundario'] ?? '#000000' }}">
                                    <span class="input-group-addon"><i style="background: {{ $coloresBoleta['colorsecundario'] ?? '#000000' }};"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="row push-5">
                            <div class="col-xs-6">
                                <label class="font-s12 text-muted">Color nota aprobada</label>
                                <div class="input-group js-colorpicker-boleta">
                                    <input type="text" class="form-control input-sm color-boleta-input" data-color="colornotagano" value="{{ $coloresBoleta['colornotagano'] ?? '#000000' }}">
                                    <span class="input-group-addon"><i style="background: {{ $coloresBoleta['colornotagano'] ?? '#000000' }};"></i></span>
                                </div>
                            </div>
                            <div class="col-xs-6">
                                <label class="font-s12 text-muted">Color nota reprobada</label>
                                <div class="input-group js-colorpicker-boleta">
                                    <input type="text" class="form-control input-sm color-boleta-input" data-color="colornotaperdio" value="{{ $coloresBoleta['colornotaperdio'] ?? '#000000' }}">
                                    <span class="input-group-addon"><i style="background: {{ $coloresBoleta['colornotaperdio'] ?? '#000000' }};"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right push-5">
                            <button type="button" class="btn btn-sm btn-default restaurar-colores-boleta">Restaurar por defecto</button>
                        </div>
                    </div>
                    <!-- FIN COLORES BOLETA NOTAS -->
                </div>
            </div>
        </div>
    </div>
</div>
