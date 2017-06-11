<div class="modal fade" id="modal-edit-cargosxgradoxciclo" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Editar cargo en el grado del ciclo {{Session::get('idgradosxciclosensesion')['ciclo']}}</h3>
                </div>
                <div class="block-content">
                    <form class="form-horizontal push-10-t" id="form-edit-cargosxgradoxciclo" role="form" method="PUT" action="{{url('crud/cargosxgradoxciclo')}}" name="form-edit-cargosxgradoxciclo">
                        {{ csrf_field() }}
                       <input type="hidden" name="ciclo_id" value="{{Session::get('ciclocargosxgradoensesion')['id']}}">
                       <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <select class="form-control" style="width:100%" data-placeholder="Seleccione el grado" name="grado_id" id="grado_id_edit"></select>
                                    <label for="grado_id">Grado</label>
                                </div>
                            </div>
                        </div> 
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <select class="form-control" style="width:100%" data-placeholder="Seleccione una jornada" name="cargo_id" id="cargo_id_edit"></select>
                                    <label for="cargo_id">Cargo</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                          <div class="col-xs-12">
                            <label for="monto">Monto</label>
                            <div class="input-group   input-group-lg form-material form-material-info">
                                <span class="input-group-addon" id="monto">Q.</span>
                                <input type="number" class="form-control" placeholder="Ingrese el monto" name="monto" id="monto_edit">                               
                            </div>
                          </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-editar" class="btn btn-sm btn-info" type="submit" form="form-edit-cargosxgradoxciclo"><i class="fa fa-check"></i> Actualizar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	   (function(){
	        $.getJSON("crud/grados",function(result){
	            $('#grado_id_edit').html("");
	            if(result.result)
	            {
	                var optgrado = '<option></option>';
	                result.records.forEach(function(valor){
	                    optgrado += '<option value='+valor.id+'>'+valor.nombre+'</option>';
	                });
	                $('#grado_id_edit').html(optgrado);
	            }

	        },$('#grado_id_edit').select2());

	       $.getJSON("crud/cargos",function(result){
	       		$('#cargo_id_edit').html("");
	       		if(result.result)
	       		{
	       			var optcargo = '<option></option>';
	       			result.records.forEach(function(valor){
	       				optcargo += '<option value='+valor.id+'>'+valor.descripcion+'</option>';
	       			});
	       			$('#cargo_id_edit').html(optcargo);
	       		}
	       },$('#cargo_id_edit').select2());
       })();       	
        $('#form-edit-cargosxgradoxciclo').on('submit',function(e){
			e.preventDefault();
			$(this).valid();
		});

    	$('#form-edit-cargosxgradoxciclo').validate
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
                },
                'monto' : {
                    'required' : true,
                    'digits' : true,
                }
                
            },
            messages: {
                'grado_id' : {
                    'required' : 'Por favor seleccione un grado.',
                },
                'cargo_id' : {
                    'required' : 'Por favor seleccione un cargo.',
                },
                'monto' : {
                    'required' : 'Por ingrese el monto.',
                    'digits' : 'El monto debe ser numrico.'
                },
                
            }
        }); 

</script>