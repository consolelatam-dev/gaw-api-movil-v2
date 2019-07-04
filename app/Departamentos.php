<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Departamentos extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'departamentos';

    protected $fillable = [
    	'pais_id',
    	'nombre'
    ];

    //Relationship
    public function pais(){
        return $this->belongsTo("App\Paises");
    }

     public function setNombreAttribute($value)
    {
         $this->attributes['nombre'] = ucwords(mb_strtolower($value));
    }
}
