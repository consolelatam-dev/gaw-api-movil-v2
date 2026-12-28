<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Recibos;
use Log;
use App\Impl\ReciboFelImpl;

class FelController extends Controller
{
    
    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;

    public function certificar($id)
    {
        // Un turno por recibo, para no mandarlo dos veces a la vez. No se bloquea la fila con lockForUpdate
        // porque los cobros también bloquean los recibos, y se frenarían mientras la SAT responde
        $turno = 'certificar-recibo-' . \DB::getDatabaseName() . '-' . (int) $id;
        $tengoElTurno = false;

        try
        {
            $tengoElTurno = \DB::selectOne('select get_lock(?, 0) as tomado', [$turno])->tomado == 1;

            if (!$tengoElTurno) {
                $this->result = false;
                $this->message = "El recibo ya se está certificando. Espera un momento y revisa la lista.";

                return; // La respuesta la arma el finally
            }

            \DB::beginTransaction();

            $recibo = Recibos::find($id);

            if ($recibo && ($recibo->certificate || $recibo->estado == 0)) {
                \DB::rollback();
                $this->result = false;
                $this->message = "El recibo #" . $recibo->no_recibo . ($recibo->certificate ? " ya estaba certificado." : " está anulado.");

                return; // La respuesta la arma el finally
            }

            if (session()->get('PARAMETROS')['EMISOR_FEL'] === "TRUE") {
                $fel = app(ReciboFelImpl::class);
                $responseFel = $fel->toSign($recibo);
                Log::info($responseFel);
                if (!$responseFel['resultado']) {
                    throw new \Exception("No fue posible certificar el recibo en la SAT.".$responseFel['mensaje']);
                } else {
                    $reciboCertificado = $recibo->update([
                        'uuid' => $responseFel['records']['uuid'],
                        'serie' => $responseFel['records']['serie'],
                        'numero' => $responseFel['records']['numero'],
                        'xml_certificado' => $responseFel['records']['xml_certificado'],
                        'xml_enviado' => $responseFel['records']['xml_enviado'],
                    ]);

                    if (!$reciboCertificado) {
                        throw new \Exception("No fue posible actualizar la certificacion del recibo.");
                    }
                    \DB::commit();
                    $this->result = true;
                    $this->message = "El recibo fue certificado: ".$responseFel['mensaje'];
                    $this->statusCode = 200;
                    $this->records =$responseFel['records'];
                }
            }else{
                throw new \Exception("No esta afiliado a facturacion electronica, comuniquese con su administrador.");
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            if ($tengoElTurno) {
                \DB::selectOne('select release_lock(?) as soltado', [$turno]);
            }

            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }
}
