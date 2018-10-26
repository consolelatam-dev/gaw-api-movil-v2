<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">

                 Pagos del grado  
                 @if(Session::get('cargosxgradoensesion'))      
                 	 <input type="hidden" id="grado_id" value="{{Session::get('cargosxgradoensesion')['idgrado']}}">
                     <input type="hidden" id="ciclo_id" value="{{Session::get('cargosxgradoensesion')['idciclo']}}">
                 	 {{Session::get('cargosxgradoensesion')['grado']}} 	
            	 @endif
            	  <small>Catalogos</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Pagos del grado </li>
                <li><a class="link-effect" href="#/grados">Grados</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="content">
    <div class="block block-themed" id="cargosxgradoxciclo">
        <div class="block-header bg-flat-dark">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#cargosxgradoxciclo','fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i> </button>
                </li>
            </ul>
            <h1 class="block-title text-center">Pagos del grado </h1>
        </div>
        <div class="block-content">
          <div class="row items-push">
                <div class="btn-group">
                     <a href="#/gradosxciclo" class="btn btn-info"><i class="fa fa-arrow-circle-left"></i></a>
                     <button class="btn btn-md btn-success" type="button" id="Boton-abrir-modal-add-cargosxgradoxciclo"><i class="fa fa-plus"> Nuevo</i></button>
                </div>
            </div>
            <table class="table table-bordered table-striped js-dataTable-full display responsive table-hover tablacargos" width="100%" id="cargosxgradoxciclo-table">
               <thead>
                     <tr>
                        <th class="text-center">#</th>
                        <th>Ciclo</th>
                        <th class="hidden-xs">Pago</th>
                        <th class="hidden-xs hidden-sm">Nivel</th>
                        <th class="text-center hidden-xs">Monto</th>
                        <th class="text-center">Acciones</th>
                    </tr>
               </thead>
            </table>
        </div>
    </div>
</div>
@include('layouts.catalogos.cargosxgrado.add')
@include('layouts.catalogos.cargosxgrado.edit')
@include('layouts.catalogos.cargosxgrado.delete')
<script type="text/javascript" src="{{asset('app/js/cargosxgrado/index.js')}}"></script>