<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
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

    public function docentecurso(){
        return $this->hasOne('App\DocenteCursos','id','docente_curso_id')->with('docente','curso');
    }

    public function fichaestudiante(){
        return $this->hasOne('App\FichaInscripciones','id','ficha_inscripcion_id')->with('solo_estudiante');
    }


}
