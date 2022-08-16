<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FelFrases extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'fel_frases';

    protected $fillable = [
        'codigo_escenario',
        'tipo_frase',
    	'numero_resolucion',
        'fecha_resolucion'
    ];
}
