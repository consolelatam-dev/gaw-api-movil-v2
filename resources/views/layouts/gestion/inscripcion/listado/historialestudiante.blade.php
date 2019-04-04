	<?php
$colorprimario   = Session::get('datosestablecimiento')['configuracionboletanota']['colorprimario'];
$colorsecundario = Session::get('datosestablecimiento')['configuracionboletanota']['colorsecundario'];
$colornotaperdio = Session::get('datosestablecimiento')['configuracionboletanota']['colornotaperdio'];
$colornotagano   = Session::get('datosestablecimiento')['configuracionboletanota']['colornotagano'];

?>

	<style type="text/css">
		#imprimir-boleta-nota{
			position: relative;
	        width: 40cm;
	        height: 29.7cm;
	        margin: 0 auto;
	        color: #001028;
	        background: #FFFFFF;
	        font-family: Arial, sans-serif;
	        font-size: 12px;
	        font-family: Arial;
		}

		 #imprimir-boleta-nota #header {
	        padding: 10px 0;
	        margin-bottom: 30px;
	     }
	     #imprimir-boleta-nota #footer {
	          color: #5D6975;
	          width: 80%;
	          height: 130px;
	          position: absolute;
	          bottom: 0;
	          padding: 10px 0;
	      }

		 #imprimir-boleta-nota #logo{
		      float:  right;
		      text-align: right;
		      margin-bottom: 10px;
		  }
		  #imprimir-boleta-nota #logo img {
		      width: 90px;
		  }
		  #imprimir-boleta-nota .tablenota{
		    border-collapse: collapse;
		    border-spacing: 0;
		  }
		  #imprimir-boleta-nota .tablenota td{
		    border: black 1px solid;
		  }

		  #imprimir-boleta-nota .tablenota th{
		    border: black 1px solid;
		  }
		  #imprimir-boleta-nota .tablahead td{
		    padding: 5px;
		  }
		  #imprimir-boleta-nota .tablahead th{
		    padding: 5px;
		  }
		  #imprimir-boleta-nota .colorprimario{
		    background: {{ $colorprimario }};
		  }
		  #imprimir-boleta-nota .colorsecundario{
		    background: {{ $colorsecundario }};
		  }
		  #imprimir-boleta-nota section{
		    display: block;
		    padding: 30px;
		  }

		  #boletasrecibos .logo {
			  text-align: center;
			  margin-bottom: 10px;
		  }

		 #boletasrecibos .logo img {
			  width: 120px;
		  	  float: center;
		  }

		  #ficha-inscipcion {
			position: relative;
	        width: 40cm;
	        height: 29.7cm;
	        margin: 0 auto;
	        color: #001028;
	        background: #FFFFFF;
	        font-family: Arial, sans-serif;
	        font-size: 12px;
	        font-family: Arial;
		}

		#ficha-inscipcion #header {
	        padding: 10px 0;
	        margin-bottom: 30px;
	     }
	     #ficha-inscipcion #footer {
	          color: #5D6975;
	          width: 80%;
	          height: 130px;
	          position: absolute;
	          bottom: 0;
	          padding: 10px 0;
	      }

		 #ficha-inscipcion #logo{
		      float:  center;
		      text-align: center;
		      margin-bottom: 10px;
		  }
		  #ficha-inscipcion #logo img {
		      width: 70px;
		  }

	</style>
	<div class="block-content" id="content-historialestudiante" hidden>
	    <div class="row items-push">
	         <div class="form-group col-sm-12 col-md-6 col-lg-2">
	                <button class="btn btn btn-success btn-content-listado-inscritos" type="button"><i class="fa fa-list-ul"> Listado</i></button>
	         </div>
	    </div>
	    <div class="block block-bordered">
	        <ul class="nav nav-tabs nav-tabs-alt nav-justified" data-toggle="tabs" id="tab">
	            <li class="active">
	            	<a href="#boletainscripcion">Boleta Inscripción</a>
	            </li>
	            <li class="">
	                <a href="#boletasrecibos">Boletas Recibos</a>
	            </li>
	            <li class="">
	            	<a href="#boletasnotas">Boleta Nota</a>
	            </li>
	            <li class="">
	            	<a href="#fichaInscripcion">Ficha</a>
				</li>
				<li class="">
	            	<a href="#bitacoraFichaInscripcion">Bitacora</a>
				</li>
	        </ul>
	        <div class=" tab-content">
	            <div class="tab-pane active" id="boletainscripcion" >
					<div class="block block-bordered" id="Block-ficha-inscripcion">
						<div class="block-header bg-flat-light">
							<h2 class="block-title text-center text-white">Inscripcion</h2>
						</div>
						<div class="block-content">
			               <div class="block">
					            <div class="block-header">
					                <ul class="block-options">
					                    <li>
					                        <button type="button" id="BotonImprimirBoletaInscripciones"><i class="si si-printer"></i> Imprimir Boleta</button>
					                    </li>
					                </ul>
					                <h3 class="block-title" id="boleta-inscripcion-idrecibo">#INV0625</h3>
					            </div>
					            <div class="block-content block-content-narrow" id="contenido-imprimir-boleta-fichaestudiante">
					                <div class="h3 text-center push-30-t push-30 ">Inscripcion del ciclo escolar {{ session()->get('ciclo')->ciclo }}</div>
					                <div class="row items-push-2x">
					                    <div class="col-xs-6 col-sm-4 col-lg-4">
					                        <p class="h4 font-w400 push-5">{{ Session::get('datosestablecimiento')['establecimiento']}}</p>
					                        <address>
					                            <i class="fa fa-map-marker"></i>
					                            {{ Session::get('datosestablecimiento')['direccion']}}
					                            <br>
					                            <i class="si si-link"></i>
					                            {{ Session::get('datosestablecimiento')['pagina']}}<br>
					                            <i class="si si-envelope"></i>
					                            {{ Session::get('datosestablecimiento')['correo']}}<br>
					                            <i class="si si-call-end"></i>{{Session::get('datosestablecimiento')['telefono']}}
					                        </address>
					                    </div>
					                    <div class="col-xs-6 col-sm-4 col-sm-offset-4 col-lg-3 col-lg-offset-5 text-right">
					                         	<p class="h4 font-w400 push-5" id="boleta-inscripcion-estudiante-nombre"></p>
						                        <br>
						                        Edad : <span id="boleta-inscripcion-estudiante-edad"></span>
						                        <address>
						                            <i class="fa fa-map-marker"></i>
						                            <span id="boleta-inscripcion-estudiante-direccion"></span><br>
						                            <i class="si si-envelope"></i> <span id="boleta-inscripcion-estudiante-email"></span>
						                            <br>
						                            <i class="si si-call-end"></i>
						                            <span id="boleta-inscripcion-estudiante-telefono"></span>
						                        </address>
					                    </div>
					                </div>
					                <div class="table-responsive push-50">
					                    <table class="table table-bordered table-hover">
					                        <thead>
					                            <tr class="info">
					                                <th colspan="4" class="text-center">
					                                    Información del Grado
					                                </th>
					                            </tr>
					                            <tr class="info">
					                                <th>Nombre</th>
					                                <th>Nivel</th>
					                                <th>Sección</th>
					                            </tr>
					                        </thead>
					                        <tbody>
					                            <tr>
					                                <td id="boleta-inscripcion-grado-nombre">Primero</td>
					                                <td id="boleta-inscripcion-grado-nivel">Matutina</td>
					                                <td id="boleta-inscripcion-grado-seccion">A</td>
					                            </tr>
					                        </tbody>
					                    </table>
					                </div>
					                <div class="table-responsive push-50">
					                    <table class="table table-bordered table-hover" id="tabla-boleta-inscripciones">
					                        <thead>
					                            <tr class="info">
					                                <th colspan="3" class="text-center">Pagos</th>
					                            </tr>
					                            <tr class="info">
					                                <th>#</th>
					                                <th class="text-center">Descripcion</th>
					                                <th class="text-center">Monto</th>
					                            </tr>
					                        </thead>
					                        <tbody>
					                        </tbody>
					                    </table>
					                </div>
					                 <div class="row">
					                        <div class="col-sm-6 col-md-6 col-lg-6">
					                            <ul class="list-unstyled" style="float:left;">
				                                    <li>Atendido por <span id="boleta-inscripcion-usuario-nombre" class="text-muted"></span></li>
				                                    <li><span id="recibo-fecha" class="text-muted"><?php echo Date('Y-m-d H:i:s') ?> </span></li>
					                            </ul>
					                        </div>
					                        <div class="col-sm-6 col-md-6 col-lg-6">
					                            <p style="float:right;""> Firma y Sello</p>
					                        </div>
					                </div>
					            </div>
					        </div>
						</div>
					</div>
	            </div>
	            <div class="tab-pane" id="boletasrecibos">
	            	<div class="block block-bordered" id="Block-ficha-recibos">
						<div class="block-header bg-flat-light">
							<h2 class="block-title text-center text-white">Recibos</h2>
						</div>
						<div class="block-content" id="lista-recibos">

						</div>
					</div>
	            </div>
	            <div class="tab-pane" id="boletasnotas">
	            	<div class="block block-bordered" id="Block-ficha-notas">
						<div class="block-header bg-flat-light">
							<h2 class="block-title text-center text-white">Notas</h2>
						</div>
						<div class="block-content">
			             	 <div class="block">
					            <div class="block-header">
					                <ul class="block-options">
					                    <li>
					                        <button type="button" id="BotonImprimirBoletaNotas"><i class="si si-printer"></i> Imprimir Boleta</button>
					                    </li>
					                </ul>
					            </div>
					            <div class="block-content block-content-narrow" id="imprimir-boleta-nota">
									  <div id="header">
								        <div id="logo">
								          <img src="{{Session::get('datosestablecimiento')['logo']}}">
								        </div>
								        <h1 class="text-center" style="font-family: serif;">{{Session::get('datosestablecimiento')['establecimiento']}}</h1>
								      </div>
								      <div id="main">
								      	<br><br><br>
								        <h2 class="text-center">Boleta de calificaciones </h2>
								        <section>
								          <div>
								            <table class="tablahead tablenota" width="100%">
								              <tr>
								                <td class="colorprimario">Estudiante</td>
								                <td width="100%;" id="estudiante-boleta-nota-nombre">Estudiante</td>
								              </tr>
								            </table>
								          </div>
								        </section>
								        <section>
								            <div  style="float:left;">
								                <table  class="tablenota">
								                  <thead>
								                    <tr>
								                      <td class="colorprimario" style="padding: 10px;" width="200px" >Grado</td>
								                    </tr>
								                  </thead>
								                  <tbody>
								                    <tr>
								                      <td style="padding:10px;" id="estudiante-boleta-nota-grado">Posición nombre grado</td>
								                    </tr>
								                  </tbody>
								                </table>
								            </div>
								        </section>
								        <div style=" clear: left;"></div>
									        <section>
										         <div id="estudiante-boleta-nota-tabla">

										         </div>
									        </section>
								        </div>
								      <div id="footer">
								       		<div style="width:6cm;text-align: center;">Promedio considerado: <span id="contenido-promediocuadrodehonor"></span></div><br>
										     <section>
											 	<div style="float:right;">
													<p>Firma y sello</p>
											 	</div>
									        	<div style=" clear: right;"></div>
											 </section>
								      </div>
					            </div>
					        </div>
						</div>
					</div>
	            </div>
	            <div class="tab-pane" id="fichaInscripcion">
	            	<div class="block block-bordered" id="Block-ficha">
						<div class="block-header bg-flat-light">
							<h2 class="block-title text-center text-white">Ficha de Inscripción</h2>
						</div>
						<div class="block-content">
							<div class="block">
					            <div class="block-header">
					                <ul class="block-options">
					                    <li>
					                        <button type="button" id="BotonImprimirFicha">
					                        	<i class="si si-cloud-download"></i> Descargar Ficha
					                        </button>
					                    </li>
					                </ul>
					            </div>
					            <div class="block-content block-content-narrow" id="ficha-inscipcion">
									<div id="header">
								        <div id="logo">
								          	<img src="{{Session::get('datosestablecimiento')['logo']}}">
								        </div>
							      		<div class="row items-push-2x">
					                    	<div class="col-xs-6 col-sm-4 col-lg-4">
					                            {{ Session::get('datosestablecimiento')['direccion']}}
					                            <br>
					                           {{Session::get('datosestablecimiento')['telefono']}}
					                            <br>
					                            {{ Session::get('datosestablecimiento')['correo']}}
					                           <br>
					                            {{ Session::get('datosestablecimiento')['pagina']}}
					           				</div>
					                    </div>
					                </div>
					            </div>
					      	</div>
						</div>
					</div>
				</div>
				<div class="tab-pane" id="bitacoraFichaInscripcion">
	            	<div class="block block-bordered" id="Block-ficha">
						<div class="block-header bg-flat-light">
							<h2 class="block-title text-center text-white">Bitacora</h2>
						</div>
						<div class="block-content">
							<div class="block">
					            <div class="block-header">
					                <ul class="block-options">
					                    <li>
					                        <button type="button" id="BotonImprimirBitacora">
					                        	<i class="si si-cloud-download"></i> Descargar Bitacora
					                        </button>
					                    </li>
									</ul>
								</div>	
								<table class="table table-bordered table-striped js-dataTable-full display responsive table-hover" width="100%" id="bitacora_ficha">
									<thead>
										<tr>
											<th class="text-center">#</th>
											<th>Usuario</th >
											<th class="hidden-xs hidden-sm">Descripción</th>
											<th class="hidden-xs hidden-sm hidden-md">Sistema</th>
										</tr>
									</thead>
								</table>				            
					      	</div>
						</div>
					</div>
	            </div>
	        </div>
	    </div>
	</div>