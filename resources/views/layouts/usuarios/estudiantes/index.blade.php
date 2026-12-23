
<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Estudiantes 
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Estudiantes</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>


<div class="content">
    <div class="block block-themed" id="estudiantes-block">
        <div class="block-header bg-flat-dark">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#estudiantes-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title text-center">Estudiantes</h3>
        </div>
        <div class="block-content">
            <div class="row items-push">
                <div class="col-xs-2">
                    <button class="btn btn-minw btn-success" data-toggle="modal" data-target="#modal-add-estudiante" type="button"><i class="fa fa-plus"> Nuevo</i></button>
                </div>
            </div>
            <table class="table table-bordered table-striped js-dataTable-full display responsive table-hover" width="100%" id="estudiantes-table">
            	<thead>
            		<tr>
            			<th class="text-center">#</th>
            			<th>Nombres</th >
                        <th class="hidden-xs hidden-sm">teléfono</th>
            			<th class="hidden-xs hidden-sm hidden-md">Email</th>
            			<th class="hidden-xs hidden-sm">Dirección</th>
            			<th class="text-center">Acciones</th>
            		</tr>
            	</thead>
            </table>
        </div>
    </div>
</div>
@include('layouts.usuarios.estudiantes.add')
@include('layouts.usuarios.estudiantes.edit')
@include('layouts.usuarios.estudiantes.delete')
@include('layouts.usuarios.enlacedeclave')

<script src="{{ asset('app/js/estudiantes/index.js') }}?version={{ config('version.numero') }}"></script>
<script src="{{ asset('assets/js/pages/base_tables_datatables.js') }}"></script>
