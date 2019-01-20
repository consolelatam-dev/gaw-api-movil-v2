<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FaltaDetalles extends Model
{
    protected $table    = 'faltadetalles';
    protected $fillable = [
        'falta_id',
        'archivo',
    ];
}
