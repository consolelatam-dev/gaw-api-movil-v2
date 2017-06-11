<!-- Page Header -->
<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                jornadas <small>Administrador.</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Jornadas</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>
<!-- END Page Header -->

<!-- Side Content -->

<!-- Page Content -->
<div class="content">
    <!-- My Block -->
    <div class="block block-themed" id="jornadas-block">
        <div class="block-header bg-flat-dark">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#jornadas-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title">jornadas</h3>
        </div>
        <div class="block-content">
            <div class="row items-push">
                <div class="col-xs-2">
                    <button class="btn btn-success" data-toggle="modal" data-target="#modal-add-jornada" type="button"><i class="fa fa-plus"> Nuevo</i></button>
                </div>
            </div>
            <table class="table table-bordered table-striped js-dataTable-full display responsive" width="100%" id="jornadas-table">
            	<thead>
            		<tr>
            			<th class="text-center hidden-xs" width="10%">#</th>
            			<th class="hidden-xs" width="70%">Descripción</th>
                        <th class="hidden-xs" width="20%">Acciones</th>
            		</tr>
            	</thead>
            </table>
        </div>
    </div>
    <!-- END My Block -->
</div>
@include('layouts.catalogos.jornadas.add')
@include('layouts.catalogos.jornadas.edit')
@include('layouts.catalogos.jornadas.delete')

<!--Script-->
<!--<script src="asset('app/js/user.admin.js')"></script>-->
<script src="{{ asset('app/js/jornadas/index.js') }}"></script>
<script src="{{ asset('assets/js/pages/base_tables_datatables.js') }}"></script>

