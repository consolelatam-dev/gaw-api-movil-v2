<div class="row">
    <form class="js-validation-add-student form-horizontal push-10-t" id="form-add-student" role="form" name="form-add-student">
        {{ csrf_field() }}
        <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6">
            <div class="form-group">
                <div class="col-xs-12">
                    <div class="form-material success-material">
                        <select class="form-control"  name="municipio_id" id="municipio-id-add-estudiante" style="width: 100%;" data-placeholder="Seleccione un municipio">
                        </select>
                        <label for="municipio-id-add-estudiante">Municipio del estudiante</label>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="col-xs-12">
                    <div class="form-material form-material-success">
                        <input class="form-control" type="text" id="first-name-add-estudiante" name="first_name" placeholder="Ingrese el nombre del estudiante..">
                        <label for="first-name-add-estudiante">Nombres</label>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="col-xs-12">
                    <div class="form-material form-material-success">
                        <input class="form-control" type="text" id="last-name-add-estudiante" name="last_name" placeholder="Ingrese el apellido del estudiante..">
                        <label for="last-name-add-estudiante">Apellidos</label>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="col-xs-12">
                    <div class="form-material form-material-success">
                        <input class="js-datepicker form-control" type="text" id="fecha-nacimiento-add-estudiante" name="fecha_nacimiento" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy">
                        <label for="fecha-nacimiento-add-estudiante">Fecha de nacimiento</label>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="col-xs-12">
                    <div class="form-material form-material-success">
                        <input class="form-control" type="email" id="email-add-estudiante" name="email" placeholder="Ingrese el correo electronico...">
                        <label for="email-add-estudiante">Email</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6">
            <div class="form-group">
                <div class="col-xs-12">
                    <div class="form-material form-material-success">
                        <input class="js-tags-input form-control" type="text" id="telefonos-add-estudiante" name="telefonos">
                        <label for="telefonos-add-estudiante">Teléfonos (Presione Enter)</label>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="col-xs-12">
                    <div class="form-material form-material-success">
                        <textarea class="form-control" id="direccion-add-estudiante" name="direccion" rows="3" placeholder="Ingrese la direccion del estudiante"></textarea>
                        <label for="direccion-add-estudiante">Dirección</label>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-xs-12">Género</label>
                <div class="col-xs-12">
                    <label class="css-input css-radio css-radio-success push-10-r">
                        <input type="radio" name="genero" value="0" checked=""><span></span> Femenino
                    </label>
                    <label class="css-input css-radio css-radio-success">
                        <input type="radio" name="genero" value="1"><span></span> Masculino
                    </label>
                </div>
            </div>
        </div>
    </form>
</div>

<script type="text/javascript">
    App.initHelpers(['datepicker','tags-inputs']);
    $('#municipio-id-add-estudiante').select2();
    datos = function(){
        $.getJSON("crud/municipios",function(result){
            if(result.result)
            {
                var opt = "<option>Seleccione municipio</option>";
                $.each(result.records,function(index,value){
                    opt += "<option value="+value.id+">"+value.descripcion+"</option>";

                });
                $('#municipio-id-add-estudiante').html(opt);
            }
            else{
                $('#municipio-id-add-estudiante').html("No hay municipios");
            }
        });
    }();

</script>