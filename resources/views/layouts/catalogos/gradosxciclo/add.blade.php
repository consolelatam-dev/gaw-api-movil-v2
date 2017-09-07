<div class="modal fade" id="modal-add-gradosxciclo" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nuevo grado para el ciclo {{Session::get('idgradosxciclosensesion')['ciclo']}}</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-gradosxciclo" role="form" method="POST" action="{{url('crud/gradosxciclo')}}" name="form-add-gradosxciclo">
                        {{ csrf_field() }}
                       <input type="hidden" name="ciclo_id" value="{{Session::get('idciclosxgradosensesion')['id']}}">
                       <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <select class="form-control" style="width:100%" data-placeholder="Seleccione el grado" name="grado_id" id="grado_id_add"></select>
                                    <label for="grado_id">Grado</label>
                                </div>
                            </div>
                        </div> 
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <select class="form-control" style="width:100%" data-placeholder="Seleccione una seccion" name="seccion_id" id="seccion_id_add"></select>
                                    <label for="seccion_id">Seccion</label>
                                </div>
                            </div>
                        </div> 
                        <!--<div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <select class="form-control" style="width:100%" data-placeholder="Seleccione una jornada" name="jornada_id" id="jornada_id_add"></select>
                                    <label for="jornada_id">Jornada</label>
                                </div>
                            </div>
                        </div>-->
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control"  placeholder="Ingrese el limite de estudiantes" name="limite_estudiantes">
                                    <label for="limite_estudiantes">Limite de estudiantes</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                    <label class="css-input css-checkbox css-checkbox-success">
                                        <input type="checkbox" name="estado" value="1" checked=""><span></span> Habilitar Grado
                                    </label>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-guardar" data-loading-text="Guardando grado..." class="btn btn-sm btn-success" type="submit" form="form-add-gradosxciclo"><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	   (function(){
        $.getJSON("crud/grados",function(result){
            $('#grado_id_add').html("");
            if(result.result)
            {
                var optgrado = '<option></option>';
                result.records.forEach(function(valor){
                    optgrado += '<option value='+valor.id+'>'+valor.nombre+ ' '+valor.descripcion_nivel+'</option>';
                    console.log(valor)
                });
                $('#grado_id_add').html(optgrado);
            }

        },$('#grado_id_add').select2());

        $.getJSON("crud/secciones",function(result){
            $('#seccion_id_add').html("");
            if(result.result)
            {
                var optseccion = '<option></option>';
                result.records.forEach(function(valor){
                    optseccion += '<option value='+valor.id+'>'+valor.letra+'</option>';
                });
                $('#seccion_id_add').html(optseccion);
            }
        },$('#seccion_id_add').select2());

        /*$.getJSON("crud/jornadas",function(result){
            $('#jornada_id_add').html("");
            if(result.result)
            {
                var optjornada = '<option></option>';
                result.records.forEach(function(valor){
                     optjornada += '<option value='+valor.id+'>'+valor.descripcion+'</option>';
                });
                $('#jornada_id_add').html(optjornada);
            }
        },$('#jornada_id_add').select2());*/

       })();       	





        $('#form-add-gradosxciclo').on('submit',function(e){
			e.preventDefault();
			$(this).valid();
		});

    	$('#form-add-gradosxciclo').validate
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
