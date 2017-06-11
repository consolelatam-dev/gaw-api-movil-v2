<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\TipoFaltasRequestStore;
use App\Http\Requests\TipoFaltasRequestUpdate;
use Datatables;
use Hashids;
use App\TipoFaltas;
use App\FaltaSanciones;

class TipoFaltasController extends Controller
{
    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 404;
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TipoFaltasRequestStore $request)
    {
        try
        {
            \DB::beginTransaction();
            $nuevotipo = new TipoFaltas();
            $nuevotipo->fill($request->all());
            $nuevotipo->save();

            if($nuevotipo){
                \DB::commit();
                $this->result = true;
                $this->message = "El tipo falta  ".$nuevotipo->descripcion." se guardo correctamente.";
                $this->statusCode = 200;
                $this->records = $nuevotipo;
            }else{
                \DB::rollback();
                $this->result = false;
                $this->message = "No se pudo guardar";
                $this->statusCode = 200;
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($idtipo)
    {
        
        try
        {
            $id = Hashids::decode($idtipo)[0];
            $consulta = TipoFaltas::find($id);
            if($consulta){

                $this->result = true;
                $this->message = "Se consulto el registro correctamente.";
                $this->statusCode = 200;
                $this->records = $consulta;
            }else{

                $this->result = false;
                $this->message = "No existe el registro.";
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
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(TipoFaltasRequestUpdate $request, $idtipo)
    {
        try
        {
            \DB::beginTransaction();
            $id = Hashids::decode($idtipo)[0];

            $tipofaltas = TipoFaltas::find($id);

            if($tipofaltas){
                $tipofaltas->fill($request->all());
                $tipofaltas->save();

                if($tipofaltas){
                    \DB::commit();
                    $this->result = true;
                    $this->message = "Se actualizo correctamente el registro.";
                    $this->statusCode = 200;
                }else{                
                    \DB::rollback();
                    $this->result = false;
                    $this->message = "No se pudo actualizar el registro.";
                    $this->statusCode = 200;
                }
            }else{

                \DB::rollback();
                $this->result = false;
                $this->message = "No existe el tipo falta";
                $this->statusCode = 200;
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

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($idtipo)
    {
        try
        {
            \DB::beginTransaction();
            $id = Hashids::decode($idtipo)[0];

            $tipofaltas = TipoFaltas::find($id);

            if($tipofaltas){
                $faltasancion = FaltaSanciones::where('tipo_falta_id',$id)->count();

                if($faltasancion <= 0){
                    
                    $tipofaltas->delete();
                    if($tipofaltas){
                        \DB::commit();
                        $this->result = true;
                        $this->message = "Se elimino correctamente el tipo de falta.";
                        $this->statusCode = 200;
                    }else{
                    \DB::rollback();
                        $this->result = false;
                        $this->message = "Ocurrio un problema al intentar eliminar tipo de falta";
                        $this->statusCode = 200;

                    }
                }else{
                    \DB::rollback();
                    $this->result = false;
                    $this->message = "No se pudo eliminar el tipo de falta , puede que este asignado a una falta";
                    $this->statusCode = 200;
                }

            }else{

                \DB::rollback();
                $this->result = false;
                $this->message = "No existe el tipo falta";
                $this->statusCode = 200;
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

    public function getTipoFaltas(Request $request){

         \DB::statement(\DB::raw('set @rownum=0'));
        $tipofaltas = TipoFaltas::select(
                \DB::raw('@rownum  := @rownum  + 1 AS rownum'),
                'id',
                'descripcion',
                'sancion',
                'nivel'
            )->orderBy('id','desc')->get();

        $datatables =  Datatables::of($tipofaltas)
            ->addColumn('niveles',function($tipo){
                $nivel = '';
                switch ($tipo->nivel) {
                    case  1:
                      $nivel = '<label class="label label-info">Leve</label>';
                    break;
                    case 2:
                       $nivel = '<label class="label label-warning">Medio</label>';
                    break;
                    case 3:
                       $nivel = '<label class="label label-danger">Grave</label>';
                    break;
                }
                return $nivel;
            })
            ->addColumn('action', function($tipo){
                $uuid = Hashids::encode($tipo->id);
                $editar = '<a class="btn btn-info push-5-r push-10 btn-editar"   data-idregistro="'.$uuid.'"><i class="fa fa-pencil"></i></a>';
                $eliminar = '<a class="btn btn-danger push-5-r push-10 btn-eliminar" href="#modal-eliminar" data-toggle="modal" data-idregistro="'.$uuid.'"><i class="fa fa-times"></i></a>';
                return $editar." ".$eliminar;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);
        }
        return $datatables->make(true);
    }
}
