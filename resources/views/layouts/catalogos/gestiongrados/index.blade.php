<style type="text/css">
    .mix {
        display: none;
    }

    .list-curso-grado {
        height: 220px;
        overflow-y: scroll;
    }
</style>
<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Gestion <small>Grados.</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Gestion grados</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="content">
    <div class="block block-bordered block-themed">
        <div class="block-header  bg-flat-dark">
            <h2 class="block-title text-center">Gestión de los grados activos</h2>
        </div>
        <div class="block-content" id="grado-seleccionado">
            <div class="alert alert-danger">
                <h4><strong><i class="fa fa-info"></i> Información</strong></h4>
                <h5>¡Módulo de recuperación esta listo! , Si en la lista de cursos aparece un botón rojo , eso quiere
                    decir que en su curso, un estudiante esta en recuperación o perdió el grado. Es necesario que hayas
                    finalizado el ingreso de notas y que los demás maestros hayan finalizado el ingreso de notas en los
                    cursos que comparten grado con tigo. (Click en el botón Rojo para continuar).</h5>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group">
                        <div class="col-xs-12">
                            <div class="form-material success-material">
                                <select class="form-control" name="ciclo_id" id="ciclo_id" style="width: 100%;"
                                    data-placeholder="Seleccione un ciclo">
                                </select>
                                <label for="ciclo_id">Seleccione ciclo</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <div class="col-xs-12">
                            <div class="form-material success-material">
                                <select class="form-control" name="lst-grados-activos" id="lst-grados-activos" style="width:100%;" >
                                </select>
                                <label for="lst-grados-activos">Seleccione grado</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="block-content" id="container">
                        <div class="row" id="content-grado">

                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.catalogos.gestiongrados.asignacioncursosagrado')
        @include('layouts.catalogos.gestiongrados.asignacionnotasaestudiantes')
        @include('layouts.catalogos.gestiongrados.asignacionrecuperacionesaestudiantes')
    </div>
</div>

<!-- ..Modales.. -->

<!-- Assign docente to curso -->
<div class="modal fade" id="modal-assign-docente-curso" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Asignar docente a curso <span
                            id="nombre"></span></h3>
                </div>
                <div class="block-content">
                    <form class="form-horizontal push-10-t" id="form-assign-docente-curso" role="form"
                        name="form-assign-docente-curso">
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <select class="form-control" style="width:100%"
                                        data-placeholder="Seleccione un docente " name="user_id"
                                        id="user_id"></select>
                                    <label for="user_id">Docente</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-add" class="btn btn-sm btn-success" type="button"
                    aria-hidden="true"><i class="fa fa-save"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
<!-- End modal assign docente to curso -->

<!-- Modal updating docente to curso -->
<div class="modal fade" id="modal-edit-docente-curso" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Editar Asignacion docente a curso <span
                            id="nombre"></span></h3>
                </div>
                <div class="block-content">
                    <form class="form-horizontal push-10-t" id="form-edit-docente-curso" role="form"
                        name="form-edit-docente-curso">
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <select class="form-control" style="width:100%"
                                        data-placeholder="Seleccione un docente " name="user_id"
                                        id="docente_id"></select>
                                    <label for="docente_id">Docente</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-edit" class="btn btn-sm btn-info" type="button"
                    aria-hidden="true"><i class="fa fa-check"></i> Actualizar</button>
            </div>
        </div>
    </div>
</div>
<!-- End modal updating docente to curso-->

<script src="{{asset('app/js/gestiongrados/index.js')}}?version={{ config('version.numero') }}"></script>