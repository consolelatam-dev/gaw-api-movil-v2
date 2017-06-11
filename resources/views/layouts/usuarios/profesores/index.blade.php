<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                profesores <small>Administrador.</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Profesores</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="content">
    <div class="block block-themed" id="profesores-block">
        <div class="block-header bg-flat-dark">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#profesores-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title">profesores</h3>
        </div>
        <div class="block-content">
            <div class="row items-push">
                <div class="col-xs-2">
                    <button class="btn btn-minw btn-success" data-toggle="modal" data-target="#modal-add-profesor" type="button"><i class="fa fa-plus"> Nuevo</i></button>
                </div>
            </div>
            <div class="row item-push">
              <div class="col-md-12"> 
                 <div class="block">
                        <table class="table table-bordered table-striped   table-hover" id="profesores-table">
                        	<thead>
                        		<tr>
                        			<th class="text-center hidden-xs">#</th>
                        			<th class="text-center hidden-xs">Nombres</th >
                                    <th class="hidden-xs ">Teléfono</th>
                        			<th class="hidden-xs">Email</th>
                        			<th class="hidden-xs">Dirección</th>
                        			<th class="text-center">Acciones</th>
                        		</tr>
                        	</thead>
                        </table>
                  </div>
              </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.usuarios.profesores.add')
@include('layouts.usuarios.profesores.edit')
@include('layouts.usuarios.profesores.delete')

<script src="{{ asset('app/js/profesores/index.js') }}"></script>
<script src="{{ asset('assets/js/pages/base_tables_datatables.js') }}"></script>
