<div class="modal fade" id="modal-edit-gradosxciclo" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Editar grados para el  ciclo {{Session::get('idgradosxciclosensesion')['ciclo']}}</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-edit form-horizontal push-10-t" id="form-edit-gradosxciclo" role="form" method="PUT" action="{{url('crud/gradosxciclo')}}" name="form-edit-gradosxciclo">
                        {{ csrf_field() }}
                       <input type="hidden" name="ciclo_id" value="{{Session::get('idciclosxgradosensesion')['id']}}">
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
                                    <select class="form-control" style="width:100%" data-placeholder="Seleccione una gradosxciclo" name="seccion_id" id="seccion_id_edit"></select>
                                    <label for="seccion_id">Sección</label>
                                </div>
                            </div>
                        </div> 
                        <!--<div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <select class="form-control" style="width:100%" data-placeholder="Seleccione una jornada" name="jornada_id" id="jornada_id_edit"></select>
                                    <label for="jornada_id">Jornada</label>
                                </div>
                            </div>
                        </div>-->
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="form-control"  placeholder="Ingrese el limite de estudiantes" name="limite_estudiantes" id="limite_estudiantes_edit">
                                    <label for="limite_estudiantes">Limite de estudiantes</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-xs-12">
                                    <label class="css-input css-checkbox css-checkbox-info">
                                        <input type="checkbox" name="estado" value="1" id="estado_edit"><span></span> Habilitar Grado
                                    </label>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-editar" data-loading-text="Editando grado..." class="btn btn-sm btn-info" type="submit" form="form-edit-gradosxciclo"><i class="fa fa-check"></i> Actualizar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	   (function()
       {
        $.getJSON("crud/grados",function(result){
            $('#grado_id_edit').html("");
            if(result.result)
            {
                var optgrado = '<option></option>';
                result.records.forEach(function(valor){
                    optgrado += '<option value='+valor.id+'>'+valor.nombre+' '+valor.descripcion_nivel+'</option>';
                });
                $('#grado_id_edit').html(optgrado);
            }

        },$('#grado_id_edit').select2());

        $.getJSON("crud/secciones",function(result){
            $('#seccion_id_edit').html("");
            if(result.result)
            {
                var optseccion = '<option></option>';
                result.records.forEach(function(valor){
                    optseccion += '<option value='+valor.id+'>'+valor.letra+'</option>';
                });
                $('#seccion_id_edit').html(optseccion);
            }
        },$('#seccion_id_edit').select2());

        /*$.getJSON("crud/jornadas",function(result){
            $('#jornada_id_edit').html("");
            if(result.result)
            {
                var optjornada = '<option></option>';
                result.records.forEach(function(valor){
                     optjornada += '<option value='+valor.id+'>'+valor.descripcion+'</option>';
                });
                $('#jornada_id_edit').html(optjornada);
            }
        },$('#jornada_id_edit').select2());*/

       })();        



        $('#form-edit-gradosxciclo').on('submit',function(e){
            e.preventDefault();
            $(this).valid();
        });

        $('#form-edit-gradosxciclo').validate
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
