<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Cargos;

use App\Http\Requests\CargosRequestStore;
use App\Http\Requests\CargosRequestUpdate;
use App\FichaInscripcionCargos;
use App\CicloGradoCargos;
use Carbon\Carbon;
use Datatables;
use Hashids;



use Illuminate\Support\Collection;
class CargosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 404;

    public function index()
    {
        try 
        {
            $registros = Cargos::all();
            if($registros->isEmpty())
            {
                $this->message = 'No existen registros.';
                $this->result = false;
                $this->statusCode = 200;
            }
            else
            {
                $this->records = $registros;
                $this->message = 'Consulta satisfactoria.';
                $this->result = true;
                $this->statusCode = 200; 
            }
        } 
        catch (\Exception $e) 
        {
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

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CargosRequestStore $request)
    {
       try
        {
            \DB::beginTransaction();
            if(!empty($request->es_cargo) && $request->es_cargo != null) 
            {
                $arraydatosguardados = array();
                foreach ($request->nivel_aplica as $key => $value)
                  {

                        $existeMesPago = Cargos::where('mes_pago',$request->mes_pago)
                                                ->where('descripcion',$request->descripcion)
                                                ->where('nivel_aplica',$value)
                                                ->where('tipo_cargo',$request->tipo_cargo)
                                                ->count();
                     if($existeMesPago <= 0)
                     {  

                        $nuevoRegistro = new Cargos();
                        $nuevoRegistro->fill($request->all());
                        $nuevoRegistro->aplica_becados = $request->has('aplica_becados') ? 1 : 0;
                        $nuevoRegistro->tipo_cargo = $request->input('tipo_cargo');
                        $nuevoRegistro->nivel_aplica = $value;
                        $nuevoRegistro->es_cargo = $request->has('es_cargo') ? 1 : 0;
                        $nuevoRegistro->save();

                        if($nuevoRegistro)
                        {
                            array_push($arraydatosguardados,$nuevoRegistro);
                        } 
                     }  
                  }

                 if(count($arraydatosguardados) > 0)
                 {
                    \DB::commit();
                    $this->message = "Cargo creado exitosamente ";
                    $this->result = true;
                    $this->statusCode = 200;
                    $this->records = $arraydatosguardados;       
                 }
                 else{
                    \DB::rollback();
                    $this->message = "No se pudo crear el Pago  ".$request->descripcion."Del estudiante";
                    $this->result = false;
                    $this->statusCode = 200;
                    
                 }
            }
            else
            {
                   
                   if(!empty($request->es_promocion))
                   {

                       $arraydatoscargosconpromocion =  array();
                       foreach ($request->id_cargo_sin_promo as $key => $value) 
                       {
                                
                         $cargo = Cargos::find($value);
                         if($cargo)
                         {
                            
                            $fecha_inicia_promo = empty($request->fecha_inicia_promo) ? "1969-01-01" : Carbon::createFromFormat('d-m-Y', $request->fecha_inicia_promo)->format('Y-m-d');
                            $fecha_fin_promo = empty($request->fecha_fin_promo) ? "1969-01-01" : Carbon::createFromFormat('d-m-Y', $request->fecha_fin_promo)->format('Y-m-d');
                         
                            $nuevoRegistro = new Cargos();
                            $nuevoRegistro->fill($request->all());
                            $nuevoRegistro->mes_pago = $cargo->mes_pago;
                            $nuevoRegistro->aplica_becados = $request->has('aplica_becados') ? 1 : 0;
                            $nuevoRegistro->tipo_cargo = $cargo->tipo_cargo;
                            $nuevoRegistro->es_promocion = 1;
                            $nuevoRegistro->fecha_inicia_promo = $fecha_inicia_promo." 00:00:00";
                            $nuevoRegistro->fecha_fin_promo = $fecha_fin_promo." 23:59:59";
                            $nuevoRegistro->nivel_aplica = $cargo->nivel_aplica;
                            $nuevoRegistro->es_cargo = $request->has('es_cargo') ? 1 : 0;
                            $nuevoRegistro->id_cargo_sin_promo = $value;
                            $nuevoRegistro->save();

                            if($nuevoRegistro)
                            {
                                array_push($arraydatoscargosconpromocion,$nuevoRegistro);
                            } 
                         }
                      }
                     if(count($arraydatoscargosconpromocion) > 0)
                     {
                        \DB::commit();
                        $this->message = "Cargo creado exitosamente ";
                        $this->result = true;
                        $this->statusCode = 200;
                        $this->records = $arraydatoscargosconpromocion;       
                     }
                     else{
                        throw new \Exception("No se pudo crear el cargo.");
                        
                     }
                   }
                   else{
                        $nuevoRegistro = new Cargos();
                        $nuevoRegistro->fill($request->all());
                        $nuevoRegistro->aplica_becados = $request->has('aplica_becados') ? 1 : 0;
                        $nuevoRegistro->tipo_cargo = 0;
                        $nuevoRegistro->nivel_aplica = 0;
                        $nuevoRegistro->es_cargo = 0;
                        $nuevoRegistro->save();

                        if(!$nuevoRegistro)
                        {
                            throw new \Exception("No fue posible almacenar el registro.");
                        }
                        else
                        {
                            \DB::commit();
                            $this->records = $nuevoRegistro;
                            $this->message = 'El registro se almaceno correctamente.';
                            $this->result = true;
                            $this->statusCode = 200;   
                        }
                   }                    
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try 
        {
            $registro = Cargos::find(Hashids::decode($id))[0];
            if(empty($registro))
            {
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 422;
            }
            else
            {
                $registro->fecha_inicia_promo = empty($registro->fecha_inicia_promo) ? "" :  Carbon::createFromFormat('Y-m-d H:i:s', $registro->fecha_inicia_promo)->format('d-m-Y');

                $registro->fecha_fin_promo = empty($registro->fecha_fin_promo) ? "" :  Carbon::createFromFormat('Y-m-d H:i:s', $registro->fecha_fin_promo)->format('d-m-Y');
                $this->records = $registro;
                $this->message = 'Consulta satisfactoria.';
                $this->result = true;
                $this->statusCode = 200; 
            }
        } 
        catch (\Exception $e) 
        {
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

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(CargosRequestUpdate $request, $idcargo)
    {
       try
        {
            \DB::beginTransaction();
            $id = Hashids::decode($idcargo)[0];
            $registro = Cargos::find($id);
            if(empty($registro))
            {
                \DB::rollback();
                $this->result = false;
                $this->message = 'El registro no existe.';
                $this->statusCode = 200;
            }
            else
            {

                $existeMesPago = Cargos::where('id','!=', $id)
                                        ->where('nivel_aplica',$request->nivel_aplica)
                                        ->where('tipo_cargo',$request->tipo_cargo)
                                        ->where('mes_pago',$request->mes_pago)
                                        ->where('es_promocion', true)
                                        ->first();
            
                if(count($existeMesPago) <= 0){

                    $fecha_inicia_promo = empty($request->fecha_inicia_promo) ? "1969-01-01" : Carbon::createFromFormat('d-m-Y', $request->fecha_inicia_promo)->format('Y-m-d');
                    $fecha_fin_promo = empty($request->fecha_fin_promo) ? "1969-01-01" : Carbon::createFromFormat('d-m-Y', $request->fecha_fin_promo)->format('Y-m-d');

                    $registro->descripcion = $request->input('descripcion', $registro->descripcion);
                    $registro->monto = $request->input('monto', $registro->monto);
                    $registro->aplica_becados = $request->has('aplica_becados') ? 1 : 0;
                    $registro->monto_becado = $request->input('monto_becado', $registro->monto_becado);
                    $registro->mes_pago = $request->input('mes_pago', $registro->mes_pago);
                    $registro->tipo_cargo = $request->input('tipo_cargo', $registro->tipo_cargo);
                    $registro->activo = $request->has('activo') ? 1: 0 ;
                    $registro->es_promocion = $request->has('es_promocion') ? 1 : 0;
                    $registro->fecha_inicia_promo = $fecha_inicia_promo." 00:00:00";
                    $registro->fecha_fin_promo = $fecha_fin_promo." 23:59:59";
                    $registro->id_cargo_sin_promo = empty($request->id_cargo_sin_promo) ? NULL : $request->id_cargo_sin_promo;
                    $registro->nivel_aplica = $request->input('nivel_aplica',$registro->nivel_aplica);
                    $registro->es_cargo = $request->has('es_cargo') ? 1 : 0;
                    $registro->save();


                    if(!$registro)
                    {
                        throw new \Exception("No fue posible editar el registro.");                    
                    }
                    else
                    {
                        \DB::commit();
                        $this->records = $registro;
                        $this->message = 'El registro se edito correctamente.';
                        $this->result = true;
                        $this->statusCode = 200;
                    }  
               }else{
                \DB::rollback();
                $this->message = 'Ya existe un pago con las mismas caracteristicas.';
                $this->result = false;
                $this->statusCode = 200;               
              }                 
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

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($idcargo)
    {
        try 
        {
            \DB::beginTransaction();
            $id = Hashids::decode($idcargo)[0];

            $registro = Cargos::find($id);
            if($registro)
            {
                $fichainscripcion = FichaInscripcionCargos::where('cargo_id',$id)->count();
                $ciclogrado = CicloGradoCargos::where('cargo_id',$id)->count();

                if($fichainscripcion <= 0 && $ciclogrado  <= 0 ){

                    $registro->delete();
                    \DB::commit();
                    $this->message = 'Pago eliminado correctamente.';
                    $this->result = true;
                    $this->statusCode = 200;
                }else{
                    \DB::rollback();
                    $this->message = 'No se puede eliminar este pago . Puede que ya se este asignado a un grado o un estudiante';
                    $this->result = false;
                    $this->statusCode = 200;
                }
            }
            else
            { 
                \DB::rollback();
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 200;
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
    
    public function getCargos(Request $request)
    {
        \DB::statement(\DB::raw('set @rownum=0'));
        $cargos = Cargos::select(
                \DB::raw('@rownum  := @rownum  + 1 AS rownum'),
                'id',
                'descripcion',
                'monto',
                'aplica_becados',
                'nivel_aplica'
            )->orderBy('mes_pago','asc')->get();


        $colect = new Collection;

        foreach ($cargos as $key => $value) {
            $colect->push([
                'rownum' => $value->rownum,
                'id' => $value->id,
                'descripcion' => $value->descripcion,
                'colmonto' => "Q.".$value->monto,
                'colaplica_becados' => $value->aplica_becados == 1 ? "<span class='label label-success'>SI</span>" : "<span class='label label-warning'>NO</span>",
                'nivel_aplica' => $value->nivel_aplica,
                'descripconconnivel' => $value->descripcion ." ".$this->ConvertirNiveles($value->nivel_aplica),
            ]);   
        }

        $datatables =  Datatables::of($colect->values())
            ->addColumn('action', function($admin){
                $uuid = Hashids::encode($admin['id']);
                $editar = '<a class="btn btn-info push-5-r push-10 btn-editar"   data-idregistro="'.$uuid.'"><i class="fa fa-pencil"></i></a>';
                $eliminar = '<a class="btn btn-danger push-5-r push-10 btn-eliminar" href="#modal-eliminar" data-toggle="modal" data-idregistro="'.$uuid.'"><i class="fa fa-times"></i></a>';
                return $editar." ".$eliminar;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);
        }
        return $datatables->make(true);
    }


    public function cargosNoPromo()
    {
        try 
        {
            $registros = Cargos::whereRaw('es_promocion = 0 AND activo = 1')->get(['id','descripcion','nivel_aplica']);
            if($registros->isEmpty())
            {
                $this->message = 'No existen registros.';
                $this->result = false;
                $this->statusCode = 200;
            }
            else
            {
                $this->records = $registros;
                $this->message = 'Consulta satisfactoria.';
                $this->result = true;
                $this->statusCode = 200; 
            }
        } 
        catch (\Exception $e) 
        {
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

            
    public function CargosPorNivelGrado($nivel)
    {
        try 
        {
            $reg = array();

            $niv = Hashids::decode($nivel)[0];
               
            $registro = Cargos::where('nivel_aplica',$niv)->get();

            foreach ($registro as $key => $value) {
                array_push($reg,array('id'=> $value->id,'descripcion' => $value->descripcion." ".$this->ConvertirNiveles($value->nivel_aplica)));
            }
            
            $this->message = 'Registros consultados correctamente .';
            $this->records = $reg;
            $this->result = true;
            $this->statusCode = 200;    
    
        } 
        catch (\Exception $e) 
        {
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


    public function ConvertirNiveles($nivel)
    {
        switch ($nivel) {
            case 1:
                return "Pre primaria";        
            break;
            case 2:
                return "Primaria";
            break;
            case 3:
                return "Basico Matutino";
            break;
            case 4:
                return "Basico Vespertino";
            break;
            case 5:
                return "Diversificado Matutino";
            break;
            case 6:
                return "Diversificado Vespertino";
            break;
            case 7:
                return  "Basico Normal Fin De Semana";
            break;
            case 8:
                return "Diversificado Normal Fin De Semana";
            break;
            case 9:
                return "Basico Por Madurez Fin De Semana";
            break;
            case 10:
                return "Diversificado Por Madurez Fin De Semana";
        }
    }


}

