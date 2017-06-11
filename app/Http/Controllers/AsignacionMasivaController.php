<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AsignacionMasivaRequest;
use App\Http\Requests\ActivarCambiarMontoMensualidadesRequest;
use App\Http\Requests\AsignarCargosGradosRequest;

use App\Cargos;
use App\CicloGradoCargos;
use App\CicloGrados;
use App\Ciclos;
use App\Grados;
use App\Jornadas;
use App\Secciones;

use Datatables;
use Hashids;


class AsignacionMasivaController extends Controller
{
    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;


    public function nuevoCiclo(AsignacionMasivaRequest $request)
    {
       try
        {
            \DB::beginTransaction();

            $ciclo = new Ciclos();
            $ciclo->ciclo = $request->ciclo;
            $ciclo->save();

            $seccion = Secciones::where('letra', 'A')->first();

            $grados = Grados::where('activo', 1)->get();

            foreach ($grados as $key => $grado) 
            {
                $cicloGrado = new CicloGrados();
                $cicloGrado->ciclo_id = $ciclo->id;
                $cicloGrado->grado_id = $grado->id;
                $cicloGrado->seccion_id = $seccion->id;
                $cicloGrado->save();


                $cargos = Cargos::whereRaw('activo = 1 AND tipo_cargo = 1 AND es_promocion = 0 AND es_cargo = 1 AND nivel_aplica = ? ',[$grado->nivel])->orderBy('mes_pago','asc')->get();

                foreach ($cargos as $key => $cargo) 
                {
                    //if($grado->nivel == $cargo->nivel_aplica)
                    //{
                        $cicloGradoCargo = new CicloGradoCargos();
                        $cicloGradoCargo->ciclo_id = $ciclo->id;
                        $cicloGradoCargo->grado_id = $grado->id;
                        $cicloGradoCargo->cargo_id = $cargo->id;
                        $cicloGradoCargo->monto = $cargo->monto;
                        $cicloGradoCargo->save();
                    //}
                }

            }

            \DB::commit();
            $this->records = $ciclo;
            $this->message = 'La asignación masiva se almaceno correctamente.';
            $this->result = true;
            $this->statusCode = 200;
        }
        catch (\Exception $e) 
        {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        }
        finally
        {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }


    public function activarCambiarMontoMensualidades(ActivarCambiarMontoMensualidadesRequest $request)
    {
       try
        {
            \DB::beginTransaction();

            $mensualidades = Cargos::where('tipo_cargo', 1)->get();

            foreach ($mensualidades as $key => $value) 
            {
                if($value->mes_pago <= $request->ultimo_mes)
                {
                    $cargo = Cargos::find($value->id);
                    $cargo->monto = $request->input('nuevo_monto', $cargo->monto);
                    $cargo->activo = 1;
                    $cargo->save();
                }
                else
                {
                    $cargo = Cargos::find($value->id);
                    $cargo->activo = 0;
                    $cargo->save();
                }
            }
            \DB::commit();
            $this->records = $mensualidades;
            $this->message = 'La activación masiva se realizo correctamente.';
            $this->result = true;
            $this->statusCode = 200;
        }
        catch (\Exception $e) 
        {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        }
        finally
        {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function asignarCargosGrados(AsignarCargosGradosRequest $request)
    {
       try
        {
            \DB::beginTransaction();
            $ciclo = Ciclos::find($request->ciclo_id);

            if($ciclo)
            {
                $cargos = json_decode($request->cargos, true);
                foreach ($cargos as $key => $value) 
                {
                    $grados = json_decode($request->grados, true);
                    foreach ($grados as $llave => $valor) 
                    {
                        $existeCicloCargoGrado = CicloGradoCargos::whereRaw("ciclo_id = ? AND grado_id = ? AND cargo_id = ? ",[$ciclo->id, $valor['id'], $value['id']])->first();
                        if($existeCicloCargoGrado)
                        {
                            \DB::rollback();
                            $this->message = 'Existe el cargo en el grado.';
                            $this->result = false;
                            $this->statusCode = 200;
                        }
                        else
                        {
                            $cargo = Cargos::find($value['id']);
                            $asignarcargogrados = new CicloGradoCargos();
                            $asignarcargogrados->ciclo_id = $ciclo->id;
                            $asignarcargogrados->grado_id = $valor['id'];
                            $asignarcargogrados->cargo_id = $cargo->id;
                            $asignarcargogrados->monto = $cargo->monto;
                            $asignarcargogrados->save();
                        }
                    }
                }
                \DB::commit;
                $this->message = "Asigancion masiva de cargos a grados completa.";
                $this->result = true;
                $this->statusCode = 200;
            }
            else
            {
                throw new \Exception("No existe el ciclo.");                
            }
        }
        catch (\Exception $e) 
        {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        }
        finally
        {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function showCiclos(Request $request,$id)
    {
       try
        {
            $registro = Ciclos::find(Hashids::decode($id))[0];
            if($registro)
            {
                $this->message = "Consulta satisfactoria.";
                $this->result = true;
                $this->statusCode = 200;
                $this->records = $registro;
            }
            else
            {
                throw new \Exception("No existe el registro");
            }
        }
        catch (\Exception $e) 
        {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        }
        finally
        {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }

    }

    public function getCiclos(Request $request)
    {
        \DB::statement(\DB::raw('set @rownum=0'));
        $ciclos = Ciclos::select(
                \DB::raw('@rownum  := @rownum  + 1 AS rownum'),
                'id',
                'ciclo',
                'activo'
            )->get();

        $datatables =  Datatables::of($ciclos)
            ->addColumn('gradosxciclo',function($cicl){
                $id = Hashids::encode($cicl->id);
                $columna = '<a class="btn btn-info btn-xs vergradosxciclo" data-idregistro="'.$id.'">Grados asignados al ciclo</a>';
                return $columna;
            })
            ->addColumn('visibilidad',function($cicl){
                $id = Hashids::encode($cicl->id);
                $columna = $cicl->activo == 1 ? '<a class="label label-success" data-idregistro="'.$id.'">Habilitado</a>' : '<a class="label label-warning" data-idregistro="'.$id.'">Desabilitado</a>'; 
                
                return $columna;
            })
            ->addColumn('acciones',function($cicl){
                $uuid = Hashids::encode($cicl->id);
                $editar = '<a class="btn btn-info push-5-r push-10 btn-editar"   data-idregistro="'.$uuid.'"><i class="fa fa-pencil"></i></a>';
                $eliminar = '<a class="btn btn-danger push-5-r push-10 btn-eliminar"  data-idregistro="'.$uuid.'"><i class="fa fa-times"></i></a>';
                return $editar." ".$eliminar;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);
        }
        return $datatables->make(true);
    }

}
