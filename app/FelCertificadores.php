<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FelCertificadores extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'fel_certificadores';

    protected $fillable = [
        'codigo',
        'nit',
    	'nombre',
    	'direccion',
        'telefono',
        'correo'
    ];
}
