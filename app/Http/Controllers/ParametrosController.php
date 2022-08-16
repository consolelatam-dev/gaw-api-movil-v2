<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParametroUpdateRequest;
use App\Parametros;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ParametrosController extends Controller
{
    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 500;

    public function get(Request $request)
    {
        try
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

            if ($request->session()->has('PARAMETROS')) {
                $request->session()->forget('PARAMETROS');
            }

            $request->session()->put('PARAMETROS', $parametros);

            if ($request->session()->has('PARAMETROS')) {
                $this->message = "sesion iniciada correctamente";
                $this->records = $parametros;
                $this->result = true;
                $this->statusCode = 200;
            } else {
                throw new \Exception("No se inicio la sesion");
            }

        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(ParametroUpdateRequest $request)
    {
        try {

            $registro = Parametros::whereParametro($request->parametro)->first();

            if (empty($registro)) {

                $this->result = false;
                $this->message = 'El registro no existe.';
                $this->statusCode = 422;
            } else {
                \DB::beginTransaction();
                $registro->valor = $request->input('valor', $registro->valor);
                $registro->save();
                if (!$registro) {
                    throw new \Exception("No fue posible editar el registro.");
                } else {
                    \DB::commit();
                    $this->get($request);
                    $this->records = $registro;
                    $this->message = 'El registro se edito correctamente.';
                    $this->result = true;
                    $this->statusCode = 200;
                }
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function ajustes()
    {
        try
        {
            $parametros = $this->getByCategoria('AJUSTES');
            $this->records = $parametros;
            $this->message = 'Consulta satisfactoria.';
            $this->result = true;
            $this->statusCode = 200;

        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }

    }

    private function getByCategoria($categoria)
    {
        $parametros = Parametros::whereCategoria($categoria)->get();

        if ($parametros->isEmpty()) {
            throw new \Exception("No existen parametros para la categoria: " . $categoria);
        }
        return $parametros;
    }

    private function getByCategoriaLikeParametro($categoria, $parametro)
    {
        $parametros = Parametros::whereCategoria($categoria)->where('parametro', 'like', '%' . $parametro . '%')->get();
        if ($parametros->isEmpty()) {
            throw new \Exception("No existen parametros para la categoria: " . $categoria);
        }
        return $parametros;
    }
}
