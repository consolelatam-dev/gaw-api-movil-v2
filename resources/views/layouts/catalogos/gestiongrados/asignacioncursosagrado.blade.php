    <style>
    	#cursosactivos{
    		height: 255px;
    		overflow-y: scroll;
    	}
    	#cursosdelgrado{
    		height: 220px;
    		overflow-y: scroll;
    	}

    </style>
    <div class="block-content" id="content-asignacioncursosagrado" hidden="">
    		<div class="row items-push">
                <div class="form-group col-sm-12 col-md-3 col-lg-3">
                  <div class="btn-group"> 
                      <button class="btn btn-md btn-info" type="button" id="boton-iragradosdelciclo"><i class="fa fa-list-ul"> Grados</i></button>
                  </div>
                </div>
            </div>
    		<h2 class="text-center font-w300 push-20 administrar-nombregrado">Administrar cursos de grado Bachiller en computación</h2>
			<div class="row">
				<div class="col-sm-12 col-md-6 col-lg-6 col-xs-6">
					<div class="block block-bordered block-themed">
						<div class="block-header bg-flat-light">
							<h2 class="block-title text-center">Cursos displonibles</h2>
						</div>
						<div class="block-content">
                            <input type="text" class="form-control" placeholder="Busque un curso" id="busquedadecursosdisponibles"><br>
							<ul class="list-group" id="cursosactivos" data-contenido="cursosactivos">
								
							</ul>
						</div>
					</div>
				</div>
				<div class="col-sm-12 col-md-6 col-lg-6 col-xs-6">
					<div class="block block-bordered block-themed">
						<div class="block-header bg-flat-light">
							<h2 class="block-title text-center administrar-nombregrado">Cursos baciller industrial</h2>
						</div>
						<div class="block-content">
                             <input type="text" name="" class="form-control" placeholder="Busque un curso" id="busquedadecursosdelgrado"><br>
							<ul class="list-group" id="cursosdelgrado" data-contenido="cursosdelgrado">
								
							</ul>
							<div id="contenidobotonparaasignarcursosalgrado" hidden="">
								<center><button class="btn btn-success" id="boton-guardarcursosdelgrado">Guardar<i class="fa fa-send"></i></button></center>
							</div>
						</div>
					</div>
				</div>
			</div>
    </div>

    <div class="modal fade" id="modal-habilitarodesabilitar-curso" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="block block-themed block-transparent remove-margin-b">
                    <div class="block-header  " id="modal-habilitarodesabilitar-curso-cabecera">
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
                        <button class="btn " type="button" id="Boton-habilitarodesabilitar-curso-boton" data-loading-text="Cambiando estado.."  autocomplete="off">Cambiar Estado</button>
                    </div>
                 </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-delete-curso-de-grado" tabindex="-1" role="dialog" aria-hidden="true">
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
                        <form id="form-delete-curso-de-grado" name="form-delete-curso-de-grado" method="DELETE" action="{{url('crud/docentecursos')}}">
                            {{ csrf_field() }}
                        </form>
                        <h1><p class="text-danger text-center">¿Desea eliminar el registro?</p></h1>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                    <button id="btn-eliminar" class="btn btn-sm btn-danger" type="submit" form="form-delete-curso-de-grado" ><i class="fa fa-check"></i> Eliminar</button>
                </div>
            </div>
        </div>  
    </div>

