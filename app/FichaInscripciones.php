<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Auth;
use Hashids;
use Illuminate\Support\Facades\Session;
use App\Ciclos;
use Carbon\Carbon;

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

    protected $appends = [
        'id_hash'
    ];

    //Accessors 
    public function getIdHashAttribute(){
        return Hashids::encode($this->attributes['id']);
    }



    public function ciclogrado_reporte(){
          return $this->hasOne('App\CicloGrados','id','ciclo_grado_id')->with('ciclo','grado','seccion');
    }

    public function estudiante()
    {
    	return $this->hasOne('App\User','id','estudiante_id');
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
    	return $this->hasOne('App\CicloGrados','id','ciclo_grado_id')->where('ciclo_id', $this->idCiclo())->with('ciclo','grado','seccion');
    }

    public function ciclo_grado()
    {
        return $this->hasOne('App\CicloGrados','id','ciclo_grado_id')->where('ciclo_id', $this->idCiclo())->with('ciclo','grado','seccion');
    }

    public function ciclo_grado_faltas(){
        return $this->hasOne('App\CicloGrados','id','ciclo_grado_id')->where('ciclo_id', $this->idCicloDisciplina())->with('ciclo','grado','seccion');   
    }

    public function cicloGrado() {
        return $this->belongsTo(CicloGrados::class);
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

    private function idCiclo(){
        if(Session()->has('ciclo') && Session()->get('ciclo')->id != null){
            return session()->get('ciclo')->id;
        }
        return $this->getCicloActual()->id;
    }

    private function idCicloDisciplina(){
        if(Session()->has('ciclosesiondisciplina') && Session()->get('ciclosesiondisciplina')->id != null ){
            return session()->get('ciclosesiondisciplina')->id;
        }
        return $this->getCicloActual()->id;
    }

    private function getCicloActual(){
        return Ciclos::where('ciclo', Carbon::now()->format('Y'))->first();
    }
}
