<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Auth;

class FichaInscripciones extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'ficha_inscripciones';

    protected $fillable = [
    	'estudiante_id',
    	'user_id',
    	'ciclo_grado_id',
    	'es_becado',
    	'estado'
    ];



    public function ciclogrado_reporte(){
          return $this->hasOne('App\CicloGrados','id','ciclo_grado_id')->with('ciclo','grado','seccion');
    }

    public function estudiante()
    {
    	return $this->hasOne('App\User','id','estudiante_id')->with('encargado');
    }

    public function registro()
    {
    	return $this->hasOne('App\User','id','user_id');
    }

    public function solo_estudiante()
    {
        return $this->hasOne('App\User','id','estudiante_id');   
    }

    public function gradoa()
    {
        return $this->hasOne('App\CicloGrados','id','ciclo_grado_id')->with('grado','seccion');
    }

    public function grado()
    {
    	return $this->hasOne('App\CicloGrados','id','ciclo_grado_id')->where('ciclo_id', session()->get('ciclo')->id)->with('ciclo','grado','seccion');
    }

    public function ciclo_grado()
    {
        return $this->hasOne('App\CicloGrados','id','ciclo_grado_id')->where('ciclo_id', session()->get('ciclo')->id)->with('ciclo','grado','seccion');
    }

    public function ciclo_grado_faltas(){
        return $this->hasOne('App\CicloGrados','id','ciclo_grado_id')->where('ciclo_id', session()->get('ciclosesiondisciplina')->id)->with('ciclo','grado','seccion');   
    }

    public function cargos()
    {
        return $this->hasMany('App\FichaInscripcionCargos','ficha_inscripcion_id','id')->where('estado', 0)->with('cargo_grado');
    }

    public function cargos_pagar()
    {
        return $this->hasMany('App\FichaInscripcionCargos','ficha_inscripcion_id','id')->where('estado', 0)->with('cargo_grado');   
    }

    public function gradof()
    {
        return $this->hasOne('App\CicloGrados','id','ciclo_grado_id')->with('ciclo','grado','seccion');
    }

    public function cargost()
    {
        return $this->hasMany('App\FichaInscripcionCargos','ficha_inscripcion_id','id')->with('cargo_grado','cargo');
    }
    
    public function recibosrepeortesciclos()
    {
     return $this->hasMany('App\Recibos','ficha_inscripcion_id','id')->with('cajasesion','detalle');   
    }

    public function recibos()
    {
        return $this->hasMany('App\Recibos','ficha_inscripcion_id','id')->with('detallerecibo');
    }


    public function asistencias(){
        return $this->hasMany('App\Asistencias','ficha_inscripcion_id','id');
    }


    public function notas(){
        return $this->hasMany('App\Notas','ficha_inscripcion_id','id')->with('docentecurso');
    }

    public function notasgraficascuadrodehonor(){
        return $this->hasMany('App\Notas','ficha_inscripcion_id','id');   
    }



    public function faltas(){
        return $this->hasMany('App\Faltas','ficha_inscripcion_id','id')->orderBy('created_at','DESC')->with('registro','resolvio');
    }

    public function log(){
        return $this->hasMany('App\LogFicha','ficha_inscripcion_id','id')->orderBy('created_at','DESC')->with('user');
    }


    public static function usersAllowInscriptions(){
        return Auth::user()->isAdmin() || Auth::user()->isSecretary();
    }
}
