<div class="modal fade" id="modal-nueva-tarea" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nueva tarea</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-nueva-tarea" role="form" method="POST" name="form-nueva-tarea">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input type="text" class="form-control" name="title" placeholder="Ingrese el título de la tarea">
                                    <label for="title">Titulo</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <textarea class="form-control" name="description" placeholder="Ingrese la descripción de la tarea"></textarea>
                                    <label for="description">Descripción</label>
                                </div> 
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input type="number" class="form-control" name="value" placeholder="Valor de la tarea">
                                    <label for="value">Valor de la tarea</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <select class="form-control"  name="topic_id" id="tema_id_nueva_tarea" style="width: 100%;" data-placeholder="Seleccione un tema">
                                    </select>
                                    <label for="tema_id_nueva_tarea">Temas</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="js-datepicker form-control" type="text" id="active_since" name="active_since" data-date-format="dd/mm/yyyy" placeholder="dd/mm/yyyy">
                                    <label for="active_since">Fecha de inicio</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="js-datepicker form-control" type="text" id="active_until" name="active_until" data-date-format="dd/mm/yyyy" placeholder="dd/mm/yyyy">
                                    <label for="active_until">Fecha de finalización</label>
                                </div>
                            </div>
                        </div>
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="accept_delays" value="1"> Acepta retrasos
                            </label>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-guardar-nueva-tarea" data-loading-text="Guardando tarea..." class="btn btn-sm btn-info" type="submit" form="form-nueva-tarea" aria-hidden="true"><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
