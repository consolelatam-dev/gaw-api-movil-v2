<?php

namespace App;

use App\Establecimiento\TalonarioRecibos;
use Auth;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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
        'talonario',
        'vuelto',
        'estado',
        'uuid',
        'serie',
        'numero',
        'xml_certificado',
        'xml_enviado',
        'motivo_anulacion',
        'xml_anulacion',
        'fecha_anulacion'
    ];

    protected $appends = [
        'created_format',
        'payer',
        'receiver',
        'total_receipt',
        'total_receipt_sin_mora',
        'grado',
        'fel',
        'certificate',
    ];

    public function detalle()
    {
        return $this->hasMany('App\ReciboDetalles', 'recibo_id', 'id')->with('ficha_cargo');
    }

    public function detallerecibo()
    {
        return $this->hasMany('App\ReciboDetalles', 'recibo_id', 'id');
    }

    public function estudiante()
    {
        return $this->hasOne('App\FichaInscripciones', 'id', 'ficha_inscripcion_id')->with('solo_estudiante', 'ciclogrado_reporte');
    }
    public function cajasesion()
    {
        return $this->hasOne('App\CajaSesiones', 'id', 'caja_sesion_id')->with('caja');
    }

    public function ficha()
    {
        return $this->hasOne('App\FichaInscripciones', 'id', 'ficha_inscripcion_id')->with('estudiante', 'gradoa');
    }

    //appends
    public function getCreatedFormatAttribute()
    {
        return Carbon::createFromFormat('Y-m-d H:i:s', $this->created_at)->format('d-m-Y H:i:s');
    }

    public function getPayerAttribute()
    {
        if (is_null($this->estudiante->solo_estudiante)) {
            return 'N/D';
        }

        return $this->estudiante->solo_estudiante->nombre_completo;
    }

    public function getReceiverAttribute()
    {
        if (is_null($this->cajasesion->caja)) {
            return 'N/D';
        }

        return $this->cajasesion->caja->cajero->short_name;
    }

    public function getTotalReceiptAttribute()
    {
        $total = 0;
        if (is_null($this->detallerecibo)) {
            return $total;
        }

        foreach ($this->detallerecibo as $detalle) {
            $total += $detalle->sub_total;
        }
        return $total;
    }

    public function getTotalReceiptSinMoraAttribute()
    {
        $total = 0;
        if (is_null($this->detallerecibo)) {
            return $total;
        }

        foreach ($this->detallerecibo as $detalle) {
            $total += $detalle->sub_total_sin_mora;
        }
        return $total;
    }

    public function getGradoAttribute()
    {
        if (is_null($this->ficha)) {
            if (is_null($this->ficha->gradoa)) {
                return '';
            }
        }
        return $this->ficha->gradoa->gradocompleto;
    }

    public function getCertificateAttribute()
    {
        if (is_null($this->uuid) || $this->uuid ==='') {
            return false;
        }

        return true;
    }

    public function getFelAttribute()
    {
        return session()->get('PARAMETROS')['EMISOR_FEL'] === "TRUE";
    }

    public function document()
    {
        return $this->hasOne('App\PrintDocumentos', 'cod_documento', 'id_documento');
    }

    /**
     * Siguiente número del documento dentro de su talonario.
     * Talonario null = numeración general; cada talonario cuenta desde 1.
     * Si el cliente no usa talonarios no se consulta la columna (puede no existir en su base).
     */
    public static function getDocumentNumber($document, $talonario = null)
    {
        $consulta = Recibos::whereIdDocumento($document)->lockForUpdate();

        if (!is_null($talonario)) {
            $consulta->where('talonario', $talonario);
        } elseif (TalonarioRecibos::enUso(session('PARAMETROS'))) {
            $consulta->whereNull('talonario');
        }

        $max = $consulta->max(\DB::raw('CAST(no_recibo AS UNSIGNED)'));

        return $max ? intval($max) + 1 : 1;
    }
}
