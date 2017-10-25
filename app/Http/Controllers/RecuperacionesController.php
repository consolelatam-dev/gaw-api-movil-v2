<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\repositories\RecuperacionesRepository;
use App\Cursos;
use App\CicloGrados;
use App\DocenteCursos;
use App\FichaInscripciones;
use App\Notas;
use Hashids;
class RecuperacionesController extends Controller
{
	protected $statusCode = 200;
    protected $message = "";
    protected $result = false;
    protected $records = array();
	protected $repositoryRecuperacion;


    public function __construct(RecuperacionesRepository $repositoryRecuperacion){
			$this->repositoryRecuperacion = $repositoryRecuperacion;
	}

	public function ConsultarRecuperacionesGradoYCurso(Request $request){
		try {
			$idgrado = Hashids::decode($request->idgrado)[0];
			$idcurso = Hashids::decode($request->idcurso)[0];


	        $consultarrecuperaciones = $this->repositoryRecuperacion->GradoYCursosConRecuperaciones($idgrado,$idcurso);
	        $existeperdieron = count($consultarrecuperaciones['perdieron']);
	        $existerecuperan = count($consultarrecuperaciones['recuperacion']);

			if($existeperdieron > 0 || $existerecuperan > 0){
				$this->result = true;
				$this->message = "Recuperaciones consultadas exitosamente !";
				$this->records = $consultarrecuperaciones;
				$this->statusCode = 200;
			}else{
				$this->result = false;
				$this->message = "No Existen estudiantes con recuperaciones o que perdieron el curso";
				$this->statusCode = 200;
			}
		} catch (\Exception $e) {
			$this->result = false;
			$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error.';
			$this->statusCode = 500;
		}
		finally{
			$response = [
				'result' => $this->result,
				'message' => $this->message,
				'records' => $this->records
			];

			return response()->json($response,$this->statusCode);
		}

	}





}
