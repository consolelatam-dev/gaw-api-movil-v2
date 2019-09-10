<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Carbon\Carbon;

class Recibos extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'recibos';

    protected $fillable = [
        'ficha_inscripcion_id',
        'id_documento',
    	'caja_sesion_id',
    	'no_recibo',
        'vuelto',
        'estado'
    ];

    protected $apends = [
        'created_format'
    ];

    public function detalle()
    {
    	return $this->hasMany('App\ReciboDetalles','recibo_id','id')->with('ficha_cargo');
    }

    public function detallerecibo()
    {
        return $this->hasMany('App\ReciboDetalles','recibo_id','id');
    }



    public function estudiante()
    {
        return $this->hasOne('App\FichaInscripciones','id','ficha_inscripcion_id')->with('solo_estudiante','ciclogrado_reporte');
    }
    public function cajasesion()
    {
        return $this->hasOne('App\CajaSesiones','id','caja_sesion_id')->with('caja');
    }

    public function ficha(){
        return $this->hasOne('App\FichaInscripciones','id','ficha_inscripcion_id')->with('estudiante','gradoa');
    }

    public function getCreatedFormatAttribute(){
        return Carbon::createFromFormat('Y-m-d H:i:s', $this->created_at)->format('d-m-Y H:i:s');
    }

    public function document(){
        return $this->hasOne('App\PrintDocumentos','cod_documento','id_documento');
    }


    public static function getDocumentNumber($document){
        if( count( Recibos::where('id_documento', $document)->get() ) > 0 ){
            return intval( Recibos::where('id_documento',$document)->get()->last()->no_recibo ) + 1;
        }
        return 1;
    }

}
