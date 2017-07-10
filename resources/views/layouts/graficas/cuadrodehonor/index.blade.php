<style type="text/css">
	#grafica-cuadro-de-honor {
            height: 400px;
            border: 1px solid lightgray;
        }
</style>

<div class="content bg-gray-lighter hidden-print">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Graficas <small>Cuadros de honor</small> <span class="badge badge-success ciclo_seleccionado"></span>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Cuadros de honor</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>

<div class="content">
    <div class="block block-themed" id="inscripcion-block">
        <div class="block-header bg-flat-dark hidden-print">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#inscripcion-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title">Cuadros de honor<span class="badge badge-success ciclo_seleccionado">Ciclo por definir</span></h3>
        </div>
        <div class="block-content">
        
        	<div class="row">
        		<div class="col-sm-12 col-lg-12 col-md-12" id="grafica-cuadro-de-honor">
        			
        		</div>
        	</div>
        </div>
    </div>
</div>
<script type="text/javascript" src="{{asset('app/js/graficas/cuadrodehonor.js')}}"></script>