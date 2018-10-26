<style type="text/css">
    #cargoscambiaralumnostable tr {
		width: 100%;
		display: inline-table;
		height:12px;
		table-layout: fixed;
		  
	}

	#cargoscambiaralumnostable{
		 height:300px; 
		 display: -moz-groupbox;
	}
	#cargoscambiaralumnostable tbody{
		  overflow-y: scroll;
		  height: 200px;
		  position: absolute;
	}
</style>

<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">

                Grados del ciclo  
                 @if(Session::get('idciclosxgradosensesion'))      
                 	 <input type="hidden" id="idciclo" value="{{Session::get('idciclosxgradosensesion')['id']}}">
                 	 {{Session::get('idciclosxgradosensesion')['ciclo']}} 	
            	 @endif
            	  <small>Catalogos</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Grados del ciclo </li>
                <li><a class="link-effect" href="#/ciclos">Ciclos</a></li>
            </ol>
        </div>
    </div>
</div>

<div class="content">
    <div class="block block-themed" id="ContenidoGradosXciclos">
        <div class="block-header bg-flat-dark">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#ContenidoGradosXciclos','fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen "></i> </button>
                </li>
            </ul>
            <h1 class="block-title text-center">Asignaciones ciclos a grados</h1>
        </div>
        <div class="block-content">
          <div class="row items-push">
                <div class="btn-group">
                    <a class="btn btn-info" href="#/ciclos"><i class="fa fa-arrow-circle-left"></i></a>
                    <button class="btn btn-md btn-success" data-toggle="modal" data-target="#modal-add-gradosxciclo" type="button"><i class="fa fa-plus"> Nuevo</i></button>
                    <button class="btn btn-md btn-warning" id="boton-abrir-modal-cambiarcargosxciclo"><i class="fa fa-pencil"> Cambiar monto de pagos por grado</i></button>

                </div>
            </div>
            <table class="table table-bordered table-striped js-dataTable-full display responsive table-hover" width="100%" id="gradosxciclo-table">
               <thead>
                     <tr>
                        <th class="text-center">#</th>
                        <th>Grado</th>
                        <th class="text-center hidden-xs">Limite estudiantes</th>
                        <th class="hidden-xs hidden-sm">Visibilidad</th>
                        <th class="hidden-xs hidden-sm hidden-md">Cargos</th>
                        <th class="text-center">Acciones</th>
                    </tr>
               </thead>
            </table>
        </div>
    </div>
</div>
@include('layouts.catalogos.gradosxciclo.add')
@include('layouts.catalogos.gradosxciclo.edit')
@include('layouts.catalogos.gradosxciclo.delete')
@include('layouts.catalogos.gradosxciclo.editarcargosxgrado')


<script src="{{ asset('app/js/gradosxciclo/index.js') }}"></script>
<script src="{{ asset('assets/js/pages/base_tables_datatables.js') }}"></script>