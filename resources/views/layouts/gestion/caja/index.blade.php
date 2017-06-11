<?php 
use App\User;
use App\Cajas;
use App\CajaSesiones;
use Carbon\Carbon;

/*$cajero = User::where('role','<',3)->with('caja')->find(Auth::user()->id);

if(!session()->('cajero', $cajero))
{
    if(!empty($cajero->caja))
    {
        $duracion_sesion = Carbon::now()->diffInHours($cajero->caja->sesion->updated_at);

        if($duracion_sesion < 2)
            

    }
}*/


/*$cajero = Cajas::where('user_id',Auth::user()->id)->first();

$autorizado = false;
$sesion_expiro = false;
$tiempo_sesion = 0;

if($cajero && $cajero->sesion_activa > 0)
{
    $caja_sesion = CajaSesiones::find($cajero->sesion_activa);
    $duracion_sesion = Carbon::now()->diffInHours($caja_sesion->updated_at);
    if($duracion_sesion > 2)
        $sesion_expiro = true;

    $tiempo_sesion = Carbon::now()->diffInHours($caja_sesion->created_at);
}*/




?>
<!-- Page Header -->
<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Gestión <small>Caja.</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Caja</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>
<!-- END Page Header -->

@if((session()->has('cajero')) && (session()->get('cajero')->caja != null) )
    @if(session()->get('cajero')->caja->sesion->estado == 2  )
        @include('layouts.gestion.caja.datoscaja')
     @else
        @include('layouts.gestion.caja.logincaja')    
    @endif
    
@else
    @include('layouts.gestion.caja.logincaja')
@endif

<!--scripts-->
<script src="{{ asset('app/js/gestion/login.caja.js') }}"></script>     
<script type="text/javascript">
   jQuery('[data-toggle="tabs"] a, .js-tabs a').click(function(e){
            e.preventDefault();
            jQuery(this).tab('show');
        });

        App.initHelper('table-tools');
</script>           