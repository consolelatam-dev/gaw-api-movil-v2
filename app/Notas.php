<?php

namespace App;
use Hashids;
use Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use App\DocenteCursos;
use Illuminate\Support\Collection;

class Notas extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'notas';

    protected $fillable = [
        'ficha_inscripcion_id',
        'docente_curso_id',
    	'nota1',
    	'nota2',
    	'nota3',
    	'nota4',
    	'nota_recuperacion',
    	'resultado',
    	'resultado_recuperacion',
    	'observaciones',
    	'fecha_nota_recuperacion',
    	'finalizar_ingreso_bimestres',
        'finalizar_ingreso_recuperaciones'
    ];

    protected $appends = [
        'id_hash'
    ];

    public function docentecurso(){
        return $this->hasOne('App\DocenteCursos','id','docente_curso_id')->with('docente','curso','unidades');
    }

    public function fichaestudiante(){
        return $this->hasOne('App\FichaInscripciones','id','ficha_inscripcion_id')->with('solo_estudiante');
    }

    //Accessors 
    public function getIdHashAttribute(){
        return Hashids::encode($this->attributes['id']);
    }

    public function getNota1Attribute(){
        if(is_null($this->attributes['nota1'])){
            return 0;
        }
        return self::decimales() ? round($this->attributes['nota1'],2) : round($this->attributes['nota1']);
    }

    public function getNota2Attribute(){
        if(is_null($this->attributes['nota2'])){
            return 0;
        }
        return self::decimales() ? round($this->attributes['nota2'],2) : round($this->attributes['nota2']);
    }

    public function getNota3Attribute(){
        if(is_null($this->attributes['nota3'])){
            return 0;
        }
        return self::decimales() ? round($this->attributes['nota3'],2) : round($this->attributes['nota3']);
    }

    public function getNota4Attribute(){
        if(is_null($this->attributes['nota4'])){
            return 0;
        }
        return self::decimales() ? round($this->attributes['nota4'],2) : round($this->attributes['nota4']);
    }

    public function getNotaRecuperacionAttribute(){
        if(is_null($this->attributes['nota_recuperacion'])){
            return 0;
        }
        return self::decimales() ? round($this->attributes['nota_recuperacion'],2) : round($this->attributes['nota_recuperacion']);
    }

    public function getFinalizarIngresoBimestresAttribute(){
        return $this->attributes['finalizar_ingreso_bimestres'] ? true : false;
    }

    public function getFinalizarIngresoRecuperacionesAttribute(){
        return $this->attributes['finalizar_ingreso_recuperaciones'] ? true : false;
    }

    public function getResultadoAttribute(){
        if($this->attributes['resultado']){
            return 'Aprobado';
        } 
        return 'Reprobado';
    }

    public function getResultadoRecuperacionAttribute(){
        if($this->attributes['resultado_recuperacion']){
            return 'Aprobado';
        } 
        return 'Reprobado';
    }

    public function getFechaNotaRecuperacionAttribute(){
        if( empty($this->attributes['fecha_nota_recuperacion']) ){
            return '';
        }
        return Carbon::parse($this->attributes['fecha_nota_recuperacion'])->format('d-m-Y');
    }

    //mutators
    
    // bussines

    public static function calcularPromedio($notas, $cantidad){
        $suma = self::sumar($notas);
		
		if($suma === 0 || $cantidad === 0){
			return 0;
        }
        $promedio = $suma / $cantidad;
		return  self::decimales() ? round($promedio,2) : round($promedio);
    }

    public static function sumar($notas){
        $suma = array_sum($notas);
        return self::decimales() ? round($suma,2) : round($suma);
    }

    public static function contar($notas){
        return count(array_filter($notas, function($x) { return !is_null($x); }));
    }
    
    public static function decimales(){
        return (Session()->has('PARAMETROS') && Session()->get('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] != null && Session()->get('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] == 1 );
    }

    public static function canAdmin(){
        return Auth::user()->isAdmin() || Auth::user()->isSecretary();
    }

    public static function canAdd(){
        return Auth::user()->isAdmin() || Auth::user()->isTeacher();
    }

    public static function canEdit(){
        return Auth::user()->isAdmin() || Auth::user()->isTeacher();
    }

    public static function canBeAdded($notas){
        return count( array_filter($notas, function($x) {return is_null($x); }) ) === 0;
    }

    public static function closeInNotas($array){
        return count( array_filter($array, function($x) {return $x == 0; }) ) === 0;
    }

    public static function color($nota){
        if($nota < 60){
            return "#d26a5c";
        }
        return "#5cb85c";
    }

    public static function coursesWinByFicha($fichaStudent){
        return Notas::whereFichaInscripcionId($fichaStudent)->whereResultado(true)->whereFinalizarIngresoBimestres(true)->count();
    }

    public static function coursesLostByFicha($fichaStudent){
        return Notas::whereFichaInscripcionId($fichaStudent)->whereResultado(false)->whereFinalizarIngresoBimestres(true)->count();
    }

    public static function studentReproachCourse($fichaStudent, $docenteCourse){
        return Notas::whereFichaInscripcionId($fichaStudent)->whereDocenteCursoId($docenteCourse)->whereResultado(false)->whereFinalizarIngresoBimestres(true)->exists();
    }

    public static function coursesReproachByStudent($idEnrollment){
        $cursos = new Collection();
        Notas::with(['docentecurso' => function($query) use ($cursos){
                $query->each(function(DocenteCursos $docenteCursos) use ($cursos){
                    $cursos->push([
                        'curso' => $docenteCursos->curso->nombre
                    ]);
                });
            }])
            ->whereFichaInscripcionId($idEnrollment)
            ->whereResultado(false)
            ->whereFinalizarIngresoBimestres(true)
            ->get();
        return $cursos;
    }

}
