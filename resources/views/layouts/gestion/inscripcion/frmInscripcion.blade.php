<div class="row">
    <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6">
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material success-material">
                    <select class="form-control"  name="ciclo_grado_id" id="ciclo_grado_id" style="width: 100%;" data-placeholder="Seleccione un grado">
                    </select>
                    <label for="ciclo_grado_id">Grados</label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-xs-12">
                <label class="css-input css-checkbox css-checkbox-lg css-checkbox-success">
                    <input type="checkbox" name="es_becado" value="1"><span></span> Es becado
                </label>
            </div>
        </div>
        <div class="form-group">
            <div class="col-xs-12">
                <h1><span class="text-danger"> Ciclo  {{ session()->get('ciclo')->ciclo }}</span></h1>
            </div>
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6">
        <div class="form-group">
            <div class="col-xs-12">
                <div class="form-material form-material-success">
                    <textarea class="form-control" id="direccion-estudiante" name="direccion" rows="10" placeholder="Ingrese la direccion del estudiante"></textarea>
                    <label for="direccion-estudiante">Observaciones</label>
                </div>
            </div>
        </div>
    </div>
</div>