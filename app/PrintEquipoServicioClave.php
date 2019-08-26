<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PrintEquipoServicioClave extends Model
{
    protected $table = 'print_equipo_servicio_clave';

   	protected $fillable = ['cod_equipo','clave'];

	protected $primaryKey = 'cod_equipo';
	   
	public $incrementing = false;
}
