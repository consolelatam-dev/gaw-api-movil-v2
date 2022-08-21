<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

class Parametros extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'parametros';

    protected $fillable = [
        'categoria',
        'parametro',
        'valor',
    ];

    public static function getAll()
    {
        $parametros = new Collection();
        $registros = Parametros::all()
            ->each(function (Parametros $parametro) use ($parametros) {
                // TODO: Modificar tabla y agregar tipo de dato para poder parsear al tipo de dato correspondiente
                if ($parametro->parametro == "CONFIGURACION_BOLETA_NOTA") {
                    $json = json_decode($parametro->valor, true);
                    $parametros[$parametro->parametro] = $json;
                } else {
                    $parametros[$parametro->parametro] = $parametro->valor;
                }

                /*$parametros->push([
        $parametro->parametro => $parametro->valor,
        ]);*/
            });
        return $parametros;
    }
}
