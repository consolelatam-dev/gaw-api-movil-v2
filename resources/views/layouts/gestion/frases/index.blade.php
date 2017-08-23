<!-- Page Header -->
<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Frases <small>Docente.</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Frases</li>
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
    <div class="block block-themed" id="frases-block">
        <div class="block-header bg-flat-dark">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#frases-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title">Frases</h3>
        </div>
        <div class="block-content">
            <div class="row items-push">
                <div class="col-xs-2">
                    <button class="btn btn-minw btn-success" data-toggle="modal" data-target="#modal-add-frase" type="button"><i class="fa fa-plus"> Nuevo</i></button>
                </div>
            </div>
            <table class="table table-bordered table-striped js-dataTable-full display responsive" width="100%" id="frases-table">
            	<thead>
            		<tr>
            			<th class="text-center hidden-xs">#</th>
            			<th class="hidden-xs">Frase</th>
            			<th class="hidden-xs">Autor</th>
            			<th class="text-center hidden-xs">Acciones</th>
            		</tr>
            	</thead>
            </table>
        </div>
    </div>
    <!-- END My Block -->
</div>
<!-- END Page Content -->
@include('layouts.gestion.frases.add')
@include('layouts.gestion.frases.edit')
@include('layouts.gestion.frases.delete')

<!--Script-->
<!--<script src="asset('app/js/user.admin.js')"></script>-->
<script src="{{ asset('app/js/frases/index.js') }}"></script>
<script src="{{ asset('assets/js/pages/base_tables_datatables.js') }}"></script>

