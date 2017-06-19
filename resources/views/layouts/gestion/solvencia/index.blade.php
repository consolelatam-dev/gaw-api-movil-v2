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
                Gestión <small>Solvencia</small> <span class="badge badge-success ciclo_seleccionado">{{ session()->get('ciclo')->ciclo }}</span>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Solvencia </li>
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
            
        </div>    
    </div>  
</div>
<script src="{{ asset('app/js/gestion/inscripcion.index.js') }}"></script>