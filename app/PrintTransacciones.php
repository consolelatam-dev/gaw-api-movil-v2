<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PrintTransacciones extends Model
{
    protected $table = 'print_transacciones';

    protected $fillable = ['cod_transaccion','cod_documento','fecha_recepcion','fecha_ejecucion','estado','msgError'];

    protected $primaryKey = 'cod_transaccion';
    public $incrementing = false;
}
