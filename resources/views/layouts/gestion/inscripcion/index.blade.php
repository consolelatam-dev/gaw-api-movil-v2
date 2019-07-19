<?php
use App\Ciclos;
use Carbon\Carbon;

$ciclos = Ciclos::all();
if(!session()->has('ciclo'))
{
    $ciclo = Ciclos::where('ciclo', Carbon::now()->format('Y'))->firstOrFail();
    Session::put('ciclo', $ciclo);
}

?>

<div class="content bg-gray-lighter hidden-print">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Gestión <small>Estudiantes.</small> <span class="badge badge-success ciclo_seleccionado">{{ session()->get('ciclo')->ciclo }}</span>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Estudiantes</li>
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
            <h3 class="block-title">Estudiantes <span class="badge badge-success ciclo_seleccionado">{{ session()->get('ciclo')->ciclo }}</span></h3>
        </div>
        <div class="block-content" id="content-index" hidden>
            <div class="row items-push">
                <div class="form-group col-sm-12 col-md-3 col-lg-3">
                  <div class="btn-group"> 
                    <button class="btn btn-md btn-success btn-add-student" type="button"><i class="fa fa-plus"> Nuevo</i>
                    </button>
                    <button class="btn btn-md btn-info btn-content-listado-inscritos" type="button" ><i class="fa fa-list-ul"> Inscritos</i>
                    </button>
                  </div>
                </div>
                <div class="form-group col-sm-12 col-md-6 col-lg-6">
                    <div class="form-material success-material">
                        <select class="form-control"  name="id_ciclo" id="id_ciclo" style="width: 100%;" data-placeholder="Seleccione un ciclo">   
                        </select>
                    </div>
                </div>
            </div>
            <table class="table table-bordered table-striped display responsive table-hover" width="100%" id="fichas-inscripciones-table">
                <thead>
                    <tr>
                        <th class="text-center hidden-xs">#</th>
                        <th class="hidden-xs">Nombres</th >
                        <th class="hidden-xs">Telefono</th>
                        <th class="hidden-xs">Email</th>
                        <th class="hidden-xs">Direccion</th>
                        <th class="text-center hidden-xs">Acciones</th>
                    </tr>
                </thead>
            </table>
        </div>
        @include('layouts.gestion.inscripcion.add')
        @include('layouts.gestion.inscripcion.pago')
        @include('layouts.gestion.inscripcion.boletainscripcion')
        @include('layouts.gestion.inscripcion.boletapago')
        @include('layouts.gestion.inscripcion.listado')
        @include('layouts.gestion.inscripcion.listado.historialestudiante')
        @include('layouts.gestion.inscripcion.listado.anularrecibos')  
        @include('layouts.gestion.inscripcion.addStudent')  
        @include('layouts.gestion.inscripcion.editParent')
        @include('layouts.gestion.inscripcion.deleteParentFromStudent')
        @include('layouts.gestion.inscripcion.editParentByStudent')
        @include('layouts.gestion.inscripcion.modalAddParentFromStudent')
    </div>  
</div>
@include('layouts.usuarios.estudiantes.edit')
<script src="{{ asset('app/js/gestion/newStudent.js') }}"></script>
<script src="{{ asset('app/js/gestion/inscripcion.index.js') }}"></script>
