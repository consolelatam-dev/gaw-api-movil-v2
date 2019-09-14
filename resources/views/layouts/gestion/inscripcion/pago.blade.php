
<div class="block-content" id="content-pago"  hidden="">
	<div class="row items-push">
		<div class="form-group col-sm-12 col-sm-12 col-md-12 col-lg-12">
			<button class="btn btn-md  btn-success btn-content-listado-inscritos" type="button"><i class="fa fa-list-ul"> Listado</i></button> 
			@can('content-admin')
				<button class="btn btn-md btn-danger" type="button" id="botonircontenido-anularrecibos"><i class="fa fa-cut"></i> Anular </button>
			@endcan
		</div>
	</div>
    <div class="row items-push">
		<div class="col-sm-12 col-lg-12 col-md-12" >
			<div class="block  block-bordered" >
				<div class="block-header">
					<h2 class="block-title text-center">Información del Estudiante</h2>
				</div>
				<div class="block-content">
					<div class="row">
						<div class="col-sm-2 col-md-2 col-lg-2">
							<div class="row items-push js-gallery">
								<div class="col-sm-12 col-md-12 col-lg-12 animated fadeIn">
									<a class="img-link img-thumb" href="" id="estudiante-pago-link">
										<img class="img-avatar img-avatar128" id="estudiante-pago-imagen">    
									</a>
								</div>
							</div>
						</div>
						<div class="col-sm-10 col-md-10 col-lg-10">
							<small class="text-muted">ID</small>
							<h6 id="estudiante-pago-estudiante-codigo"></h6>
							<small class="text-muted">Estudiante</small>
							<h6 id="estudiante-pago-nombre-completo"></h6>
							<small class="text-muted">Grado </small> 
							<h6 id="estudiante-pago-grado"></h6>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row items-push">
		<div class="col-sm-12 col-lg-6 col-md-6">
			   <div class="row">
			      <div class="col-sm-12 col-lg-12 col-md-12">	
					<div class="block block-bordered" id="Block-cargos-estudiante">
						<div class="block-header">
							<ul class="block-options">
			                    <li>
			                        <button type="button" data-toggle="block-option" data-action="content_toggle" onclick="App.blocks('#Block-cargos-estudiante', 'content_toggle');"><i class="si si-arrow-up"></i></button>
			                    </li>
		                    </ul>
							<h2 class="block-title text-center">CARGOS</h2>
						</div>
						<div class="block-content" id="cargos-alumno-pago">
		                   
						</div>
					</div>
				  </div>
				</div>
				<div class="row">
			      <div class="col-sm-12 col-lg-12 col-md-12">	
					<div class="block block-bordered"  id="Block-cobros-varios">
						<div class="block-header">
							<ul class="block-options">
			                    <li>

			                        <button type="button" data-toggle="block-option" data-action="content_toggle" onclick="App.blocks('#Block-cobros-varios', 'content_toggle');"><i class="si si-arrow-up"></i></button>
			                    </li>
		                    </ul>
							<h2 class="block-title text-center">Cobros varios</h2>
						</div>
						<div class="block-content" id="cobros-varios">
		                   
						</div>
					</div>
				  </div>
				   	
				</div>	
				
		</div>
		<div class="col-sm-12 col-lg-6 col-md-6">
		  <div class="row">	
			<div class="block block-bordered">
				<div class="block-header">
					<h2 class="block-title text-center">Pagos</h2>
				</div>
				<div class="block-content">
					<table class="table table-hover " id="tabla-cargos-pago">
						<thead>
							<tr>
								<!--<th class="hidden-xs" style="width: 5%;">No.</th>-->
								<th class="hidden-xs" style="width: 20%;">Cargo</th>
								<th class="hidden-xs" style="width: 20%;">Cantidad</th>
								<th class="hidden-xs" style="width: 20%;">Precio</th>
								<th class="hidden-xs" style="width: 20%;">Subtotal</th>
								<th class="hidden-xs" style="width: 20%;"></th>
							</tr>
						</thead>
						<tbody>
							
						</tbody>
						<tfoot hidden="">
							<tr>
								<!--<th></th>-->
								<th style="width: 20%;"><a class="btn btn btn-warning col-sm-12" id="Boton-limpiar-tabla"><i class="fa fa-eraser fa-2x"></i></a></th>
								<th style="width: 20%;"><a class="btn btn btn-danger col-sm-12" id="Boton-cancelar-tabla"><i class="fa fa-ban fa-2x"></i></a> </th>
								<th style="width: 20%;"><a class="btn btn btn-success col-sm-12" id="Boton-pago-cargos-tabla" data-loading-text="Creando pago ..."><i class="fa fa-send fa-2x"></i></a></th>
								<th colspan="2" style="40%"><h2 id="TotalpagoCargos" class="lead"></h2></th>
								
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
		  </div>
		</div>
	</div>
</div>
<div class="modal fade" id="modal-crear-pago" role="dialog" data-backdrop="static" data-keyboard="false" >
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <h3 class="block-title text-center">Ingrese el efectivo</h3>
                </div>
                <div class="block-content">
                    <form class=" form-horizontal push-10-t" >
                        <div class="form-group">
                        	<div class="col-xs-12">
								<h4 class="font-w300 push-20 administrar-nombregrado">Total pagos : <span id="mostrar-total-pagos">Q800.00</span></h4>
                        	</div>
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">                                    
                                    <input type="text" class="form-control" name="ciclo" id="efectivo-pago" placeholder="Ingrese el efectivo">
                                    <label for="efectivo-pago">Efectivo</label>
                                </div>
							</div>
							<div class="col-xs-12">
								<div class="form-material form-material-info">
									<div class="form-group">
										<label class="col-xs-12">Documento</label>
										<div class="col-xs-12">
											<label class="css-input css-radio css-radio-success push-10-r">
												<input type="radio" name="id_documento" value="1" checked=""><span></span> Recibo
											</label>
											<label class="css-input css-radio css-radio-success">
												<input type="radio" name="id_documento" value="2"><span></span> Comprobante
											</label>
										</div>
									</div>
								</div>
							</div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cancelar</button>
                <button id="btn-guardar-pago" class="btn btn-sm btn-info" type="submit" ><i class="fa fa-check"></i> Cobrar</button>
            </div>
        </div>
    </div>
</div>


