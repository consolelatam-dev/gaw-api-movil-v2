<div class="modal fade" id="modal-add-falta" data-backdrop="static" data-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nueva falta</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-falta" role="form" method="POST" action="{{url('crud/faltas')}}" name="form-add-falta">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">                                    
                                    <select class="form-control" name="ficha_inscripcion_id" id="ficha_inscripcion_id_crear_falta" style="width: 100%;" data-placeholder="Seleccione un estudiante">
                                    </select>
                                    <label for="ficha_inscripcion_id">Estudiante</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">                                    
                                    <textarea class="form-control" name="descripcion" placeholder="Ingrese la descripción"></textarea>
                                    <label for="descripcion">Descripción</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                          <div class="col-xs-12">
                             <div class="form-material form-material-success">
                                <label for="archivos">Fotos (maximo 2 imagenes)</label>
                                <input type="file" multiple="" class="form-control" id="subirArchivosDetalles" accept="image/jpeg,image/png">
                              </div>
                            </div>
                        </div>
                        <div id="AppendImagenes" class="content">
                            <div class="row items-push js-gallery-advanced" id="GaleriaDeFotos">
                                
                            </div>
                        </div>

                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-guardar" class="btn btn-sm btn-success" type="submit" form="form-add-falta"><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
