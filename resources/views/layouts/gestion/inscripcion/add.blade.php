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
                            <div class="row items-push js-gallery" id="DetalleSancionFotos">
                                <div class="col-sm-12 col-md-12 col-lg-12 animated fadeIn">
                                    <a class="img-link img-thumb" href="" id="informacion-alumno-link">
                                        <img class="img-avatar img-avatar96"  id="informacion-alumno-foto">    
                                    </a>
                                </div>  
                            </div>
                        </div>
                        <div class="col-sm-9 col-md-9 col-lg-9">
                            <!--<h4>Código<small id="informacion-alumno-codigo"></small></h4><br>-->
                            <h4>Nombre : <small id="informacion-alumno-nombrecompleto"></small></h4><br>
                            <h4>Edad :<small id="informacion-alumno-edad"></small></h4>
                            <h4>Sexo : <small id="informacion-alumno-sexo"></small></h4>
                        </div>
                        <div class="col-sm"></div>
                    </div>
                    <div class="row">
                        <br>
                        <br>
                        <div class="col-sm-12">
                            <address class="text-left">
                                <h5>Dirección : <small id="informacion-alumno-direccion"></small></h5>
                                <h5>Teléfonos: <small id="informacion-alumno-telefonos"></small></h5>
                                <h5>Email : <small id="informacion-alumno-email"></small>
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
                                        <div  class="col-sm-8">
                                            <h4>Nombre : <small id="informacion-encargado-nombrecompleto"></small></h4>
                                            <h4>Edad : <small id="informacion-encargado-edad"></small></h4>
                                            <h4>Sexo: <small id="informacion-encargado-sexo"></small></h4>
                                        </div>
                                        <div class="col-sm-4">
                                            <address class="text-left">
                                                    <h5>Dirección : <small id="informacion-encargado-direccion"></small></h5>
                                                    <h5>Teléfonos : <small id="informacion-encargado-telefonos"></small></h5>
                                                    <h5>Email : <small id="informacion-encargado-email"></small></h5>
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
                            <label class="css-input css-checkbox css-checkbox-success">
                                <input type="checkbox" name="es_becado" value="1"><span></span> Es becado
                            </label>
                        </div>
                        <div class="form-group">
                            <h1><span class="text-danger"> Ciclo  {{ session()->get('ciclo')->ciclo }}</span></h1>
                        </div>
                        <div class="btn-group">

                            <button class="btn btn-info" type="button" id="informacion-alumno-id">Editar datos estudiante</button>
                            <button class="btn btn-warning" type="button" data-toggle="modal" data-target="#modal-edit-encargado" id="informacion-encargado-id">Editar datos Encargados</button>
                            <button class="btn btn-success btn" type="submit" id="boton-inscribir" data-loading-text="Inscribiendo al estudiante ...">Inscribir <i class="fa fa-send"></i></button>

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
                                                    <th>No.</th>
                                                    <th>Grado</th>
                                                    <th>Cursos Perdidos</th>
                                                    <th>Es becado</th>
                                                    <th>Estado</th>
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

<div class="modal fade" id="modal-ver-cursosperdidos" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-danger">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Cursos perdidos del estudiante</h3>
                </div>
                <div class="block-content">
                    <div class="block block-bordered">
                        <div class="block-content">
                            <ul class="list-group">
                                <li class="list-group-item">
                                    <i class="fa fa-check"></i> Curso minimo a perder del grado : <strong id="minimo_cursos_perder_grado"></strong>
                                </li>
                                <li class="list-group-item">
                                    <i class="fa fa-check"></i> Cantidad Cursos perdio el estudiante : <strong id="cantidad_cursos_perdio_estudiante">4</strong>
                                </li>
                            </ul>
                            <!--<p class="text-danger"><em>Si el estudiante no  gano la cantidad minima de cursos a perder, el sistema optara por perdido el ciclo escolar del estudiante. Queda a disposición del establecimiento y del usuario <strong>{{Auth::user()->nombrecompleto}} </strong> permitir que el estudiante ingrese a un grado de alto nivel. </em><br>
                            <em>Si el estudiante perdio la cantidad minima de cursos , el sistema permite el ingreso de notas de los cursos asignados a los docentes, usted puede visualizar en la tabla de abajo los cursos y si el maestro ya ingreso las notas de recuperaciones y un estado si ya se finalizo el ingreso de la nota.</em>
                            </p>-->

                        </div>
                    </div>
                    <div class="table-responsive" >
                        <table class="table table-striped" id="Tabla-ver-cursos-perdidos">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Curso</th>
                                    <th>Ingreso de nota finalizada</th>
                                    <th>Nota de Recuperación</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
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