<div class="modal fade" id="modal-add-cargosxgradoxciclo" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nuevo pago  para el grado {{Session::get('cargosxgradoensesion')['grado']}}    </h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-cargosxgradoxciclo" role="form" method="POST" action="{{url('crud/cargosxgradoxciclo')}}" name="form-add-cargosxgradoxciclo">
                        {{ csrf_field() }}
                        <input type="hidden" id="nivel_grado" value="{{Session::get('cargosxgradoensesion')['nivelgrado']}}">
                        <input type="hidden" name="ciclo_id" value="{{Session::get('cargosxgradoensesion')['idciclo']}}">
                        <input type="hidden" name="grado_id" value="{{Session::get('cargosxgradoensesion')['idgrado']}}">
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <select class="form-control" style="width:100%" data-placeholder="Seleccione un cargo " name="cargo_id" id="cargo_id_add"></select>
                                    <label for="cargo_id">Cargo</label>
                                </div>
                            </div>
                        </div>
                        <!--<div class="form-group">
                          <div class="col-xs-12">
                            <label for="monto">Monto</label>
                            <div class="input-group   input-group-lg form-material form-material-success">
                                <span class="input-group-addon" id="monto">Q.</span>
                                <input type="number" class="form-control" placeholder="Ingrese el monto" aria-describedby="monto" name="monto">                               
                            </div>
                          </div>
                        </div>-->
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-guardar" data-loading-text="Guardando pago..." class="btn btn-sm btn-success" type="submit" form="form-add-cargosxgradoxciclo"><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	   (function(){
	       $.getJSON("ws/web/cargospornivelgrado/"+$('#nivel_grado').val(),function(result){
                $('#cargo_id_add').html("");
	       		
	       		var optcargo = '<option></option>';
	       			result.records.forEach(function(valor){

	       				optcargo += '<option value='+valor.id+'>'+valor.descripcion+'</option>';
	       		});
	       		$('#cargo_id_add').html(optcargo);
	       		
                
	       },$('#cargo_id_add').select2());
       })();       	
        $('#form-add-cargosxgradoxciclo').on('submit',function(e){
			e.preventDefault();
			$(this).valid();
		});

    	$('#form-add-cargosxgradoxciclo').validate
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
                'cargo_id' : {
                    'required' : true,
                }
                
                
            },
            messages: {
                'grado_id' : {
                    'required' : 'Por favor seleccione un grado.',
                },
                'cargo_id' : {
                    'required' : 'Por favor seleccione un cargo.',
                }
                
            }
        }); 

</script>