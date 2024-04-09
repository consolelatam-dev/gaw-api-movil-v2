<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Asistencias extends Model
{
    protected $table = 'asistencias';

    protected $fillable = [
        'user_id',
        'ficha_inscripcion_id',
        'observaciones',
        'estado',
        'fechahora'
    ];

    public function ficha()
    {
        return $this->hasOne('App\FichaInscripciones','id','ficha_inscripcion_id')->with('solo_estudiante','gradoa');
    }

    public function usuario(){
        return $this->hasOne('App\User','id','user_id');
    }

    public function fichareporte(){
        return $this->hasOne('App\FichaInscripciones','id','ficha_inscripcion_id')->with('solo_estudiante','ciclogrado_reporte');   
    }

    public function getDetail(){
        switch($this->estado){
            case 1:
                return 'ENTRADA';
            break;
            case 2:
                return 'SALIDA';
            break;
            case 3:
                return 'PERMISO';
            break;
            default:
                return 'N/D';
        }

    }

    public function setObservacionesAttribute($value) {
        $this->attributes['observaciones'] = !empty($value) ? $value : "N/D";
    }


}