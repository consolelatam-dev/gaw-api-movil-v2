<style type="text/css">
    .celdasnotas td {
        border: 1px solid black;
        width:10px;
    }
</style>
<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Notas <small>Reportes.</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Notas</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>

<div class="content">
	    <div class="block block-themed" id="notasreporte-block">
	        <div class="block-header bg-flat-dark">
	            <ul class="block-options">
	                <li>
	                    <button type="button" onclick="App.blocks('#notasreporte-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
	                </li>
	            </ul>
	            <h3 class="block-title text-center">Notas</h3>
	        </div>
	        <div class="block-content">
					<div class="block block-bordered">
                                <ul class="nav nav-tabs  nav-tabs-alt" data-toggle="tabs" >
                                    <li class="">
                                    	<a href="#consolidados" data-action="consolidados">Consolidados</a>
                                    </li>
                                    <li class="">
                                        <a href="#notas" data-action="notas">Notas</a>
                                    </li>
                                </ul>
                                <div class=" tab-content">
                                    <div class="tab-pane " id="consolidados">
										@include('layouts/reportes/notas/tabconsolidados')				
                                    </div>
                                    <div class="tab-pane" id="notas">
                                          
										@include('layouts/reportes/notas/tabnotas')   
                                    </div>
                                </div>
                    </div>
	       	</div>
	    </div>
</div>
<script type="text/javascript" src="{{asset('app/js/reportes/notas/index.js')}}"></script>