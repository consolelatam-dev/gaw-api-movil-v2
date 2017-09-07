<div class="modal fade" id="modal-add-municipio" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nuevo municipio</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-municipio" role="form" method="POST" action="{{url('crud/municipios')}}" name="form-add-municipio">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <select class="form-control"  name="departamento_id" id="departamento_id" style="width: 100%;" data-placeholder="Seleccione un departamento">   
                                    </select>
                                    <label for="departamento_id">departamento del municipio</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="text" id="descripcion" name="descripcion" placeholder="Ingrese el nombre completo..">
                                    <label for="descripcion">Nombres</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrrar</button>
                <button id="btn-guardar" data-loading-text="Guardando municipio..." class="btn btn-sm btn-success" type="submit" form="form-add-municipio" aria-hidden="true"><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
        $('.js-masked-phone').mask('99999999');
        App.initHelpers(['datepicker']);
        $('#departamento_id').select2();

        datos = function(){
            $.getJSON("crud/departamentos",function(result){
                if(result.result)
                {
                    var opt = "<option>Seleccione un departamento</option>";
                    $.each(result.records,function(index,value){
                        opt += "<option value="+value.id+">"+value.nombre+"</option>";
                        
                    });
                    $('#departamento_id').html(opt);
                }
            });
        }();

        $('#form-add-municipio').on('submit',function(e){
            e.preventDefault();
            $(this).valid();
        });

        $('#form-add-municipio').validate({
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
            'departamento_id': {
                required: true
            },
            'descripcion': {
                required: true,
                minlength: 2,
                maxlength: 50
            },
        },
        messages: {
            'departamento_id': {
                required: 'El departamento es obligatorio.'
            },
            'descripcion': {
                required: 'Por favor ingrese su nombre completo.',
                minlength: 'No puede contener menos de 2 Letras.',
                maxlength: 'No puede contener mas de 150 Letras.'
            },
        }
    }); 
 
</script>