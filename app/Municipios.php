<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Municipios extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'municipios';

    protected $fillable = [
    	'departamento_id',
    	'descripcion'
    ];

    public function setDescripcionAttribute($value)
    {
    	$this->attributes['descripcion'] = ucwords($value);
    }

    //Relationship
    public function departamento(){
        return $this->belongsTo('App\Departamentos');
    }
}
