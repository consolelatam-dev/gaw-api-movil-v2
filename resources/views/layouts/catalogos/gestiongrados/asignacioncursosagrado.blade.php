    <style>
    	#cursos-activos{
    		height: 255px;
    		overflow-y: scroll;
    	}
    	#cursos-grado{
    		height: 220px;
    		overflow-y: scroll;
    	}

    </style>
    <div class="block-content" id="content-assign-cursos-agrado" hidden="">
    		<div class="row items-push">
                <div class="form-group col-sm-12 col-md-3 col-lg-3">
                  <div class="btn-group"> 
                      <button class="btn btn-md btn-info btn-content-grado" type="button"><i class="fa fa-list-ul"> Grado</i></button>
                  </div>
                </div>
            </div>
    		<h2 class="text-center font-w300 push-20 nombre-grado">Administrar cursos de grado Bachiller en computación</h2>
			<div class="row">
				<div class="col-sm-12 col-md-6 col-lg-6 col-xs-6">
					<div class="block block-bordered block-themed">
						<div class="block-header bg-flat-light">
							<h2 class="block-title text-center">Cursos displonibles</h2>
						</div>
						<div class="block-content">
                            <input type="text" class="form-control" placeholder="Busque un curso" id="search-cursos-disponibles"><br>
							<ul class="list-group" id="cursos-activos" data-contenido="cursos-activos">
								
							</ul>
						</div>
					</div>
				</div>
				<div class="col-sm-12 col-md-6 col-lg-6 col-xs-6">
					<div class="block block-bordered block-themed">
						<div class="block-header bg-flat-light">
							<h2 class="block-title text-center nombre-grado">Cursos baciller industrial</h2>
						</div>
						<div class="block-content">
                             <input type="text" name="" class="form-control" placeholder="Busque un curso" id="search-cursos-grado"><br>
							<ul class="list-group" id="cursos-grado" data-contenido="cursos-grado">
								
							</ul>
							<div id="content-btn-assign-curso-grado" hidden="" style="margin-bottom: 10px;">
								<center><button class="btn btn-success" id="btn-save-cursos-grado"><i class="fa fa-save"></i> Guardar</button></center>
							</div>
						</div>
					</div>
				</div>
			</div>
    </div>

    <div class="modal fade" id="modal-habilitar-desabilitar-curso" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="block block-themed block-transparent remove-margin-b">
                    <div class="block-header  " id="modal-habilitar-desabilitar-curso-cabecera">
                        <ul class="block-options">
                            <li>
                                <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                            </li>
                        </ul>
                        <h3 class="block-title text-center">Habilitar/Desabilitar Curso </h3>
                    </div>
                    <div class="block-content block-content-full block-content-narrow">
                        <h1 class="h2 font-w600 push-30-t push-5 text-center"> Habilitar o Desbilitar curso  </h1>
                    </div>                   
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                        <button class="btn " type="button" id="btn-habilitar-desabilitar-curso-boton" data-loading-text="Cambiando estado.."  autocomplete="off">Cambiar Estado</button>
                    </div>
                 </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-delete-curso-grado" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="block block-themed block-transparent remove-margin-b">
                    <div class="block-header bg-danger">
                        <ul class="block-options">
                            <li>
                                <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                            </li>
                        </ul>
                        <h3 class="block-title text-center">Eliminar Curso</h3>
                    </div>
                    <div class="block-content">
                        <form id="form-delete-curso-grado" name="form-delete-curso-grado" method="DELETE" action="{{url('crud/docentecursos')}}">
                            {{ csrf_field() }}
                        </form>
                        <h1><p class="text-danger text-center">¿Desea eliminar el registro?</p></h1>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                    <button id="btn-eliminar" class="btn btn-sm btn-danger" type="submit" form="form-delete-curso-grado" ><i class="fa fa-check"></i> Eliminar</button>
                </div>
            </div>
        </div>  
    </div>

