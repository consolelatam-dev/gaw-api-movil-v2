<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FelTipoFrases extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'fel_tipo_frases';

    protected $fillable = [
        'codigo',
        'descripcion'
    ];
}
