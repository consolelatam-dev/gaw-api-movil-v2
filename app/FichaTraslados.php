<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FichaTraslados extends Model
{   
	protected $table = 'fichatraslados';
    protected $fillable = [
		'ficha_inscripcion_id_destino',
		'ficha_inscripcion_id_origen',
		'user_id'
    ];


    public function fichaorigen(){
    	return $this->hasOne('App\FichaTraslados','id','ficha_inscripcion_id_origen')->with('cargost');
    }

    public function fichadestino(){
    	return $this->hasOne('App\FichaTraslados','id','ficha_inscripcion_id_destino');
    }
}
