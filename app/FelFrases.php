<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\FelCodigoEscenario;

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

    public function detalle(){
        return FelCodigoEscenario::detalle($this->codigo_escenario, $this->tipo_frase);
    }
}
