<?php 
namespace App\repositories;
use App\Cursos;
use App\CicloGrados;
use App\DocenteCursos;
use App\FichaInscripciones;
use App\Notas;
class RecuperacionesRepository{
	 
	private $minimoCursosAPerder = 0;
	private $cantidadBimestresDeGrado = 0;
	private $idgrado = "";
	private $idcurso = "";



	private function ObtenerTotalCursosDeGradoDisponibles($idgrado){
			$asignacioncursoagrados = DocenteCursos::with('curso')
												->where('ciclo_grado_id',$idgrado)
												->where('estado',1)->get();

			$fichaMuestraDelGrado = FichaInscripciones::where('ciclo_grado_id',$idgrado)->first();

			$totalCursosDelGrado = 0;

			foreach ($asignacioncursoagrados as $key => $value) {
				$validarcurso = Cursos::where('activo',1)->find($value->curso_id);

				if($validarcurso){

					$nota = Notas::where('ficha_inscripcion_id',$fichaMuestraDelGrado->id)
								  ->where('docente_curso_id',$value->id)
								  ->count();

					if($nota > 0){
						$totalCursosDelGrado++;
					}
				}	
			}		


			return $totalCursosDelGrado;

	}




  private function ObtenerNotasDelCurso($notasPerdioEstudiante){

		$alumnoysuscursosperdidos = array();

		foreach ($notasPerdioEstudiante as $key => $notaspedieron) {
			if($this->idcurso != ""){
				if($this->idcurso == $notaspedieron['docente_curso_id']){
					array_push($alumnoysuscursosperdidos,$notaspedieron);
				}
			}else{
				array_push($alumnoysuscursosperdidos,$notaspedieron);
			}

		}

		return $alumnoysuscursosperdidos;

  }


   private function NotasPerdioEstudiante($notasEstudiante){
   			$totalNotasPerdidas = 0;
			$notasPerdioEstudiante = array();

			foreach ($notasEstudiante as $nota) {
				switch ($this->cantidadBimestresDeGrado) {
					case 1:
						$summaypromedionotas = ($nota->nota1)/$this->cantidadBimestresDeGrado;
					break;
					case 2:
						$summaypromedionotas = ($nota->nota1 +$nota->nota2)/$this->cantidadBimestresDeGrado;
					break;
					case 3:
						$summaypromedionotas = ($nota->nota1 + $nota->nota2 + $nota->nota3)/$this->cantidadBimestresDeGrado;
					break;
					case 4:
						$summaypromedionotas = ($nota->nota1 + $nota->nota2 + $nota->nota3 + $nota->nota4)/$this->cantidadBimestresDeGrado;
					break;
				}
				if($summaypromedionotas < 60){
					$totalNotasPerdidas++;
					array_push($notasPerdioEstudiante, collect(array(
						'id' => $nota->id,
						'ficha_inscripcion_id' => $nota->ficha_inscripcion_id,
						'docente_curso_id' => $nota->docente_curso_id,
						'nota_recuperacion' => $nota->nota_recuperacion,
						'resultado_recuperacion' => $nota->resultado_recuperacion,
						'finalizar_ingreso_bimestres' => $nota->finalizar_ingreso_bimestres,
						'finalizar_ingreso_recuperaciones' => $nota->finalizar_ingreso_recuperaciones,
						'promedio_curso' => $summaypromedionotas,
						'curso' => $nota->docentecurso->curso->nombre,
					)));
				}
			}


			return $notasPerdioEstudiante;


			/*
					array(
						'id' => $nota->id,
						'ficha_inscripcion_id' => $nota->ficha_inscripcion_id,
						'docente_curso_id' => $nota->docente_curso_id,
						'nota_recuperacion' => $nota->nota_recuperacion,
						'resultado_recuperacion' => $nota->resultado_recuperacion,
						'finalizar_ingreso_bimestres' => $nota->finalizar_ingreso_bimestres,
						'promedio_curso' => $summaypromedionotas,
						'curso' => $nota->docentecurso->curso->nombre,
					)

			*/


   }


	private function RecorrerFichas($arreglofichas){
		$alumnosQuePerdieronYEnRecuperacion = array('perdieron' => array(),'recuperacion' => array());
		

		foreach ($arreglofichas as $valorficha) {
			$notaEstudiante = Notas::with('docentecurso')->where('ficha_inscripcion_id',$valorficha->id)
									->where('finalizar_ingreso_bimestres',1)
									->get();

			 $notasPerdioEstudiante = $this->NotasPerdioEstudiante($notaEstudiante);
			$totalNotasPerdidas = count($notasPerdioEstudiante);

			if($totalNotasPerdidas > 0){

				$alumnoysuscursosperdidos = $this->ObtenerNotasDelCurso($notasPerdioEstudiante);

				if(count($alumnoysuscursosperdidos) > 0){
					$array_estudianteYnotas = array();
					if(count($alumnoysuscursosperdidos) > 0){
						$array_estudianteYnotas = array(
								'ficha_id' => $valorficha->id,
								'estudiante' => $valorficha->solo_estudiante->nombre_completo,
								'cantidad_notasperdidas' => $totalNotasPerdidas,
								'notas' => $alumnoysuscursosperdidos
						);
					}
					if($totalNotasPerdidas > $this->minimoCursosAPerder){
						array_push($alumnosQuePerdieronYEnRecuperacion['perdieron'], $array_estudianteYnotas);
					}else{
						array_push($alumnosQuePerdieronYEnRecuperacion['recuperacion'], $array_estudianteYnotas);
					}

				}

			}
		}


		return $alumnosQuePerdieronYEnRecuperacion;



	}


	public function GradoYCursosConRecuperaciones($idgrado,$idcurso){

		$grado = CicloGrados::with('grado')->find($idgrado);	
		

		//$totalCursosDelGrado = $this->ObtenerTotalCursosDeGradoDisponibles($idgrado);

		$recuperacionesEstudiantes = array();

		$this->cantidadBimestresDeGrado = $grado->grado->cantidad_ingreso_notas;
		$this->minimoCursosAPerder = $grado->grado->min_cursos_perder;

		$this->idgrado = $idgrado;
		$this->idcurso = $idcurso;

		$fichaInscripciones = FichaInscripciones::with('solo_estudiante')
												->where('ciclo_grado_id',$this->idgrado)
												->get();


		//$this->RecorrerFichas($fichaInscripciones);

		//return $this->idcurso;

		return  $this->RecorrerFichas($fichaInscripciones);//response()->json($this->RecorrerFichas($fichaInscripciones));

	}

	public function CursosPerdidosPorEstudiante($idestudiante){
		$notas_perdio = array();
		$estudiante = FichaInscripciones::with('solo_estudiante','ciclogrado_reporte')->find($idestudiante);

		$this->cantidadBimestresDeGrado = $estudiante->ciclogrado_reporte->grado->cantidad_ingreso_notas;
		$this->minimoCursosAPerder = $estudiante->ciclogrado_reporte->grado->min_cursos_perder;
		$this->idgrado = $estudiante->ciclo_grado_id;
		$this->idcurso = '';

		    $notaEstudiante = Notas::with('docentecurso')->where('ficha_inscripcion_id',$idestudiante)
									->where('finalizar_ingreso_bimestres',1)
									->get();

			$notasPerdioEstudiante = $this->NotasPerdioEstudiante($notaEstudiante);
			$totalNotasPerdidas = count($notasPerdioEstudiante);

			if($totalNotasPerdidas > 0){

				$alumnoysuscursosperdidos = $this->ObtenerNotasDelCurso($notasPerdioEstudiante);

				if(count($alumnoysuscursosperdidos) > 0){
					$array_estudianteYnotas = array();
					if(count($alumnoysuscursosperdidos) > 0){
						$array_estudianteYnotas = array(
								'ficha_id' => $estudiante->id,
								'estudiante' => $estudiante->solo_estudiante->nombre_completo,
								'cantidad_notasperdidas' => $totalNotasPerdidas,
								'notas' => $alumnoysuscursosperdidos
						);
					}

					array_push($notas_perdio,$array_estudianteYnotas);
					

				}

			}
		return $notas_perdio;

		//$alumnosQuePerdieronYEnRecuperacion = array('perdieron' => array(),'recuperacion' => array());
	}		
}


?> 