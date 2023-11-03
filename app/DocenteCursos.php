<?php

namespace App;

use Auth;
use Hashids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocenteCursos extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'docente_cursos';

    protected $fillable = [
        'user_id',
        'ciclo_grado_id',
        'curso_id',
        'estado',
        'periodo',
    ];

    protected $appends = [
        'id_hash'
    ];

    public function courseUnits()
    {
        return $this->hasMany(CourseUnit::class, 'teacher_course_id');
    }

    public function ciclogrado()
    {
        return $this->belongsTo('App\CicloGrados', 'ciclo_grado_id');
        foreach ($variable as $key => $value) {
            # code...
        }
    }

    public function docente()
    {
        return $this->belongsTo('App\User', 'user_id');
    }

    public function curso()
    {
        return $this->belongsTo('App\Cursos', 'curso_id');
    }

    public function notas()
    {
        return $this->hasMany('App\Notas', 'docente_curso_id', 'id')->whereHas('fichaestudiante', function($q){
            $q->whereEstado(1);
        });
    }

    public function unidades(){
        return $this->hasMany('App\CourseUnit', 'teacher_course_id', 'id')->with('topics');
    }

    public function studentsReproach(){
        return $this->hasMany('App\Notas', 'docente_curso_id', 'id')
            ->whereResultado(false)
            ->whereFinalizarIngresoBimestres(true)
            ->whereHas('fichaestudiante', function($q){ $q->whereEstado(1); });
    }

    public static function isTeacherCourse($idTeacher, $idCourse){
        return DocenteCursos::whereUserId($idTeacher)->whereCursoId($idCourse)->exists();
    }

    public static function canAdmin(){
        return Auth::user()->isAdmin() || Auth::user()->isSecretary();
    }

    //Accessors 
    public function getIdHashAttribute(){
        return Hashids::encode($this->attributes['id']);
    }

    public static function docenteCursosGrado($docente, $cicloGradoId){
        return DocenteCursos::whereUserId($docente)->whereCicloGradoId($cicloGradoId)->with(['curso','unidades'])->get();
    }
}
