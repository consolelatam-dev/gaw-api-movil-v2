<!-- Page Header -->
<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Cajas <small>Administrador.</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>cajas</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="content">
    <div class="block block-themed" id="cajas-block">
        <div class="block-header bg-flat-dark">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#cajas-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title">Cajas</h3>
        </div>
        <div class="block-content" id="contenido-cajeros">
            <div class="row items-push">
                <div class="col-xs-1">
                    <button class="btn btn-info" id="boton-verusuariosposiblesasercajeros"><i class="fa fa-list-ul"></i> Usuarios</button>
                </div>
                <!--<div class="col-xs-2">
                    <button class="btn btn-success"  type="button" id="boton-abrir-modal-cierrecajageneral"><i class="si si-lock"> Cierre de caja General</i></button>
                </div>-->
                
            </div>
            <table class="table table-bordered table-striped js-dataTable-full display responsive table-hover"  width="100%" id="cajeros-table">
            	<thead>
            		<tr>
                        <th></th>
            			<th>Cajero</th >
                        <th class="text-center hidden-xs">Estado</th >
                        <th class="hidden-xs hidden-sm">Autorizó</th >
                        <th class="hidden-xs hidden-sm">Codigo</th >
                        <th class="hidden-xs hidden-sm">Fecha</th >
                        <th class="text-center">Acciones</th >
                        
            		</tr>
            	</thead>
            </table>      
        </div>
        @include('layouts.catalogos.cajas.administradoresysecretarias')        
    </div>
</div>

<script id="details-template" type="text/x-handlebars-template">
    
    <table class="table details-table table-bordered table-striped js-dataTable-full display responsive table-hover wrap" width="100%" id="sesiones-@{{user_id}}">
        <thead>
        <tr class="info">
            <th>Sesión</th>
            <th class="text-center hidden-xs">Estado</th>
            <th class="text-center">Acciones</th>
        </tr>
        </thead>
    </table>
</script>
@include('layouts.catalogos.cajas.cambiarclavecajero')
@include('layouts.catalogos.cajas.habilitarodesabilitarcaja')
@include('layouts.catalogos.cajas.cerrarcajaporsesion')
@include('layouts.catalogos.cajas.cerrarcajaengeneral')
@include('layouts.catalogos.cajas.verinformacionsesion')

<script src="{{ asset('assets/js/pages/datatables-subdatatables.js') }}"></script>
<script src="{{ asset('app/js/cajas/index.js') }}"></script>