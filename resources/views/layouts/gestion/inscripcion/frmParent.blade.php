<div class="row">
    <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6">
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material success-material">
                    <select class="form-control"  name="municipio_id" id="municipio_id" style="width: 100%;" data-placeholder="Seleccione un municipio">
                    </select>
                    <label for="id_user">Municipio del encargado</label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material form-material-success">
                <input class="form-control" type="text" id="first_name" name="first_name" placeholder="Ingrese el nombre del encargado..">
                <label for="first_name">Nombres</label>
            </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-xs-12">
            <div class="form-material form-material-success">
                <input class="form-control" type="text" id="last_name" name="last_name" placeholder="Ingrese el apellido de encargado..">
                <label for="last_name">Apellidos</label>
            </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material form-material-success">
                    <input class="js-datepicker form-control" type="text" id="fecha_nacimiento" name="fecha_nacimiento" data-date-format="dd-mm-yyyy" value="01-01-1960" placeholder="dd-mm-yyyy">
                    <label for="fecha_nacimiento">Fecha de nacimiento</label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material form-material-success">
                    <input class="form-control" type="email" id="email" name="email" placeholder="Ingrese el correo electronico...">
                    <label for="email">Email</label>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6">
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material form-material-success">
                    <input class="js-tags-input form-control" type="text" id="telefonos" name="telefonos">
                    <label for="telefonos">Teléfonos (Presione Enter)</label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material form-material-success">
                    <input class="form-control cui-masked" type="text" id="cui" name="cui" placeholder="2222123451234" value="1111222223333">
                    <label for="cui">CUI</label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material form-material-success">
                    <textarea class="form-control" id="direccion" name="direccion" rows="3" placeholder="Ingrese la direccion del encargado"></textarea>
                    <label for="direccion">Dirección</label>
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