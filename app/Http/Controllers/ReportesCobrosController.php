<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Carbon\Carbon;
use Auth;
use Hashids;
use App\Recibos;
use Excel;


class ReportesCobrosController extends Controller
{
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

            $this->result = count($records) > 0 ? true : false;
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
        $view =  \View::make('layouts.reportes.recibos.pdfreporte', compact('records'))->render();
        $pdf = \App::make('dompdf.wrapper');
        $pdf->loadHTML($view);
        return $pdf->stream('cobros-report-'.date('d-m-Y'));
      }

    private function report($filter)
    {

        $order = empty($filter->order) ? "ASC" : $filter->order;
        $startDate = empty($filter->start_date) ? Carbon::now()->format('Y-m-d') . " 00:00:00" : Carbon::createFromFormat('d-m-Y', $filter->start_date)->format('Y-m-d') . " 00:00:00";
        $endDate = empty($filter->end_date) ? Carbon::now()->format('Y-m-d') . " 23:59:59" : Carbon::createFromFormat('d-m-Y', $filter->end_date)->format('Y-m-d') . " 23:59:59";



        $ciclo =  ($filter->ciclo == "0") ? 0 : Hashids::decode($filter->ciclo)[0];
        $nivel = intval($filter->nivel);

        $grado = ($filter->grado == "0") ? 0 : Hashids::decode($filter->grado)[0];
        $student = ($filter->student == "0") ? 0 : Hashids::decode($filter->student)[0];
        $receiver = ($filter->receiver == "0" || empty($filter->receiver)) ? 0 : Hashids::decode($filter->receiver)[0];

        $data = array();

        if ($ciclo == 0 && $nivel == 0 && $grado == 0 && $student == 0 && $receiver == 0) {
            $data = Recibos::groupByRangeDate($startDate, $endDate, $order);
        }

        if ($ciclo != 0 && $nivel == 0 && $grado == 0 && $student == 0 && $receiver == 0) {
            $data = Recibos::groupByCiclo($startDate, $endDate, $ciclo, $order);
        }

        if ($ciclo != 0 && $nivel != 0 && $grado == 0 && $student == 0 && $receiver == 0) {
            $data = Recibos::groupByCicloAndNivel($startDate, $endDate, $ciclo, $nivel, $order);
        }

        if ($ciclo != 0 && $nivel != 0 && $grado != 0 && $student == 0 && $receiver == 0) {
            $data = Recibos::groupByCicloNivelAndGrado($startDate, $endDate, $ciclo, $nivel, $grado, $order);
        }

        if ($ciclo != 0 && $nivel != 0 && $grado != 0 && $student != 0 && $receiver == 0) {
            $data = Recibos::groupByCicloNivelGradoAndEstudiante($startDate, $endDate, $ciclo, $nivel, $grado, $student, $order);
        }

        if ($ciclo != 0 && $nivel != 0 && $grado != 0 && $student != 0 && $receiver != 0) {
            $data = Recibos::groupByCicloNivelGradoEstudianteAndCajero($startDate, $endDate, $ciclo, $nivel, $grado, $student, $receiver, $order);
        }

        if ($ciclo == 0 && $nivel == 0 && $grado == 0 && $student == 0 && $receiver != 0) {
            $data = Recibos::groupByCajero($startDate, $endDate, $receiver, $order);
        }

        if ($ciclo != 0 && $nivel != 0 && $grado != 0 && $student == 0 && $receiver != 0) {
            $data = Recibos::groupByGradoAndCajero($startDate, $endDate, $grado, $receiver, $order);
        }

        return $this->receipts($data);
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
