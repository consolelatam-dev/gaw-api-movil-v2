<?php

namespace App\Http\Controllers;
//s
use Illuminate\Http\Request;
use App\Http\Requests\CicloRequestUpdate;
use App\CicloGrados;
use App\CicloGradoCargos;
use App\Ciclos;
use Hashids;
class CiclosController extends Controller
{
    protected $statusCode = 200;
    protected $message = "";
    protected $result = false;
    protected $records = array();

    public function index()
    {
        try 
        {
            $registro = Ciclos::where('activo','=',1)->orderBy('ciclo','DESC')->get();

            if($registro)
            {
                $this->message = 'El registro se consulto exitosamente';
                $this->result  = true;
                $this->records = $registro;
                $this->statusCode = 200;
            }
        } 
        catch (Exception $e) 
        {
              $this->message = $e->getMessage(); 
              $this->result = false;
              $this->statusCode = 200; 
        }
        finally {
            $response = [
                'message' => $this->message,
                'records' => $this->records,
                'result'  => $this->result
            ];

            return response()->json($response,$this->statusCode);
        }

    }

    public function show($id)
    {
        
        try 
        {
            $registro = Ciclos::find(Hashids::decode($id))[0];

            if($registro)
            {
                $this->message = 'El registro se consulto exitosamente';
                $this->result  = true;
                $this->records = $registro;
                $this->statusCode = 200;
            }else{
                $this->message = 'No existe el registro.';
                $this->result  = false;
                $this->statusCode = 200;
            }
        } 
        catch (Exception $e) 
        {
              $this->message = $e->getMessage(); 
              $this->result = false;
              $this->statusCode = 200; 
        }
        finally {
            $response = [
                'message' => $this->message,
                'records' => $this->records,
                'result'  => $this->result
            ];

            return response()->json($response,$this->statusCode);
        }
    }


    public function update(CicloRequestUpdate $request,$idciclo)
    {

       try
        {
            \DB::beginTransaction();

            $id = Hashids::decode($idciclo)[0];

            $registro = Ciclos::where('ciclo',$request->ciclo)
                              ->where('id','!=',$id)
                              ->count();

            if($registro <= 0){
                


                $consulta = Ciclos::find($id);

                $update = $consulta->update([
                        'ciclo'  => $request->ciclo,
                        'activo' => $request->has('activo') && $request->activo==1 ? 1 : 0
                ]);

                if($update){
                    \DB::commit();
                    $this->message = 'El ciclo se actualizo correctamente';
                    $this->result  = true;
                    $this->statusCode = 200;
                    $this->records = $consulta;
                }else{
                    \DB::rollback();
                      $this->message = "No se pudo actualizar el ciclo"; 
                      $this->result = false;
                      $this->statusCode = 200; 
                }
            }else{
              \DB::rollback();
              $this->message = "Ya existe un ciclo con el  mismo año."; 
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

    public function destroy($idciclo)
    {
        try 
        {
            \DB::beginTransaction();
            $id = Hashids::decode($idciclo)[0];
            $ciclo  = Ciclos::find($id);

            if($ciclo){
               $ciclogrado =  CicloGrados::where('ciclo_id',$id)->count();
               $ciclogradocargo = CicloGradoCargos::where('ciclo_id',$id)->count();

               if($ciclogrado <= 0 && $ciclogradocargo <= 0){
                  $ciclo->delete();
                  \DB::commit();
                  $this->message = "Ciclo Eliminado exitosamente."; 
                  $this->result = true;
                  $this->statusCode = 200; 
               }else{
                 \DB::rollback();
                  $this->message = "No se pudo eliminar el ciclo . Puede que hayan grados asignados al ciclo o cargos."; 
                  $this->result = false;
                  $this->statusCode = 200;
               }
            }else{
                 \DB::rollback();
                  $this->message = "No existe el registro."; 
                  $this->result = false;
                  $this->statusCode = 200;              
            }

        } 
        catch (Exception $e) 
        {
              $this->message = $e->getMessage(); 
              $this->result = false;
              $this->statusCode = 200; 
        }
        finally {
            $response = [
                'message' => $this->message,
                'records' => $this->records,
                'result'  => $this->result
            ];

            return response()->json($response,$this->statusCode);
        }
    }


    public function obtenerSesionCiclo(Request $request, $id)
    {
        try 
        {
            if($request->session()->has('idciclosxgradosensesion'))
            {
                $request->session()->forget('idciclosxgradosensesion');
            }
            $ciclosgrado = Ciclos::find(Hashids::decode($id))[0];
            
            if($ciclosgrado)
            {
              $datossecion =  array(
                        'id' => $id,
                        'ciclo' => $ciclosgrado->ciclo
                    );


                $request->session()->put('idciclosxgradosensesion',$datossecion);
                
                if($request->session()->has('idciclosxgradosensesion'))
                {
                    $this->message = "sesion iniciada correctamente";
                    $this->records = $request->session()->get('idciclosxgradosensesion');
                    $this->result = true;
                    $this->statusCode = 200;
                }
                else
                {
                    throw new \Exception("No se inicio la sesion");
                }
            }
            else
            {
                throw new \Exception("No existe el ciclo");
                
            }       
        } 
        catch (Exception $e) 
        {
              $this->message = $e->getMessage(); 
              $this->result = false;
              $this->statusCode = 200; 
        }
        finally {
            $response = [
                'message' => $this->message,
                'records' => $this->records,
                'result'  => $this->result
            ];

            return response()->json($response,$this->statusCode);
        }
    }


    public function cambiarCicloSesion($id)
    {
        try
        {
            session()->forget('ciclo');

            if(session()->has('ciclo')) 
            {
                session()->forget('ciclo');
            }
           
            $ciclo = Ciclos::find($id);

            session()->put('ciclo', $ciclo);

            $this->records = $ciclo;
            $this->message = "Cambio de ciclo.";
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

    
    public function cambiarCicloSesionDisciplina($id)
    {
        try
        {
            session()->forget('ciclosesiondisciplina');

            if(session()->has('ciclosesiondisciplina')) 
            {
                session()->forget('ciclosesiondisciplina');
            }
           
            $ciclo = Ciclos::find($id);

            session()->put('ciclosesiondisciplina', $ciclo);

            $this->records = $ciclo;
            $this->message = "Cambio de ciclo.";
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

    public function cambarCicloSesionSolvencia($id){
        try
        {
            session()->forget('ciclosesionsolvencia');

            if(session()->has('ciclosesionsolvencia')) 
            {
                session()->forget('ciclosesionsolvencia');
            }
           
            $ciclo = Ciclos::find($id);

            session()->put('ciclosesionsolvencia', $ciclo);

            $this->records = $ciclo;
            $this->message = "Cambio de ciclo.";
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



    public function ObtenerCiclosActivos()
    {
        try 
        {
            $registro = Ciclos::where('activo','=',1)->orderBy('ciclo','DESC')->get();
            
            $arrayconidhasheado = array();
            foreach ($registro as $key => $value){
                array_push($arrayconidhasheado, array(
                        'id' => Hashids::encode($value->id),
                        'ciclo' => $value->ciclo
                ));
            }
            if(count($arrayconidhasheado) > 0)
            {
                $this->message = 'El registro se consulto exitosamente';
                $this->result  = true;
                $this->records = $arrayconidhasheado;
                $this->statusCode = 200;
            }
        } 
        catch (Exception $e) 
        {
              $this->message = $e->getMessage(); 
              $this->result = false;
              $this->statusCode = 200; 
        }
        finally {
            $response = [
                'message' => $this->message,
                'records' => $this->records,
                'result'  => $this->result
            ];

            return response()->json($response,$this->statusCode);
        }

    }

}
