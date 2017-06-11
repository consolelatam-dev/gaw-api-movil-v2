<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CajaSesionDetalles extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'caja_sesion_detalles';

    protected $fillable = [
    	'recibo_id',
    	'user_id',
    	'caja_sesion_id',
    	'tipo',
    	'monto',
    	'descripcion'
    ];
}
