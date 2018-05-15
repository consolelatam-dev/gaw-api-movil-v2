<style type="text/css">
        fieldset { 
        border: 3px solid #e5e5e5;
        padding: 10px;
    }
</style>
<div class="content bg-gray-lighter">
    <!--<div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Asistencias <small>Reportes.</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Asistencias</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>-->
    <div class="row items-push">
		<a class="block " href="javascript:void(0)">
	        <div class="block-content">
	    	 	<div class="row">
    	 			<div class="col-sm-5 form-group">    	 							
				    	<fieldset >
					        <legend align="center"><span class="text-muted">Filtros <i class="glyphicon glyphicon-filter"></i></span></legend>
					        <center>
						        <div class="form-group">
							        <div class="form-material form-material-success">
							            <input class="js-datepicker form-control" type="text" id="fecha_inicio" name="fecha_inicio" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy">
							            <label for="fecha_nacimiento">Fecha inicio</label>
							        </div>
						        </div>
						        <div class="form-group">
						        	<div class="form-material form-material-success">
							            <input class="js-datepicker form-control" type="text" id="fecha_fin" name="fecha_fin" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy">
							            <label for="fecha_nacimiento">Fecha fin</label>
							        </div>
						        </div>
						        <br>
					        </center>
					    </fieldset>	
    	 			</div>
    	 			<div class="col-sm-3 form-group">
    	 				<fieldset>
    	 					<legend align="center"><span class="text-muted">Acciones  <i class="si si-settings"></i></span></legend>
    	 					<div data-toggle="buttons">
    	 					 <center>	
    	 						<button class="btn btn-info btn-md disabled" id="BotonConsultarReporte"><i class="fa fa-search fa-2x"></i>  Consultar</button>
    	 						<button class="btn btn-warning btn-md"><i class="fa fa-eraser fa-2x"></i> Limpiar</button>
    	 					 	<br>
    	 					 	<br>
    	 					 </center>
    	 					</div>
    	 				</fieldset>
    	 			</div>

    	 			<div class="col-sm-2 form-group">
    	 				<fieldset>
    	 					<legend align="center"><span class="text-muted">Reporte <i class="fa fa-files-o"></i></span></legend>
    	 					<div class="" data-toggle="buttons">
    	 					  <center>	
    	 						<button class="btn btn-danger btn-md"><i class="fa fa-file-pdf-o fa-2x"></i></button>
    	 						<button class="btn btn-success btn-md"><i class="fa fa-file-excel-o fa-2x"></i></button>
    	 						<br>
    	 						<br>
    	 					  </center>
    	 					</div>
    	 				</fieldset>
    	 				<br>
    	 			</div>
	    	 	</div>
	        </div>
	    </a>	
    </div>
</div>
<div class="content">
			

	    <div class="block block-themed" id="ciclos-block">
	        <div class="block-header bg-flat-dark">
	            <ul class="block-options">
	                <li>
	                    <button type="button" onclick="App.blocks('#ciclos-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
	                </li>
	            </ul>
	            <h3 class="block-title text-center">Ventas</h3>
	        </div>
	        <div class="block-content">
				<table class="table table-hover table-bordered">
					<thead>
						<tr>
							<td>#</td>
							<td>Nombre</td>
							<td>Cantidad</td>
							<td>Fecha creación</td>
						</tr>
					</thead>
					<tbody>
						<tr class="success">
							<td>1</td>
							<td>Aspirina</td>
							<td>3</td>
							<td>8/4/2016</td>
						</tr>

						<tr class="success">
							<td>1</td>
							<td>Aspirina</td>
							<td>3</td>
							<td>8/4/2016</td>
						</tr>

						<tr class="success">
							<td>1</td>
							<td>Aspirina</td>
							<td>3</td>
							<td>8/4/2016</td>
						</tr>
					</tbody>
				</table>	        	
	        </div>
	    </div>
</div>

<script type="text/javascript" src="{{asset('app/js/ventas/index.js')}}"></script>
