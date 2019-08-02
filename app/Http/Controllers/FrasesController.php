<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Frases;
use App\Http\Requests\FrasesRequestStore;
use App\Http\Requests\FrasesRequestUpdate;
use Auth;
use Hashids;
use Datatables;
class FrasesController extends Controller
{
	private $message = "";
	private $result = false;
	private $records = array();
	private $statusCode = 200;
	public function index(Request $request){
		try {

			$frases = Frases::where('user_id' , $request->user()->id)->orderBy('created_at','desc')->get();

			if(count($frases) > 0){
    			$this->result = true;
    			$this->message = "Se consultaron correctamente las frases.";
    			$this->records = $frases;
    			$this->statusCode = 200;
    		}else{
    			$this->result = false;
    			$this->message = "No existen frases.";
    			$this->statusCode = 200;
    		}
 
    	} catch (\Exception $e) {
    		$this->result = false;
    		$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
  			$this->statusCode = 200;
    	}
    	finally {
    		$response = [
    			'result' => $this->result,
    			'message' => $this->message,
    			'records' => $this->records
    		];

    		return response()->json($response,$this->statusCode);

    	}
	}

	public function getFrases(Request $request){
		\DB::statement(\DB::raw('set @rownum=0'));
        $frases =  Frases::select([
        	\DB::raw('@rownum  := @rownum  + 1 AS rownum'),
             'id',
             'frase',
             'autor',
             'user_id',
        ])->where('user_id' , $request->user()->id)->orderBy('created_at','desc')->get();

        $datatables =  Datatables::of($frases)
            ->addColumn('action', function($admin){
               $id = Hashids::encode($admin->id); 
                $editar = '<a class="btn btn-info push-5-r push-10 btn-editar"   data-idregistro="'.$id.'"><i class="fa fa-pencil"></i></a>';
                $eliminar = '<a class="btn btn-danger push-5-r push-10 btn-eliminar" data-idregistro="'.$id.'"><i class="fa fa-times"></i></a>';
                return $editar." ".$eliminar;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);
        }
        return $datatables->make(true);
	}
    public function show($fraseid){
        try {
            $id = Hashids::decode($fraseid)[0]; 
            $frase = Frases::find($id);

            
            if($frase){
                    $this->result = true;
                    $this->message = "La frase se consulto  correctamente.";
                    $this->statusCode = 200;
                    $this->records = $frase;
                
            }else{
                $this->result = false;
                $this->message = "No existe la frase.";
                $this->statusCode = 200;
            }
 
        } catch (\Exception $e) {
            $this->result = false;
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
            $this->statusCode = 200;
        }
        finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];

            return response()->json($response,$this->statusCode);

        }
    }
    public function store(FrasesRequestStore $request){
    	try {
    		\DB::beginTransaction();

    		$frasenueva = Frases::create([
    			'user_id' => $request->user()->id,
    			'frase' => $request->frase,
    			'autor' => $request->autor
    		]);

    		if($frasenueva){
    			\DB::commit();
    			$this->result = true;
    			$this->message = "La frase Se guardo correctamente.";
    			$this->records = $frasenueva;
    			$this->statusCode = 200;
    		}else{
    			\DB::rollback();
    			$this->result = false;
    			$this->message = "No se pudo guardar la frase.";
    			$this->statusCode = 200;
    		}
 
    	} catch (\Exception $e) {
    		\DB::rollback();
    		$this->result = false;
    		$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
  			$this->statusCode = 200;
    	}
    	finally {
    		$response = [
    			'result' => $this->result,
    			'message' => $this->message,
    			'records' => $this->records
    		];

    		return response()->json($response,$this->statusCode);

    	}
    }
    public function update(Request $request, $fraseid){
    	try {
    		\DB::beginTransaction();
    		$id = Hashids::decode($fraseid)[0]; 
    		$frase = Frases::find($id);

    		
    		if($frase){
    			$updated = $frase->update([
    				'frase' => $request->input("frase",$frase->frase),
    				'autor' => $request->input("autor",$frase->autor)
    			]);

    			if($updated){
    				\DB::commit();
	    			$this->result = true;
	    			$this->message = "La frase Se edito correctamente.";
	    			$this->records = $frase;
	    			$this->statusCode = 200;
    			}else{
    				\DB::rollback();
	    			$this->result = false;
	    			$this->message = "No se pudo editar la frase.";
	    			$this->statusCode = 200;
    			}
    		}else{
    			\DB::rollback();
    			$this->result = false;
    			$this->message = "No existe la frase.";
    			$this->statusCode = 200;
    		}
 
    	} catch (\Exception $e) {
    		\DB::rollback();
    		$this->result = false;
    		$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
  			$this->statusCode = 200;
    	}
    	finally {
    		$response = [
    			'result' => $this->result,
    			'message' => $this->message,
    			'records' => $this->records
    		];

    		return response()->json($response,$this->statusCode);

    	}
    }
    public function destroy($fraseid){
    	try {
    		\DB::beginTransaction();
    		$id = Hashids::decode($fraseid)[0]; 
    		$frase = Frases::find($id);

    		
    		if($frase){
    			$deleted = $frase->delete();
    			if($deleted){
    				\DB::commit();
	    			$this->result = true;
	    			$this->message = "La frase se elimino correctamente.";
	    			$this->statusCode = 200;
    			}else{
    				\DB::rollback();
	    			$this->result = false;
	    			$this->message = "No se pudo eliminar la frase.";
	    			$this->statusCode = 200;
    			}
    		}else{
    			\DB::rollback();
    			$this->result = false;
    			$this->message = "No existe la frase.";
    			$this->statusCode = 200;
    		}
 
    	} catch (\Exception $e) {
    		\DB::rollback();
    		$this->result = false;
    		$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
  			$this->statusCode = 200;
    	}
    	finally {
    		$response = [
    			'result' => $this->result,
    			'message' => $this->message,
    			'records' => $this->records
    		];

    		return response()->json($response,$this->statusCode);

    	}
    }


    public function MostrarFrases(Request $request){
    	try {
    		$randomtotal =  ($request->cantidaddatos  <= count(Frases::all())  ? $request->cantidaddatos : count(Frases::all()));
			$frases = Frases::with('user')->get()->random($randomtotal);
            $array_frase = array();
            if(count($frases) > 1){
                foreach ($frases as $key => $value) {
                    $arr = [
                        'frase' => $value->frase,
                        'autor' => $value->autor,
                        'usuario' => $value->user->nombre_completo
                    ];
                    array_push($array_frase,$arr);
                }
            }else{
                    $arr = [
                            'frase' => $frases->frase,
                            'autor' => $frases->autor,
                            'usuario' => $frases->user->nombre_completo
                    ];
                    array_push($array_frase,$arr);
             }

			if(count($array_frase) > 0){
    			$this->result = true;
    			$this->message = "Se consultaron correctamente las frases.";
    			$this->records = $array_frase;
    			$this->statusCode = 200;
    		}else{
    			$this->result = false;
    			$this->message = "No existen frases.";
    			$this->statusCode = 200;
    		}
 
    	} catch (\Exception $e) {
    		$this->result = false;
    		$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
  			$this->statusCode = 200;
    	}
    	finally {
    		$response = [
    			'result' => $this->result,
    			'message' => $this->message,
    			'records' => $this->records
    		];

    		return response()->json($response,$this->statusCode);

    	}
    }
}
