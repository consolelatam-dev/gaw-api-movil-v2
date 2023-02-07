<div class="row">
    <form class="js-validation-add-inscription form-horizontal push-10-t" id="form-add-inscription" role="form" name="form-add-inscription">
        {{ csrf_field() }}
        <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6">
            <div class="form-group">
                <div class="col-xs-12">
                    <div class="form-material success-material">
                        <select class="form-control"  name="ciclo_grado_id" id="ciclo-grado-add-inscription" style="width: 100%;" data-placeholder="Seleccione un grado">
                        </select>
                        <label for="ciclo-grado-add-inscription">Grados</label>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="col-xs-12">
                    <label class="css-input css-checkbox css-checkbox-lg css-checkbox-success">
                        <input type="checkbox" name="es_becado" id="es-becado-add-inscription" value="1"><span></span> Es becado
                    </label>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6">
            {{--  <div class="form-group">
                <div class="col-xs-12">
                    <div class="form-material form-material-success">
                        <textarea class="form-control" id="detail-add-student" name="datos_varios" rows="10" placeholder="Ingrese las observaciones de la inscripción"></textarea>
                        <label for="detail-add-student">Observaciones</label>
                    </div>
                </div>
            </div>  --}}
        </div>
    </form>
</div>
<div class="row">
    <div class="col-xs-12 col-sm-12 col-lg-12 col-md-12">
        <div class="form-group pull-right">
            <div class="col-xs-12">
                <h1 style="font-size: xxx-large;"><span class="text-danger"> Ciclo  {{ session()->get('ciclo')->ciclo }}</span></h1>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    App.initHelpers(['datepicker','tags-inputs']);
    (function(){
        $.getJSON("ws/web/grados",function(result){
            $('#form-add-inscription #ciclo-grado-add-inscription').html("");
            if(result.result)
            {
                var optciclo = '<option></option>';
                result.records.forEach(function(value){
                     optciclo += '<option value='+value.id+'>'+value.gradocompleto+'</option>';
                });
                $('#form-add-inscription #ciclo-grado-add-inscription').html(optciclo);
            }
        },$('#form-add-inscription #ciclo-grado-add-inscription').select2());

    }());

</script>