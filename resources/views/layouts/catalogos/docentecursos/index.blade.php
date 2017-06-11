<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">

                 Docentes en el curso
                 @if(Session::get('docentecursosensesion'))      
                 	 <input type="hidden" id="idcurso" value="{{Session::get('docentecursosensesion')['id']}}">
                 	 {{Session::get('docentecursosensesion')['nombre']}} 	
            	 @endif
            	  <small>Catalogos</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Docentes </li>
                <li><a class="link-effect" href="#/ciclos">Ciclos</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="content">
    <div class="block block-themed" id="docentecursos">
        <div class="block-header bg-flat-dark">
            <ul class="block-options">
                <li>
                    <a href="#/ciclos" class="text-white"><i class="si si-action-undo fa-2x"></i></a>
                </li>
                <li>
                    <button type="button" onclick="App.blocks('#docentecursos','fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen fa-2x"></i> </button>
                </li>
            </ul>
            <h1 class="block-title text-center">Docentes cursos</h1>
        </div>
        <div class="block-content">
          <div class="row items-push">
                <div class="col-xs-2">
                    <button class="btn btn-md btn-success" data-toggle="modal" data-target="#modal-add-docentecursos" type="button"><i class="fa fa-plus"> Nuevo</i></button>
                </div>
            </div>
          <div class="table-responsive">  
            <table class="table table-bordered table-striped" width="100%" id="docentecursos-table">
               <thead>
                     <tr>
                        <th class="text-center hidden-xs">#</th>
                        <th>Docente</th>
                        <th>Grado</th>
                        <th>Curso</th>
                        <th>Acciones</th>
                    </tr>
               </thead>
            </table>
          </div>
        </div>
    </div>
</div>
@include('layouts.catalogos.docentecursos.add')
@include('layouts.catalogos.docentecursos.edit')
@include('layouts.catalogos.docentecursos.delete')

<script src="{{ asset('app/js/docentecursos/index.js') }}"></script>
<script src="{{ asset('assets/js/pages/base_tables_datatables.js') }}"></script>
