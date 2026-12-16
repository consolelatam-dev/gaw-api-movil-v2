<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Carbon\Carbon;
use Auth;
use Hashids;
use App\Recibos;
use App\Reportes\ReportePdf;
use Excel;


class ReportesCobrosController extends Controller
{
    const RECIBOS_POR_TABLA = 200;

    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;
    private $moneda;

    public function __construct()
    {
        $this->moneda = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);
    }

    public function cobrosReport(Request $request)
    {
        try {

            $records = $this->report($request);

            $this->result = count($records['receipts']) > 0;
            $this->message = $this->result ? "Consulta exitosa." : "Sin registros";
            $this->records = $records;
            $this->statusCode = 200;
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function cobrosExportExcel(Request $request)
    {
        $records = $this->report($request);
        Excel::create('cobros-report-' . date('d- m-Y'), function ($excel) use ($records) {
            $excel->sheet('cobros-report-' . date('d-m-Y'), function ($sheet) use ($records) {
                $sheet->loadView('layouts.reportes.recibos.excelreporte', array('records' => $records));
            });
        })->export('xls');
    }

    public function cobrosExportPdf(Request $request){
        ini_set('memory_limit', '256M');
        ini_set("max_execution_time", 70);

        $records = $this->report($request);
        return (new ReportePdf('Letter'))->respuesta($this->partesDelPdf($records), 'cobros-report-'.date('d-m-Y'));
    }

    private function partesDelPdf($records)
    {
        yield view('layouts.reportes.recibos.pdf.encabezado', compact('records'))->render();
        $recibos = $records['receipts'];
        $ultimo = array_splice($recibos, -1);
        foreach (array_chunk($recibos, self::RECIBOS_POR_TABLA) as $i => $grupo) {
            yield $this->tablaDelPdf($grupo, $i * self::RECIBOS_POR_TABLA);
        }
        yield $this->tablaDelPdf($ultimo, count($recibos), $records['total']);
        yield view('layouts.reportes.recibos.pdf.pie')->render();
    }

    private function tablaDelPdf($recibos, $inicio, $total = null)
    {
        return view('layouts.reportes.recibos.pdf.tabla', compact('recibos', 'inicio', 'total'))->render();
    }

    private function report($filter)
    {
        $cajero = $this->cajeroVisible($this->decodificar($filter->receiver));
        if ($cajero === false) {
            return $this->receipts(collect());
        }

        $consulta = Recibos::with('detallerecibo.ficha_cargo', 'estudiante', 'ficha', 'cajasesion')
            ->whereBetween('created_at', [$this->fecha($filter->start_date, '00:00:00'), $this->fecha($filter->end_date, '23:59:59')]);
        $this->filtrarPorGrado($consulta, $this->decodificar($filter->ciclo), intval($filter->nivel), $this->decodificar($filter->grado));

        $estudiante = $this->decodificar($filter->student);
        if ($estudiante) {
            $consulta->whereFichaInscripcionId($estudiante);
        }
        if ($cajero) {
            $consulta->whereHas('cajasesion', function ($sesion) use ($cajero) {
                $sesion->whereCajaUserId($cajero);
            });
        }

        $orden = empty($filter->order) ? 'ASC' : $filter->order;
        return $this->receipts($consulta->orderBy('created_at', $orden)->get());
    }

    private function cajeroVisible($cajeroElegido)
    {
        $usuario = Auth::user();
        if ($usuario->isAdmin()) {
            return $cajeroElegido;
        }
        if ($usuario->isSecretary() && $usuario->cajas_usuario) {
            return $usuario->id;
        }
        return false;
    }

    private function filtrarPorGrado($consulta, $ciclo, $nivel, $grado)
    {
        if (!$ciclo && !$nivel && !$grado) {
            return;
        }

        $consulta->whereHas('ficha', function ($ficha) use ($ciclo, $nivel, $grado) {
            if ($grado) {
                $ficha->whereCicloGradoId($grado);
            }
            if ($ciclo || $nivel) {
                $ficha->whereHas('gradoa', function ($cicloGrado) use ($ciclo, $nivel) {
                    if ($ciclo) {
                        $cicloGrado->whereCicloId($ciclo);
                    }
                    if ($nivel) {
                        $cicloGrado->whereHas('grado', function ($g) use ($nivel) {
                            $g->whereNivel($nivel);
                        });
                    }
                });
            }
        });
    }

    private function fecha($valor, $hora)
    {
        $dia = empty($valor) ? Carbon::now() : Carbon::createFromFormat('d-m-Y', $valor);
        return $dia->format('Y-m-d') . ' ' . $hora;
    }

    private function decodificar($hash)
    {
        if (empty($hash) || $hash == '0') {
            return 0;
        }
        $ids = Hashids::decode($hash);
        return isset($ids[0]) ? $ids[0] : 0;
    }

    private function receipts($receipts)
    {
        $listReceipts = array();
        $total = 0;

        if (count($receipts) > 0) {
            foreach ($receipts as $receipt) {
                if($receipt->estado == 1){
                    $total += $receipt->total_receipt;
                }
                
                $receiptHead = array(
                    'recibo'        => $receipt->no_recibo,
                    'estudiante'    => $receipt->payer,
                    'grado'         => $receipt->grado,
                    'cajero'        => $receipt->receiver,
                    'fecha'         => $receipt->created_format,
                    'estado'        => $receipt->estado,
                    'total'         => $this->moneda->formatCurrency($receipt->total_receipt, 'GTQ'),
                    'cargos'        => []
                );

                if (count($receipt->detallerecibo) > 0) {
                    foreach ($receipt->detallerecibo as $detail) {
                        array_push($receiptHead['cargos'], array(
                            'cantidad'      => $detail->cantidad,
                            'monto'         => $this->moneda->formatCurrency($detail->monto, 'GTQ'),
                            'mora_aplicada' => $detail['mora_aplicada'],
                            'monto_mora'    => $this->moneda->formatCurrency($detail->monto_mora, 'GTQ'),
                            'subtotal'      => $this->moneda->formatCurrency($detail->sub_total, 'GTQ'),
                            'cargo'         => $detail->description,
                            'cargo_completo' => $detail->full_description,
                        ));
                    }
                }
                array_push($listReceipts, $receiptHead);
            }
        }

        $response = [
            'total' =>  $this->moneda->formatCurrency($total, 'GTQ'),
            'count_receipt' => count($listReceipts),
            'date_request' => Carbon::now()->format('d-m-Y H:i:s'),
            'user_request' => Auth::user()->short_name,
            'receipts' => $listReceipts
        ];
        return $response;
    }
}
