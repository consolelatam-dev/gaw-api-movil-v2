<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Helpers\TypesDocumentsPrinting;

class PrintTransacciones extends Model
{
    protected $table = 'print_transacciones';

    protected $fillable = ['cod_transaccion','cod_documento','fecha_recepcion','fecha_ejecucion','estado','msgError'];

    protected $primaryKey = 'cod_transaccion';
    public $incrementing = false;

    public function toPrint($typeDocument){
        $facade = new TypesDocumentsPrinting();

        return $facade->toPrint($typeDocument, $this);
    }

    //Relationships
    public function recibo(){
        return $this->hasOne('App\Recibos','id','cod_transaccion')->with('cajasesion','detalle','ficha');
    }
}
