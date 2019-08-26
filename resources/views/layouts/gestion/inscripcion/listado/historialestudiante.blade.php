<?php
$colorprimario   = Session::get('datosestablecimiento')['configuracionboletanota']['colorprimario'];
$colorsecundario = Session::get('datosestablecimiento')['configuracionboletanota']['colorsecundario'];
$colornotaperdio = Session::get('datosestablecimiento')['configuracionboletanota']['colornotaperdio'];
$colornotagano   = Session::get('datosestablecimiento')['configuracionboletanota']['colornotagano'];
?>
<style type="text/css">
	@media print {
		a[href]:after {
			{{--  content: none !important;  --}}
			display: none;
			visibility: hidden;
		}
	}
	#report-card-student {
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
	#report-card-student #header {
		padding: 10px 0;
		margin-bottom: 30px;
	}
	#report-card-student #footer {
		color: #5D6975;
		width: 80%;
		height: 130px;
		position: absolute;
		bottom: 0;
		padding: 10px 0;
	}
	#report-card-student .tablenota{
		border-collapse: collapse;
		border-spacing: 0;
	}
	#report-card-student .tablenota td{
		border: black 1px solid;
	}
	#report-card-student .tablenota th{
		border: black 1px solid;
	}
	#report-card-student .tablahead td{
		padding: 5px;
	}
	#report-card-student .tablahead th{
		padding: 5px;
	}
	#report-card-student .colorprimario{
		background: {{ $colorprimario }};
	}
	#report-card-student .colorsecundario{
		background: {{ $colorsecundario }};
	}
	#report-card-student section{
		display: block;
		padding: 30px;
	}
	#recibos-pagados .logo {
		text-align: center;
		margin-bottom: 10px;
	}
	#recibos-pagados .logo img {
		width: 100px;
		float: center;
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
				<a href="#cuotas-por-pagar">Cuotas</a>
			</li>
			<li class="">
				<a href="#recibos-pagados">Pagos</a>
			</li>
			<li class="">
				<a href="#boleta-notas">Boleta</a>
			</li>
			<li class="">
				<a href="#ficha-inscripcion">Ficha</a>
			</li>
			<li class="">
				<a href="#bitacora-inscripcion">Bitacora</a>
			</li>
		</ul>
		<div class="tab-content">
			@include('layouts.gestion.inscripcion.listado.cuotas')
			@include('layouts.gestion.inscripcion.listado.recibos')
			@include('layouts.gestion.inscripcion.listado.boleta')
			@include('layouts.gestion.inscripcion.listado.ficha')
			@include('layouts.gestion.inscripcion.listado.bitacora')
		</div>
	</div>
</div>