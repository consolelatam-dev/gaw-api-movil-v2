<div class="modal fade" id="modal-edit-grado" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Editar grado</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-edit form-horizontal push-10-t" id="form-edit-grado" name="form-edit-grado" role="form" method="PUT" action="{{url('crud/grados')}}">
                        {{ csrf_field() }}
                        
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="form-control" type="text" id="nombre_edit" name="nombre" placeholder="Ingrese su nombre completo..">
                                    <label for="nombre">Nombre</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <textarea class="form-control" id="descripcion_edit" name="descripcion" rows="3" placeholder="Ingrese la descripción del grado"></textarea>
                                    <label for="descripcion">Descripción</label>   
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <label for="nivel">Nivel </label>
                                    <select class="form-control" data-placeholder="Seleccione el nivel" name="nivel" id="nivel_edit" style="width:100%">
                                        <option>Seleccione nivel</option>
                                        <option value="1">Pre Primaria</option>
                                        <option value="2">Primaria</option>
                                        <option value="3">Basico Matutino</option>
                                        <option value="4">Basico Vespertino</option>
                                        <option value="5">Diversificado Matutino</option>
                                        <option value="6">Diversificado Vespertino</option>
                                        <option value="7">Basico Normal Fin De Semana</option>
                                        <option value="8">Diversificado Normal Fin De Semana</option>
                                        <option value="9">Basico Por Madurez Fin De Semana</option>
                                        <option value="10">Diversificado Por Madurez Fin De Semana</option>
                                        <option value="11">Diversificado Jornada Doble</option>
                                        @if ($usaMagisterioBilingue)
                                        <option value="12">Magisterio Bilingüe Jornada Doble</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-6">
                                <div class="form-material form-material-info">
                                    <select class="form-control" name="cantidad_ingreso_notas" id="cantidad_ingreso_notas_edit">
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                    </select>
                                    <label for="cantidad_ingreso_notas">Elija cantidad de notas</label>
                                </div>
                            </div>
                            <div class="col-xs-6">
                                <div class="alert alert-info">
                                    <small>Esta opción nos sirve para llevar el control de cuantas notas deben asignarse a este grado. Si elije uno los estudiantes solo tendran acceso a una nota final.</small>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-6">
                                <div class="form-material form-material-info">
                                    <input type="number" name="min_cursos_perder" min="4" max="12" placeholder="Ingrese la cantidad minima de cursos a perder" class="form-control" id="min_cursos_perder_edit">
                                    <label for="cantidad_ingreso_notas">Minimo de cursos a perder</label>
                                </div>
                            </div>
                            <div class="col-xs-6">
                                <div class="alert alert-info">
                                    <small>La cantidad minima de cursos a perder , nos permite saber cuantos cursos tiene derecho a perder un alumno para tener acceso a recuperación</small>
                                </div>
                                
                            </div>
                        </div>
                        <div class="form-group">
                          <div class="col-xs-12">
                            <label>Aceptar menores</label><br>
                            <label class="css-input css-radio css-radio-info push-10-r">
                                <input name="acepta_menores" checked="" type="radio" value="1" id="acepta_menores_si"><span></span> Si
                            </label>
                            <label class="css-input css-radio css-radio-info">
                                <input name="acepta_menores" type="radio" value="0" id="acepta_menores_no"><span></span> No
                            </label>
                          </div>
                        </div>
                        <div class="form-group">
                          <div class="col-xs-12">
                            <label>Es semestral</label><br>
                            <label class="css-input css-radio css-radio-info push-10-r">
                                <input name="es_semestral" checked="" type="radio" value="1" id="es_semestral_si"><span></span> Si
                            </label>
                            <label class="css-input css-radio css-radio-info">
                                <input name="es_semestral" type="radio" value="0" id="es_semestral_no"><span></span> No
                            </label>
                           </div>
                        </div>

                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-group col-sm-6">
                                    <label class="css-input css-checkbox css-checkbox-info">
                                        <input type="checkbox" name="activo" value="1" checked="" id="Editar-activo"><span></span> Habilitar Grado
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-editar" data-loading-text="Editando grado..." class="btn btn-sm btn-info" type="submit" aria-hidden="true" form="form-edit-grado"><i class="fa fa-check"></i> Actualizar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
        $('#nivel_edit').select2();

        $('#form-edit-grado').on('submit',function(e){
            e.preventDefault();
            $(this).valid();
        });

        $('#form-edit-grado').validate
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
                'nombre': {
                    required: true,
                    minlength : 2,
                    maxlength : 150,
                },
                'descripcion': {
                    minlength: 2,
                    maxlength: 250
                },
                'nivel' :
                {
                    required : true,
                    number : true,
                },
                'cantidad_ingreso_notas' :{
                    required :true,
                    number : true
                },
                'min_cursos_perder' : {
                    required : true,
                    number : true
                }
            },
            messages: {

                'nombre': {
                    required: 'Por favor ingrese el nombre del grado.',
                    minlength : 'Debe contener mas de 2 caracteres.',
                    maxlength : 'Debe contener menos de 150 caracteres.',
                },
                'descripcion' : 
                {
                    minlength : 'Debe contener mas de 2 caracteres.',
                    maxlength : 'Debe contener menos de 250 caracteres.',
                },
                'nivel' : {
                    required : 'Por favor seleccione el nivel.',
                    number : 'Solo se admite numeros'
                },
                'cantidad_ingreso_notas' :{
                    required :'Por favor seleccione la cantidad de notas.',
                    number : 'Solo se admite numeros.'
                },
                'min_cursos_perder' : {
                    required : 'Por favor seleccione la cantidad minima de cursos a perder.',
                    number : 'Solo se adminten numeros.'
                }
            }
        });
</script>
