<div class="block-content" id="content-addinscripcion"  hidden="">
    <div class="row items-push">
            <div class="form-group col-sm-12 col-md-6 col-lg-2">
                <button class="btn btn btn-success btn-content-listado" type="button"><i class="fa fa-list-ul"> Estudiantes</i></button>    
            </div>
    </div>
    <div class="row items-push">
        <div class="col-sm-12 col-lg-6 col-md-6" >
            <div class="block  block-bordered" >
                <div class="block-header">
                    <h2 class="block-title text-center">Información Estudiante</h2>
                </div>
                <div class="block-content" id="contenido-infomracion-alumno">
                    <div class="row">
                        <div class="col-sm-3 col-md-3 col-lg-3">
                            <img class="img-avatar img-avatar96"  id="informacion-alumno-foto">
                        </div>
                        <div class="col-sm-9 col-md-9 col-lg-9">
                            <h4 id="informacion-alumno-codigo"></h4><br>
                            <h4 id="informacion-alumno-nombrecompleto"></h4><br>
                            <h4 id="informacion-alumno-edad"></h4>
                            <h4 id="informacion-alumno-sexo"></h4>
                        </div>
                        <div class="col-sm"></div>
                    </div>
                    <div class="row">
                        <br>
                        <br>
                        <div class="col-sm-12">
                            <address class="text-left">
                                <strong><span id="informacion-alumno-direccion"></span></strong><br>
                                <span id="informacion-alumno-telefonos"></span><br>
                                <span id="informacion-alumno-email"></span>
                            </address>
                        </div> 
                    </div>
                    <div class="row">
                        <div class="block block-bordered">
                            <div class="block-header">
                                <h2 class="block-title text-center">Encargado</h2>
                            </div>
                            <div class="block-content">
                                <div class="row">
                                        <div  class="col-sm-6">
                                            <h4 id="informacion-encargado-nombrecompleto"></h4>
                                            <h4 id="informacion-encargado-edad"></h4>
                                            <h4 id="informacion-encargado-sexo"></h4>
                                        </div>
                                        <div class="col-sm-6">
                                            <address class="text-right">
                                                    <strong><span id="informacion-encargado-direccion"></span></strong><br>
                                                    <span id="informacion-encargado-telefonos"></span><br>
                                                    <span id="informacion-encargado-email"></span>
                                            </address>
                                        </div>
                                </div>  
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-lg-6 col-md-6">
            <div class="block  block-bordered" >
                <div class="block-header">
                    <h3 class="block-title text-center">Inscripción Estudiante</h3>
                </div>
                <div class="block-content">
                  <form class="form" name="form-add-inscripcion" id="form-add-inscripcion" method="POST" action="{{ url('ws/web/inscribirestudiante') }}"> 
                          {{ csrf_field() }}
                        <input type="hidden" id="form-add-inscripcion-id" name="estudiante_id">
                        <div class="form-group">
                                <div class="form-material success-material">
                                    <select class="form-control"  name="ciclo_grado_id" id="ciclo_grado_id" style="width: 100%;" data-placeholder="Seleccione un grado">   
                                    </select>
                                    <label for="ciclo_grado_id">Grados disponibles</label>
                                </div>
                        </div>
                        <div class="form-group">
                            <div class="form-material form-material-success">
                                <input class="form-control" type="text" id="carnet" name="carnet" placeholder="Ingrese el carnet del estudiante..">
                                <label for="carnet">Carné</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="css-input css-checkbox css-checkbox-success">
                                <input type="checkbox" name="es_becado" value="1"><span></span> Es becado
                            </label>
                        </div>
                        <div class="form-group">
                            <h1><span class="text-danger"> Ciclo  {{ session()->get('ciclo')->ciclo }}</span></h1>
                        </div>
                        <div class="form-group">
                            <button class="btn btn-success btn" type="submit" id="boton-inscribir" data-loading-text="Inscribiendo al estudiante ...">Inscribir</button>
                        </div>
                  </form>

                      <div class="panel-group">
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <h4 class="panel-title text-center">
                                        <a data-toggle="collapse" href="#panel-historialinscripciones">Historial de inscripciones</a>
                                    </h4>
                                </div>
                                <div id="panel-historialinscripciones" class="panel-collapse collapse in">
                                        <table id="Tabla-historial-inscripciones" class="table">
                                            <thead>
                                                <tr>
                                                    <th>Grado</th>
                                                    <th>Estado</th>
                                                    <th>Promedio</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                            </tbody>
                                        </table>
                                </div>
                            </div>
                      </div>
                </div>
            </div>
        </div>
	</div>
</div>

<script>
    (function(){
        

        $.getJSON("ws/web/grados",function(result){
            $('#ciclo_grado_id').html("");
            if(result.result)
            {
                var optciclo = '<option></option>';
                result.records.forEach(function(valor){
                     var grado = valor.grado;
                     var jornada = valor.jornada;
                     var seccion = valor.seccion;
                     var ciclo = valor.ciclo;
                     optciclo += '<option value='+valor.id+'>'+grado.nombre + " "+seccion.letra+" "+grado.descripcion_nivel+" "+ciclo.ciclo+'</option>';
                });
                $('#ciclo_grado_id').html(optciclo);
            }
        },$('#ciclo_grado_id').select2());

    }());
</script>