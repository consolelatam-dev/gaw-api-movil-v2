<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Tipo de faltas <small>Administrador.</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Tipo de faltas</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="content">
    <div class="block block-themed" id="tipodefaltas-block">
        <div class="block-header bg-flat-dark">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#tipodefaltas-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title text-center">Tipo de faltas</h3>
        </div>
        <div class="block-content">
            <div class="row items-push">
                <div class="col-xs-2">
                    <button class="btn btn-minw btn-success" data-toggle="modal" data-target="#modal-add-tipofalta" type="button"><i class="fa fa-plus"> Nuevo</i></button>
                </div>
            </div>
            <table class="table table-bordered table-striped js-dataTable-full display responsive" width="100%" id="tipodefaltas-table">
            	<thead>
            		<tr>
            			<th class="text-center hidden-xs">#</th>
            			<th class="hidden-xs">Infracción</th>
                        <th class="text-center hidden-xs">Sanción</th>
                        <th class="text-center hidden-xs">Nivel</th>
                        <th class="hidden-xs">Estado</th>
            		</tr>
            	</thead>
            </table>
        </div>
    </div>
</div>
@include('layouts.catalogos.tipofaltas.add')
@include('layouts.catalogos.tipofaltas.edit')
@include('layouts.catalogos.tipofaltas.delete')

<script src="{{ asset('app/js/tipofaltas/index.js') }}"></script>
<script src="{{ asset('assets/js/pages/base_tables_datatables.js') }}"></script>
