
<div class="modal fade" id="modal-editar-cargosxciclo" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-warning">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Editar cargos por grado del ciclo {{Session::get('idgradosxciclosensesion')['ciclo']}}</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-editar-cargosxciclo" role="form" method="POST" action="{{url('crud/gradosxciclo')}}" name="form-editar-cargosxciclo">
                        {{ csrf_field() }}
                       <input type="hidden" name="ciclo_id" value="{{Session::get('idciclosxgradosensesion')['id']}}" id="ciclo_editar_cargos">
                       <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-warning">
                                    <select class="form-control" style="width:100%" data-placeholder="Seleccione el grado" name="grado_id" id="grado_editar_cargos"></select>
                                    <label for="grado_id">Seleccione un grado</label>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <strong>¡información!</strong>
                            Estos cambios unicamente seran para los alumnos que esten inscritos en el grado, si algun estudiante se inscribe despues de hacer este cambio, no se vera afectado.
                        </div>
                            <table class="table" id="cargoscambiaralumnostable">
                                <thead>
                                    <tr>
                                        <td>#</td>
                                        <td>Pago</td>
                                        <td>Precio</td>
                                        <!--<td>Aplica Becado</td>
                                        <td>Precio aplica becado</td>-->
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table> 
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-editar-cargosxciclo" class="btn btn-sm btn-warning" type="submit" form="form-editar-cargosxciclo" data-loading-text="se esta editando"><i class="fa fa-check"></i> Guardar Cambios</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
        $('#form-editar-cargosxciclo').on('submit',function(e){
			e.preventDefault();
			$(this).valid();
		});

    	$('#form-editar-cargosxciclo').validate
        ({
            errorClass: 'help-block text-right animated fadeInDown',
            errorElement: 'div',
            errorPlacement: function(error, e) {
                $(e).parents('.form-group .form-material').append(error);
            },
            highlight: function(e) {
                $(e).closest('.form-group').removeClass('has-error').addClass('has-error');
                $(e).closest('.help-block').remove();
            },
            success: function(e) {
                $(e).closest('.form-group').removeClass('has-error');
                $(e).closest('.help-block').remove();
            },
            rules: {
                'grado_id' : {
                    'required' : true,
                },
                'seccion_id' : {
                    'required' : true,
                },
                'jornada_id' : {
                    'required' : true
                }
                
            },
            messages: {
                'grado_id' : {
                    'required' : 'Por favor seleccione un grado.',
                },
                'seccion_id' : {
                    'required' : 'Por favor seleccione una seccion.',
                },
                'jornada_id' : {
                    'required' : 'Por favor seleccione una jornada.',
                },
                
            }
        }); 



</script>
