<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TipoFaltas extends Model
{
    protected $table = 'tipofaltas';

    protected $fillable = [
    	'descripcion',
    	'sancion',
    	'nivel'
    ];
}
