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
                </div>
            </div>
        </div>
    </div>
</div>
