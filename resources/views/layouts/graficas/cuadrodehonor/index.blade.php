<style type="text/css">
	#grafica-cuadro-de-honor {
            height: 800px;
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
                <div class="col-sm-8">
                    <div class="block block-bordered">
                        <div class="block-header">
                            <div class="block-title text-center">Filtros</div>
                        </div>
                        <div class="block-content"> 
                            <div class="row">
                                <div class="form-group col-sm-4">
                                    <div class="form-material form-material-success">
                                        <select id="consolidado-reportefiltroporciclo" class="form-control" style="width:100%;" name="ciclo">
                                            
                                        </select>
                                        <label for="fecha_nacimiento">Ciclo</label>
                                    </div>
                                </div>
                                <div class="form-group col-sm-4">
                                    <div class="form-material form-material-success">
                                        <select id="consolidado-reportefiltropornivel"  class="form-control" style="width:100%;" name="nivel">
                                            <option value="0">Todos</option>
                                            <option value="1">Pre Primaria</option>
                                            <option value="2">Primaria</option>
                                            <option value="3">Basico Matutino</option>
                                            <option value="4">Basico Vespertino</option>
                                            <option value="5">Diversificado Matutino</option>
                                            <option value="6">Diversificado Vespertino</option>
                                            <option value="7">Basico Normal Fin De Semana</option>
                                            <option value="8">Diversificado Normal Fin De Semana</option>
                                            <option value="9">Basico Por Madurez Fin De Semana</option>
                                            <option value="10">Diversificado Por Madurez Fin De Semana</option>
                                            <option value="11">Diversificado Jornada Doble</option>
                                            @if ($usaMagisterioBilingue)
                                            <option value="12">Magisterio Bilingüe Jornada Doble</option>
                                            @endif
                                        </select>
                                        <label for="nivel">Nivel</label>
                                    </div>
                                </div>
                                <div class="form-group col-sm-4">
                                    <div class="form-material form-material-success">
                                        <select class="form-control" style="width:100%;" id="consolidado-reportefiltroporgrado" name="grado">
                                            <option value="0">Todos</option>
                                        </select>
                                        <label for="grado">Grado</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                       <div class="block block-bordered" id="consolidado-Block-acciones-reportes">
                            <div class="block block-header">
                                <ul class="block-options">
                                    <li>
                                        <button type="button" data-toggle="block-option" data-action="content_toggle" onclick="App.blocks('#consolidado-Block-acciones-reportes', 'content_toggle');"><i class="si si-arrow-up"></i></button>
                                    </li>
                                </ul>
                                <div class="block-title text-center">
                                    Acciones
                                </div>
                            </div>
                            <div class="block-content">
                                  
                                    <div class="row">
                                        <div class="col-md-12 col-lg-12 col-sm-12">
                                            <div class="form-group">
                                                <button class="col-md-12 col-lg-12 col-sm-12 btn-primary " style="height:54px; margin-top:-20px; width:100%;" data-loading-text="Consultando reporte.." id="consolidado-BotonConsultarReporte">
                                                    <i class="pull-right fa fa-search fa-2x text-white"></i>
                                                    <h3>Consultar</h3>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="row">
                                        <div class="col-md-12 col-lg-12 col-sm-12">
                                            <button class="col-md-12 col-lg-12 col-sm-12 btn-success" style="height:54px;width:100%;" id="graficacuadrodehonor-imprimir-grafica">
                                                <i class="pull-right fa fa-print fa-2x text-white"></i>
                                                    <h3>Imprimir</h3>
                                            </button>
                                        </div>
                                    </div>
                                    <br>
                            </div>
                        </div>
                </div>
            </div>
        	<div class="row">
        		<div class="col-sm-12 col-lg-12 col-md-12" id="grafica-cuadro-de-honor">
        			
        		</div>
        	</div>
        </div>
    </div>
</div>
<script type="text/javascript" src="{{asset('app/js/graficas/cuadrodehonor.js')}}"></script>