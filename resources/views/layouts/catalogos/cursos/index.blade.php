<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                cursos <small>Administrador.</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>cursos</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="content">
    <div class="block block-themed" id="cursos-block">
        <div class="block-header bg-flat-dark">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#cursos-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title text-center">cursos</h3>
        </div>
        <div class="block-content">
            <div class="row items-push">
                <div class="col-xs-2">
                    <button class="btn btn-minw btn-success" data-toggle="modal" data-target="#modal-add-curso" type="button"><i class="fa fa-plus"> Nuevo</i></button>
                </div>
            </div>
            <table class="table table-bordered table-striped js-dataTable-full display responsive table-hover" width="100%" id="cursos-table">
            	<thead>
            		<tr>
            			<th class="text-center">#</th>
                        <th>Nombre</th>
                        <th>Suma promedio</th>
            			<th class="text-center hidden-xs">Activo</th>
                        <th class="text-center">Acciones</th>
            		</tr>
            	</thead>
            </table>
        </div>
    </div>
</div>

@include('layouts.catalogos.cursos.add')
@include('layouts.catalogos.cursos.edit')

@include('layouts.catalogos.cursos.delete')
<script src="{{ asset('app/js/cursos/index.js') }}"></script>
<script src="{{ asset('assets/js/pages/base_tables_datatables.js') }}"></script>
