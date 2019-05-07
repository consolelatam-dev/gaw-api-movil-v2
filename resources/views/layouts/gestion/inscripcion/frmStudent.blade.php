<div class="row">
    <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6">
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material success-material">
                    <select class="form-control"  name="municipio_id" id="municipio_id_add_estudiante" style="width: 100%;" data-placeholder="Seleccione un municipio">
                    </select>
                    <label for="id_user">Municipio del estudiante</label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material form-material-success">
                    <input class="form-control" type="text" id="first_name_estudiante" name="first_name" placeholder="Ingrese el nombre del estudiante..">
                    <label for="first_name_estudiante">Nombres</label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material form-material-success">
                    <input class="form-control" type="text" id="last_name_estudiante" name="last_name" placeholder="Ingrese el apellido del estudiante..">
                    <label for="last_name_estudiante">Apellidos</label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material form-material-success">
                    <input class="js-datepicker form-control" type="text" id="fecha_nacimiento_estudiante" name="fecha_nacimiento" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy">
                    <label for="fecha_nacimiento_estudiante">Fecha de nacimiento</label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material form-material-success">
                    <input class="form-control" type="email" id="email-estudiante" name="email" placeholder="Ingrese el correo electronico...">
                    <label for="email-estudiante">Email</label>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6">
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material form-material-success">
                    <input class="js-tags-input form-control" type="text" id="telefonos_estudiante" name="telefonos">
                    <label for="telefonos_estudiante">Teléfonos (Presione Enter)</label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material form-material-success">
                    <textarea class="form-control" id="direccion-estudiante" name="direccion" rows="3" placeholder="Ingrese la direccion del estudiante"></textarea>
                    <label for="direccion-estudiante">Dirección</label>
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
</div>