<style type="text/css">
    #card-student #avatar-student{
        margin-top: 25px;
    }
    #card-student #avatar-student img {
        {{--  width: 90px;  --}}
    }
    #card-student #informacion-alumno-barcode{
        margin-top: 10px;
    }
    #card-student #informacion-alumno-sexo{
        margin-bottom: 10px;
    }
</style>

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
                    <h2 class="block-title text-center">Información de Estudiante y Encargados</h2>
                </div>
                <div class="block-content" id="contenido-informacion-alumno" >
                    
                    <div class="row border border-primary" id="card-student">
                        <div class="col-sm-4 col-md-4 col-lg-4">
                            <div class="row items-push js-gallery" id="avatar-student">
                                <div class="col-sm-12 col-md-12 col-lg-12 animated fadeIn">
                                    <a class="img-link img-thumb" href="" id="informacion-alumno-link">
                                        <img class="img-avatar img-avatar128" id="informacion-alumno-foto">
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-8 col-lg-8">
                            <div id="informacion-alumno-barcode"></div>
                            <small class="text-muted">ID</small>
                            <h6 id="informacion-alumno-codigo"></h6>
                            <small class="text-muted">Estudiante</small>
                            <h6 id="informacion-alumno-nombre_completo"></h6>
                            <small class="text-muted">Edad </small> 
                            <h6 id="informacion-alumno-edad"></h6>
                            <small class="text-muted">Genero </small> 
                            <h6 id="informacion-alumno-sexo"></h6>
                        </div>
                    </div>
                    <div class="row" style="background-color: #f9f9f9;opacity:0.8;">
                        <div class="col-sm-12">                                      
                            <address>
                                <span class="fa fa-map-marker"></span><small> Dirección</small>
                                <h5 id="informacion-alumno-direccion"></h5>
                                <span class="fa fa-phone"</span><small> Teléfonos </small> 
                                <div id="informacion-alumno-telefonos" style="display: block;"></div>
                                <span class="fa fa-envelope"></span><small> Email </small> <br/>
                                <strong id="informacion-alumno-email"> </strong>
                            </address>
                        </div>
                    </div>
                    <div class="row">
                        <button class="btn btn-info btn-sm" type="button" id="informacion-alumno-id" title="Editar datos del estudiante"><span class="fa fa-pencil"></span> Editar</button>
                        <button class="btn btn-default btn-sm" type="button" id="print-card-estudent" title="Imprimir carnet del estudiante"><span class="fa fa-print"></span> Imprimir</button>
                    </div>

                    <div class="row">
                        <table class="table table-hover" id="table-parents-student">
                            <thead>
                                <tr>
                                    <th style="width: 25%;">Nombre</th>
                                    <th style="width: 25%;">Teléfono</th>
                                    <th class="hidden-xs hidden-sm hidden-md" style="width: 20%;">Relación</th>
                                    <th class="hidden-xs hidden-sm hidden-md" style="width: 20%;">Detalle</th>
                                    <th style="width: 10%;"></th>
                                </tr>
                            </thead>
                            <tbody> 
                            </tbody>
                        </table>
                    </div>
                    <div class="row" style="margin-bottom: 5px;">
                        <button class="btn btn-info btn-sm" type="button" id="informacion-alumno-btn-asocc-parent" title="Agregar familiar o encargado del estudiante"><span class="fa fa-users"></span> Asociar</button>
                        <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#modal-add-parent" type="button"><span class="fa fa-user-plus"> Nuevo</span></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-lg-6 col-md-6">
            <div class="block  block-bordered" >
                <div class="block-header">
                    <h3 class="block-title text-center">Información de la Inscripción</h3>
                </div>
                <div class="block-content">
                  <form class="form" name="form-add-inscripcion" id="form-add-inscripcion" method="POST" action="{{ url('ws/web/inscribirestudiante') }}">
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
                        <div class="row" style="margin-bottom: 5px;">
                            <!--<button class="btn btn-success btn-sm" type="submit" id="boton-inscribir" data-loading-text="Inscribiendo al estudiante ..." title="Inscribir estudiante"><i class="fa fa-check"></i> Inscripción {{ session()->get('ciclo')->ciclo }} </button>-->

                            <a class="btn btn-success btn-sm" href="#modal-confirm-inscripcion" data-toggle="modal"  data-loading-text="Inscribiendo al estudiante ..." title="Inscribir estudiante"><i class="fa fa-check"></i> Inscripción {{ session()->get('ciclo')->ciclo }} </a>
                        </div>
                  </form>
                  <div class="row">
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
                  <div class="row" style="margin-bottom: 5px;">
                    <button class="btn btn-info btn-sm" type="button" id="student-statement" title="Imprimir estado de cuenta del estudiante"><span class="fa fa-print"></span> Estado de cuenta</button>
                  </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-confirm-inscripcion" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form class="form" name="form-confirm-inscripcion" id="form-confirm-inscripcion" ">
                <div class="block block-themed block-transparent remove-margin-b">
                    <div class="block-header bg-success">
                        <ul class="block-options">
                            <li>
                                <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                            </li>
                        </ul>
                        <h3 class="block-title text-center">Inscripcion del estudiante</h3>
                    </div>
                    <div class="block-content">
                            {{ csrf_field() }}
                        <h1><p class="text-info text-center">¿Inscribir en el ciclo {{ session()->get('ciclo')->ciclo }}?</p></h1>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                    <button class="btn btn-success btn-sm" type="submit" id="boton-inscribir" data-loading-text="Inscribiendo al estudiante ..." title="Inscribir estudiante"><i class="fa fa-check"></i> Inscripción {{ session()->get('ciclo')->ciclo }} </button>
                </div>
            </form>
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
                            <!--<p class="text-danger"><em>Si el estudiante no  gano la cantidad minima de cursos a perder, el sistema optara por perdido el ciclo escolar del estudiante. Queda a disposición del establecimiento y del usuario <strong>{{Auth::user()->nombre_completo}} </strong> permitir que el estudiante ingrese a un grado de alto nivel. </em><br>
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
                result.records.forEach(function(value){
                     optciclo += '<option value='+value.id+'>'+value.gradocompleto+'</option>';
                });
                $('#ciclo_grado_id').html(optciclo);
            }
        },$('#ciclo_grado_id').select2());

    }());
</script>
