<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Departamentos <small>Administrador.</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Departamentos</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="content">
    <div class="block block-themed" id="departamentos-block">
        <div class="block-header bg-flat-dark">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#departamentos-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title">departamentos</h3>
        </div>
        <div class="block-content">
            <div class="row items-push">
                <div class="col-xs-12 ">
                    <button class="btn btn-success" data-toggle="modal" data-target="#modal-add-departamento" type="button"><i class="fa fa-plus"> Nuevo</i></button>
                </div>
            </div>
            <table class="table table-bordered table-striped js-dataTable-full display responsive" width="100%" id="departamentos-table">
                <thead>
                    <tr>
                        <th class="text-center hidden-xs">#</th>
                        <th class="hidden-xs">Nombre</th >
                        <th class="hidden-xs">
                            Acciones
                        </th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

@include('layouts.catalogos.departamentos.add')
@include('layouts.catalogos.departamentos.edit')
@include('layouts.catalogos.departamentos.delete')

<script src="{{ asset('app/js/departamentos/index.js') }}"></script>
<script src="{{ asset('assets/js/pages/base_tables_datatables.js') }}"></script>
