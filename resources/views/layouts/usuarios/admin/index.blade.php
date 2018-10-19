<!-- Page Header -->
<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Usuario <small>Administrador.</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Admin</li>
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
    <div class="block block-themed" id="admin-block">
        <div class="block-header bg-flat-dark">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#admin-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title text-center">Administradores</h3>
        </div>
        <div class="block-content">
            <div class="row items-push">
                <div class="col-xs-2">
                    <button class="btn btn-minw btn-success" data-toggle="modal" data-target="#modal-add" type="button"><i class="fa fa-plus"> Nuevo</i></button>
                </div>
            </div>
            <table class="table table-bordered table-striped js-dataTable-full display responsive table-hover" width="100%" id="admin-table">
            	<thead>
            		<tr>
            			<th class="text-center">#</th>
            			<th>Nombres</th >
                        <th class="hidden-xs hidden-sm">Teléfono</th>
            			<th class="hidden-xs hidden-sm hidden-md">Email</th>
            			<th class="hidden-xs hidden-sm">Dirección</th>
            			<th class="text-center">Acciones</th>
            		</tr>
            	</thead>
            </table>
        </div>
    </div>
    <!-- END My Block -->
</div>
<!-- END Page Content -->

@include('layouts.usuarios.admin.add')
@include('layouts.usuarios.admin.edit')
@include('layouts.usuarios.admin.delete')

<!--Script-->
<!--<script src="asset('app/js/user.admin.js')"></script>-->
<script src="{{ asset('app/js/admin/index.js') }}"></script>
<script src="{{ asset('assets/js/pages/base_tables_datatables.js') }}"></script>
