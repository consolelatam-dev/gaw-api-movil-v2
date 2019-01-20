<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Faltas extends Model
{
    protected $table = 'faltas';

    protected $fillable = [
        'ficha_inscripcion_id',
        'user_id',
        'tipo_falta_id',
        'descripcion',
        'resolucion',
        'usuario_resolvio',
        'fechahora',
        'es_reincidente',
        'estado',
    ];

    public function ficha()
    {
        return $this->hasOne('App\FichaInscripciones', 'id', 'ficha_inscripcion_id')->with('solo_estudiante', 'estudiante')->with('ciclo_grado_faltas');
    }

    public function registro()
    {
        return $this->hasOne('App\User', 'id', 'user_id');
    }

    public function resolvio()
    {

        return $this->hasOne('App\User', 'id', 'usuario_resolvio');
    }

    public function detalles()
    {
        return $this->hasMany('App\FaltaDetalles', 'falta_id', 'id');
    }
    public function faltassanciones()
    {
        return $this->hasMany('App\FaltaSanciones', 'falta_id', 'id')->with('tipofalta');
    }

}
