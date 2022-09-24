<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FelCodigoEscenario extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'fel_codigo_escenario';

    protected $fillable = [
        'codigo',
        'codigo_tipo_frase',
        'descripcion',
    ];

    public static function detalle($codigoEscenario, $codigoTipoFrase)
    {
        return self::whereCodigo($codigoEscenario)->whereCodigoTipoFrase($codigoTipoFrase)->first();
    }
}
