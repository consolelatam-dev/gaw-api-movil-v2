<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VistaEstudiantes extends Model
{
    protected $table = 'vista_estudiantes';

    protected $fillable = [
    	'first_name',
    	'telefonos',
    	'email',
    	'direccion'
    ];
}
