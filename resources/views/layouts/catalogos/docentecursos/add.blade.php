<div class="modal fade" id="modal-add-docentecursos" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nueva asignacion docente grado para el curso de {{Session::get('docentecursosensesion')['nombre']}}</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-docentecursos" role="form" method="POST" action="{{url('crud/docentecursos')}}" name="form-add-docentecursos">
                        {{ csrf_field() }}
                        <input type="hidden" name="curso_id" value="{{Session::get('docentecursosensesion')['id']}}">
                      <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <select class="form-control" style="width:100%" data-placeholder="Seleccione docente" name="user_id" id="user_id_add"></select>
                                    <label for="user_id">Grado</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-6">
                                <div class="form-material form-material-success">
                                    <select class="form-control" style="width:100%" data-placeholder="Seleccione un ciclo" name="ciclo_id" id="ciclo_id_add"></select>
                                    <label for="ciclo_id">Ciclo del grado</label>
                                </div>
                            </div>
                            <div class="col-xs-6">
                                <div class="form-material form-material-success">
                                    <select class="form-control" style="width:100%" data-placeholder="Seleccione un grado" name="ciclo_grado_id" id="ciclo_grado_id_add"></select>
                                    <label for="ciclo_grado_id">Grado</label>
                                </div>
                            </div>
                        </div> 
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-guardar" class="btn btn-sm btn-success" type="submit" form="form-add-docentecursos"><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	   (function(){
	        $.getJSON("ws/web/usuariosporrol/3",function(result){
	            $('#user_id_add').html("");
	            if(result.result)
	            {
	                var optuser = '<option></option>';
	                result.records.forEach(function(valor){
	                    optuser += '<option value='+valor.id+'>'+valor.first_name+ '  ' +valor.last_name+'</option>';
	                });
	                $('#user_id_add').html(optuser);
	            }

	        },$('#user_id_add').select2());

            $.getJSON('crud/ciclos',function(result){
                if(result.result)
                {
                    $('#ciclo_id_add').html("");
                    var optciclo = '<option></option>';
                    result.records.forEach(function(valor){
                        optciclo += '<option value='+valor.id+'>'+valor.ciclo+'</option>';
                    });
                    $('#ciclo_id_add').html(optciclo)
                }
            },$('#ciclo_id_add').select2());


            /*$.getJSON('crud/cursos',function(result){
                if(result.result)
                {
                    $('#curso_id_add').html("");
                    var optciclo = '<option></option>';
                    result.records.forEach(function(valor){
                        optciclo += '<option value='+valor.id+'>'+valor.nombre+'</option>';
                    });
                    $('#curso_id_add').html(optciclo)
                }
            },$('#curso_id_add').select2());*/

            $('#ciclo_id_add').on('change',function(e){

                $('#ciclo_grado_id_add').html("");
                $('#ciclo_grado_id_add').prop("change");

                var id = $(this).val();
                $.getJSON("ws/web/consultartodoslosgradosdeunciclo/"+id,function(result){
                    if(result.result)
                    {
                        $('#ciclo_grado_id_add').html("");
                        var optciclogrado = '<option></option>';
                        console.log(result);
                        result.records.forEach(function(valor){
                            optciclogrado += '<option value='+valor.id+'>'+valor.ciclo.ciclo+'  '+valor.seccion.letra+'  '+'  '+valor.jornada.descripcion+'</option>';
                        });
                        $('#ciclo_grado_id_add').html(optciclogrado);
                    }
                },$('#ciclo_grado_id_add').select2());
            });



            /*$.getJSON("crud/gradosxciclo",function(result){
                if(result.result)
                {
                    $('#ciclo_grado_id_add').html("");
                    var optciclogrado = '<option></option>';
                    console.log(result);
                    result.records.forEach(function(valor){
                        optciclogrado += '<option value='+valor.id+'>'+valor.ciclo.ciclo+'  '+valor.seccion.letra+'  '+'  '+valor.jornada.descripcion+'</option>';
                    });
                    $('#ciclo_grado_id_add').html(optciclogrado);
                }    
            },$('#ciclo_grado_id_add').select2());
            */

       })();       	
        $('#form-add-docentecursos').on('submit',function(e){
			e.preventDefault();
			$(this).valid();
		});

    	$('#form-add-docentecursos').validate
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
                'curso_id' : 
                {
                    'required' : true
                },
                'user_id' :{
                    'required' : true
                },
                'ciclo_grado_id' : {
                    'required' : true
                }
                
            },
            messages: {
                'curso_id' : {
                    'required' : 'Por favor ingrese el id del curso.',
                },
                'user_id' :{
                    'required' : 'Por favor seleccione un usuario.'
                },
                'ciclo_grado_id' : {
                    'required' : 'Por favor seleccione un grado.'
                }
                
            }
        }); 

</script>