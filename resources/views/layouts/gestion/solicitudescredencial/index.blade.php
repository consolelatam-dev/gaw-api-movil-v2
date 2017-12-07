<style type="text/css">
    #contenido-overflow{
          overflow-y: scroll;
          height: 400px;
    }
</style>

<div class="content bg-gray-lighter hidden-print">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Gestión <small>Soliictudes credencial</small> 
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Solicitudes credencial </li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>

<div class="content">
    <div class="block block-themed" id="inscripcion-block">
        <div class="block-header bg-flat-dark hidden-print">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#inscripcion-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title">Solicitudes credencial <span class="badge badge-success">7 nuevas</span> </h3>
        </div>
        <div class="block-content" id="content-index" hidden="">
            <ul class="nav nav-tabs nav-tabs-alt nav-justified" data-toggle="tabs" id="tab">
                <li class="active">
                    <a href="#solicitudespendientes" data-action="solicitudespendientes">Pendientes <span class="badge badge-success" id="cantidad_pendiente">3</span></a>
                </li>
                <li class="">
                    <a href="#solicitudesreenviadas" data-action="solicitudesreenviadas">Reenviados <span class="badge badge-info" id="cantdiad_reenviados">2</span></a>
                </li>
                <li class="">
                    <a href="#solicitudesasignadas" data-action="solicitudesasignadas">Asignados <span class="badge badge-warning" id="cantdiad_asignados">4</span> </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="solicitudespendientes" >
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped display responsive table-hover" width="100%" id="solicitudes_credencial-table">
                                <thead>
                                    <tr>
                                        <th>Código de solicitud</th>
                                        <th>Nombre completo</th>
                                        <th>Tipo de usuario</th>
                                        <th>Email</th>
                                        <th>Telefonos</th>
                                        <th>Identificación</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                        </table>        
                    </div>
                </div>
                <div class="tab-pane" id="solicitudesreenviadas" >
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped display responsive table-hover" width="100%" id="solicitudes-reenviados-table">
                                <thead>
                                    <tr>
                                        <th>Código de solicitud</th>
                                        <th>Nombre completo</th>
                                        <th>Tipo de usuario</th>
                                        <th>Email</th>
                                        <th>Telefonos</th>
                                        <th>Identificación</th>
                                        <th>Usuario Resolvio</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                        </table>        
                    </div>
                </div>
                <div class="tab-pane" id="solicitudesasignadas" >
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped display responsive table-hover" width="100%" id="solicitudes-asignadas-table">
                                <thead>
                                    <tr>
                                        <th>Código de solicitud</th>
                                        <th>Nombre completo</th>
                                        <th>Tipo de usuario</th>
                                        <th>Email</th>
                                        <th>Telefonos</th>
                                        <th>Identificación</th>
                                        <th>Usuario Resolvio</th>
                                        <th>Usuario Asignado</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                        </table>        
                    </div>
                </div>
            </div>
        </div>
        <div class="block-content" id="content-asignarusuario" hidden="">
        	<div class="row items-push">
                <div class="form-group col-sm-12 col-md-3 col-lg-3">
                  <div class="btn-group"> 
                    <button class="btn btn-md btn-info boton-regresar-index-solicitudes" type="button"><i class="fa fa-list-ul">Listado solicitudes</i></button>
                  </div>
                </div>
            </div>
            <div class="row">
                    <div class="col-sm-12 col-lg-4 col-md-4"  style="position: fixed ; z-index: 20px;">
                        <div class="block  block-bordered" >
                            <div class="block-header">
                                <h2 class="block-title text-center">Información de la solicitud</h2>
                            </div>
                            <div class="block-content" id="contenido-infomracion-alumno">
                                <div class="row">
                                  <div class="col-sm-12 col-lg-12 col-md-12">
                                  <address>
	                                    <strong>Código de solicitud: </strong> <span id="codigo_solicitud">CC232323</span><br>
	                                    <strong>Tipo de Usuario:</strong><span id="tipo_usuario"></span><br>
	                                    <hr style="border: 1px dashed green">
	                                    <strong>Nombre de usuario:</strong><span id="nombre"></span><br>
	                                    <strong>Identificación:</strong><span id="identificacion"></span><br>
	                                    <strong>Email:</strong><span id="email"></span><br>
	                                    <strong>Teléfonos:</strong><span id="telefonos"></span><br>
	                                    <strong>Fecha de nacimiento</strong><span id="fecha_nacimiento"></span>
                                  </address>
                                  <h5 class="text-center">Comentario Usuario</h5>
                                  <p class="text-justify" id="comentario_usuario"></p>
                                  <h5 class="text-center">Último comentario administración</h5>
                                  <p class="text-justify" id="comentrio_admin"></p>
                                  <br><br>
                                  </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-offset-5 col-md-offset-5 col-sm-offset-12">
                        <div class="block  block-bordered" >
                            <div class="block-header">
                                <h2 class="block-title text-center">Asignar usuario disponible
                            </div>
                            <div class="block-content">
                            	<!--<div class="alert alert-info">
                            		<strong>I</strong> El sistema busca a usuarios que tienen caracteristicas similares, si desea buscar otros , tiene el campo de busqueda.
                            	</div>-->
                                <!--  -->
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 col-lg-12">
                                        <form action="base_forms_elements.html" method="post"  id="form-busqueda-estudiante">
                                            <div class="form-group">
                                                <div class="col-md-4">
                                                   <div class="input group input-group-lg has-success">
                                                        <select class="form-control" name="tipobusqueda">
                                                            <option value="1">Identificación</option>
                                                            <option value="2">Correo electronico</option>
                                                            <option value="3">Nombre</option>
                                                        </select>
                                                   </div>
                                                </div>
                                                <div class="col-md-8">  
                                                    <div class="input-group input-group-lg has-success">
                                                        <input class="form-control" type="text" name="busqueda" placeholder="Buscar " id="input-buscar-estudiante">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-success" type="submit"><i class="fa fa-search"></i></button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>   
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12  col-md-12 col-lg-12">
                                        <div class="table-responsive">
                                            <table class="table table-striped" id="tabla-usuarios-coincidencia">
                                                <thead>
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Nombre</th>
                                                        <th>Email</th>
                                                        <th>Telefonos</th>
                                                        <th>Identificación</th>
                                                        <th>Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td colspan="5" id="paginate-usuarios"></td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-ver-informacioncompleta-usuario" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-warning">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Información completa usuario</h3>
                </div>
                <div class="block-content">
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-6">
                            <hr>
                            <h5 class="text-center">Usuario</h5>
                            <h5>Nombre: <small id="informacion-nombre-usuario">Cesar Poac morales</small></h5>
                            <h5>Edad: <small id="informacion-edad-usuario">20 años</small></h5>
                            <h5>Dirección: <small id="informacion-direccion-usuario">San antonio suchitepequez</small></h5>
                            <h5>Email: <small id="informacion-email-usuario">cesar.poac1@gmail.com</small></h5>
                            <h5>Telefonos: <small id="informacion-telefonos-usuario">9023-2323</small></h5>
                            <hr>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6" id="contendio-encargado" hidden="">
                            <hr>
                            <h5 class="text-center">Encargado</h5>
                            <h5>Nombre: <small id="informacion-nombre-encargado">Cesar Poac morales</small></h5>
                            <h5>Edad: <small id="informacion-edad-encargado">20 años</small></h5>
                            <h5>Dirección: <small id="informacion-direccion-encargado">San antonio suchitepequez</small></h5>
                            <h5>Email: <small id="informacion-email-encargado">cesar.poac1@gmail.com</small></h5>
                            <h5>Telefonos: <small id="informacion-telefonos-encargado">9023-2323</small></h5>
                            <hr>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class=" table-responsive">
                                <table class="table table-striped" id="tabla-hijos-encargado" hidden="">
                                    <thead>
                                        <tr class="warning">
                                            <th colspan="5" class="text-center">Hijos</th>
                                        </tr>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nombre</th>
                                            <th>Edad</th>
                                            <th>Email</th>
                                            <th>Telefonos</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>  
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="table-responsive">
                                <table class="table table-striped" id="tabla-historial-estudiante" hidden="">
                                    <thead>
                                        <tr>
                                            <tr class="warning">
                                                <th colspan="4" class="text-center">Historial</th>
                                            </tr>
                                        </tr>
                                        <tr>
                                            <th>No.</th>
                                            <th>Grado</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modal-asignar-usuario-solicitud" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Asignar usuario a <span id="nombreusuario"> </span></h3>
                </div>
                <div class="block-content"> 
                    <form class="js-validation-add form-horizontal push-10-t" id="form-asignar-usuario-solicitud" role="form" method="POST" action="{{url('ws/web/resolversolicitudcredencial')}}" name="form-asignar-usuario-solicitud">
                          <input type="hidden" name="idusuarioasignar" id="idusuarioasignar">
                          <div class="form-group">
                              <label>Comentario administración</label>
                              <textarea class="form-control" placeholder="Ingrese un comentario" name="comentario_admin"></textarea>
                          </div>
                          <div class="form-group">
                              <label>Estado</label>
                              <select class="form-control" name="estadosolicitud">
                                  <option value="2">Sin resolver</option>
                                  <option value="4">Resuelto</option>
                                  <option value="6">Anulado</option>
                              </select>
                          </div>    
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button class="btn btn-success" id="boton-resolver-solicitud" data-loading-text="Procesando solicitud.." type="submit" form="form-asignar-usuario-solicitud">Resolver solicitud</button>
            </div>
        </div>
    </div>
</div>

@include('layouts.usuarios.estudiantes.edit')
@include('layouts.encargados.edit')

<script src="{{ asset('app/js/gestion/solicitudescredencial.js') }}"></script>