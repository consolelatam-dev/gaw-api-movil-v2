<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Secciones extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'secciones';

    protected $fillable = [
    	'letra'
    ];

    /**
    *Setea la letra de la seccion en mayuscula
    *@param $value 
    */
    public function setLetraAttribute($value)
    {
    	$this->attributes['letra'] = strtoupper($value);
    }

    /**
    *Getter, la letra lo muestra en mayuscula
    */
    public function getLetraAttribute()
    {
    	return strtoupper($this->attributes['letra']);
    }
}
