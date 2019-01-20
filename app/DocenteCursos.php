<?php

namespace App;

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

    public function ciclogrado()
    {
        return $this->belongsTo('App\CicloGrados', 'ciclo_grado_id');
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
        return $this->hasMany('App\Notas', 'docente_curso_id', 'id')->with('fichaestudiante');
    }

}
