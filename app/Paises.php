<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Paises extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'paises';

    protected $fillable = [
    	'descripcion'
    ];

    public function setDescripcionAttribute($value)
    {
    	$this->attributes['descripcion'] = ucfirst($value);
    }
}
