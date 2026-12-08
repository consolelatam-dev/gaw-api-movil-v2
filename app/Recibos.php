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

    //function report by range date
    public static function groupByRangeDate($startDate, $endDate, $order)
    {
        if (Auth::user()->isAdmin()) {
            return self::with('detallerecibo')->whereBetween('created_at', [$startDate, $endDate])->orderBy('created_at', $order)->get();
        }

        if (Auth::user()->isSecretary() && Auth::user()->cajas_usuario) {
            return self::with('detallerecibo')->whereBetween('created_at', [$startDate, $endDate])->whereHas('cajasesion', function ($q) {
                $q->whereCajaUserId(Auth::user()->id);
            })->orderBy('created_at', $order)->get();
        }
    }

    public static function groupByCiclo($startDate, $endDate, $ciclo, $order)
    {
        if (Auth::user()->isAdmin()) {
            return self::with('detallerecibo')->whereHas('ficha', function ($ficha) use ($ciclo) {
                $ficha->whereHas('gradoa', function ($grado) use ($ciclo) {
                    $grado->whereCicloId($ciclo);
                });
            })->whereBetween('created_at', [$startDate, $endDate])->orderBy('created_at', $order)->get();
        }

        if (Auth::user()->isSecretary() && Auth::user()->cajas_usuario) {
            return self::with('detallerecibo')->whereBetween('created_at', [$startDate, $endDate])->whereHas('cajasesion', function ($q) {
                $q->whereCajaUserId(Auth::user()->id);
            })->whereHas('ficha', function ($ficha) use ($ciclo) {
                $ficha->whereHas('gradoa', function ($grado) use ($ciclo) {
                    $grado->whereCicloId($ciclo);
                });
            })->orderBy('created_at', $order)->get();
        }
    }

    public static function groupByCicloAndNivel($startDate, $endDate, $ciclo, $nivel, $order)
    {
        if (Auth::user()->isAdmin()) {
            return self::with('detallerecibo')->whereHas('ficha', function ($ficha) use ($ciclo, $nivel) {
                $ficha->whereHas('gradoa', function ($grado) use ($ciclo, $nivel) {
                    $grado->whereCicloId($ciclo)->whereHas('grado', function ($g) use ($nivel) {
                        $g->whereNivel($nivel);
                    });
                });
            })->whereBetween('created_at', [$startDate, $endDate])->orderBy('created_at', $order)->get();
        }

        if (Auth::user()->isSecretary() && Auth::user()->cajas_usuario) {
            return self::with('detallerecibo')->whereBetween('created_at', [$startDate, $endDate])->whereHas('cajasesion', function ($q) {
                $q->whereCajaUserId(Auth::user()->id);
            })->whereHas('ficha', function ($ficha) use ($ciclo, $nivel) {
                $ficha->whereHas('gradoa', function ($grado) use ($ciclo, $nivel) {
                    $grado->whereCicloId($ciclo)->whereHas('grado', function ($g) use ($nivel) {
                        $g->whereNivel($nivel);
                    });
                });
            })->orderBy('created_at', $order)->get();
        }
    }

    public static function groupByCicloNivelAndGrado($startDate, $endDate, $ciclo, $nivel, $grado, $order)
    {
        if (Auth::user()->isAdmin()) {
            return self::with('detallerecibo')->whereHas('ficha', function ($ficha) use ($ciclo, $nivel, $grado) {
                $ficha->whereCicloGradoId($grado)->whereHas('gradoa', function ($grado) use ($ciclo, $nivel) {
                    $grado->whereCicloId($ciclo)->whereHas('grado', function ($g) use ($nivel) {
                        $g->whereNivel($nivel);
                    });
                });
            })->whereBetween('created_at', [$startDate, $endDate])->orderBy('created_at', $order)->get();
        }

        if (Auth::user()->isSecretary() && Auth::user()->cajas_usuario) {
            return self::with('detallerecibo')->whereBetween('created_at', [$startDate, $endDate])->whereHas('cajasesion', function ($q) {
                $q->whereCajaUserId(Auth::user()->id);
            })->whereHas('ficha', function ($ficha) use ($ciclo, $nivel, $grado) {
                $ficha->whereCicloGradoId($grado)->whereHas('gradoa', function ($grado) use ($ciclo, $nivel) {
                    $grado->whereCicloId($ciclo)->whereHas('grado', function ($g) use ($nivel) {
                        $g->whereNivel($nivel);
                    });
                });
            })->orderBy('created_at', $order)->get();
        }
    }

    public static function groupByCicloNivelGradoAndEstudiante($startDate, $endDate, $ciclo, $nivel, $grado, $student, $order)
    {
        if (Auth::user()->isAdmin()) {
            return self::with('detallerecibo')->whereHas('ficha', function ($ficha) use ($ciclo, $nivel, $grado) {
                $ficha->whereCicloGradoId($grado)->whereHas('gradoa', function ($grado) use ($ciclo, $nivel) {
                    $grado->whereCicloId($ciclo)->whereHas('grado', function ($g) use ($nivel) {
                        $g->whereNivel($nivel);
                    });
                });
            })->whereFichaInscripcionId($student)->whereBetween('created_at', [$startDate, $endDate])->orderBy('created_at', $order)->get();
        }

        if (Auth::user()->isSecretary() && Auth::user()->cajas_usuario) {
            return self::with('detallerecibo')->whereFichaInscripcionId($student)->whereBetween('created_at', [$startDate, $endDate])->whereHas('cajasesion', function ($q) {
                $q->whereCajaUserId(Auth::user()->id);
            })->whereHas('ficha', function ($ficha) use ($ciclo, $nivel, $grado) {
                $ficha->whereCicloGradoId($grado)->whereHas('gradoa', function ($grado) use ($ciclo, $nivel) {
                    $grado->whereCicloId($ciclo)->whereHas('grado', function ($g) use ($nivel) {
                        $g->whereNivel($nivel);
                    });
                });
            })->orderBy('created_at', $order)->get();
        }
    }

    public static function groupByCicloNivelGradoEstudianteAndCajero($startDate, $endDate, $ciclo, $nivel, $grado, $student, $cajero, $order)
    {
        if (Auth::user()->isAdmin()) {
            return self::with('detallerecibo')->whereHas('ficha', function ($ficha) use ($ciclo, $nivel, $grado) {
                $ficha->whereCicloGradoId($grado)->whereHas('gradoa', function ($grado) use ($ciclo, $nivel) {
                    $grado->whereCicloId($ciclo)->whereHas('grado', function ($g) use ($nivel) {
                        $g->whereNivel($nivel);
                    });
                });
            })->whereFichaInscripcionId($student)->whereBetween('created_at', [$startDate, $endDate])->whereHas('cajasesion', function ($q) use ($cajero) {
                $q->whereCajaUserId($cajero);
            })->orderBy('created_at', $order)->get();
        }

        if (Auth::user()->isSecretary() && Auth::user()->cajas_usuario) {
            return self::with('detallerecibo')->whereFichaInscripcionId($student)->whereBetween('created_at', [$startDate, $endDate])->whereHas('cajasesion', function ($q) {
                $q->whereCajaUserId(Auth::user()->id);
            })->whereHas('ficha', function ($ficha) use ($ciclo, $nivel, $grado) {
                $ficha->whereCicloGradoId($grado)->whereHas('gradoa', function ($grado) use ($ciclo, $nivel) {
                    $grado->whereCicloId($ciclo)->whereHas('grado', function ($g) use ($nivel) {
                        $g->whereNivel($nivel);
                    });
                });
            })->orderBy('created_at', $order)->get();
        }
    }

    public static function groupByCajero($startDate, $endDate, $cajero, $order)
    {
        if (Auth::user()->isAdmin()) {
            return self::with('detallerecibo')->whereBetween('created_at', [$startDate, $endDate])->whereHas('cajasesion', function ($q) use ($cajero) {
                $q->whereCajaUserId($cajero);
            })->orderBy('created_at', $order)->get();
        }

        if (Auth::user()->isSecretary() && Auth::user()->cajas_usuario) {
            return self::with('detallerecibo')->whereBetween('created_at', [$startDate, $endDate])->whereHas('cajasesion', function ($q) {
                $q->whereCajaUserId(Auth::user()->id);
            })->orderBy('created_at', $order)->get();
        }
    }

    public static function groupByGradoAndCajero($startDate, $endDate, $grado, $cajero, $order)
    {
        if (Auth::user()->isAdmin()) {
            return self::with('detallerecibo')->whereHas('ficha', function ($ficha) use ($grado) {
                $ficha->whereCicloGradoId($grado);
            })->whereBetween('created_at', [$startDate, $endDate])->whereHas('cajasesion', function ($q) use ($cajero) {
                $q->whereCajaUserId($cajero);
            })->orderBy('created_at', $order)->get();
        }

        if (Auth::user()->isSecretary() && Auth::user()->cajas_usuario) {
            return self::with('detallerecibo')->whereBetween('created_at', [$startDate, $endDate])->whereHas('cajasesion', function ($q) {
                $q->whereCajaUserId(Auth::user()->id);
            })->whereHas('ficha', function ($ficha) use ($grado) {
                $ficha->whereCicloGradoId($grado);
            })->orderBy('created_at', $order)->get();
        }
    }

}
