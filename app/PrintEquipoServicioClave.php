<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PrintEquipoServicioClave extends Model
{
    protected $table = 'PRINT_EQUIPO_SERVICIO_CLAVE';

   	protected $fillable = ['cod_equipo','clave'];

	protected $primaryKey = 'cod_equipo';
	   
	public $incrementing = false;
}
