<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Asistencias extends Model
{
    protected $table = 'asistencias';

    protected $fillable = [
    	'user_id',
    	'observaciones',
    	'estado',
    	'fechahora'
    ];

    public function usuario(){
        return $this->hasOne('App\User','id','user_id');
    }
}
