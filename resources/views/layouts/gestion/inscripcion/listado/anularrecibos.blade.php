<style type="text/css">
	#RecibosDelEstudiante{
		height: 255px;
		overflow-y: scroll;
	}
</style>

<div class="block-content" id="content-anularrecibosestudiante"  hidden="">
    <div class="btn-group">
	    <button class="btn  btn-success" type="button" id="boton-retornar-a-pagos-estudiante"><i class="fa fa-money"> Pagos</i></button> 
    </div>
    <div class="row items-push">
	    <div class="col-sm-12 col-lg-12 col-md-12">
	        <div class="block  block-bordered">
	            <div class="block-header">
	                <h2 class="block-title text-center">Anular Recibos</h2>
	            </div>
	            <div class="block-content">
					<div class="row items-push">
						<div class="col-sm-12 col-lg-6 col-md-6">
							<div class="block block-bordered block-themed">
								<div class="block-header bg-flat-light">
									<h2 class="block-title text-center">Recibos</h2>
								</div>
								<div class="block-content">
				                    <input type="text" class="form-control" placeholder="Busque un recibo." id="textobusquedarecibosficha"><br>
									<ul class="list-group" id="RecibosDelEstudiante" >
										
									</ul>
								</div>
							</div>
						</div>
						<div class="col-sm-12 col-lg-6 col-md-6">
						  <div class="row">	
							<div class="block block-bordered">
								<div class="block-header">
									<h2 class="block-title text-center">Recibo</h2>
								</div>
								<div class="block-content">	
						            <div class="block-content block-content-narrow" id="datos-recibo-anular" hidden="">
						                  <div class="row">
											 <em>Número de recibo : <strong id="numero-recibo-anular"></strong> </em><br>
											 <em>Estudiante : <strong id="Nombre-estudiante-anular"></strong></em>
						                  </div>
						                  <br>
						                  <div class="row" id="DetalleRecibosAnular">
						                    
						                  </div>
						                  <div class="row" id="boton-anularrecibo">
						                       
						                  </div>

						            </div> 

								</div>
							</div>
						  </div>
						</div>
					</div>
	            </div>
	        </div>
	    </div>
    </div>
	<!---->
</div>


