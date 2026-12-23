<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Comentarios\Comentar;
use App\Movil\Nucleo\Comentarios\Comentario;
use App\Movil\Nucleo\Comentarios\PuertaDeComentarios;
use App\Movil\Nucleo\Comentarios\VerComentarios;
use App\Movil\Nucleo\Cursos\Entrega;
use App\Movil\Nucleo\Docencia\AbrirEntregaDeAlumno;
use App\Movil\Nucleo\Docencia\CalificarEntrega;
use App\Movil\Nucleo\Docencia\EntregaDeAlumno;
use App\Movil\Nucleo\Docencia\VerTareaConEntregas;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Http\Request;

/** La pantalla de una tarea del docente (W-13): entregas, notas y comentarios. Las reglas son las mismas de la app. */
class EntregasEnLaWebController
{
    use CuerpoJson;
    use PedidoDeLaWeb;

    public function ver(Request $request, VerTareaConEntregas $verTarea, $tareaId)
    {
        $abierta = $verTarea->ejecutar($this->usuario($request), $tareaId, new DateTimeImmutable());
        $tarea = $abierta->tarea;

        return response()->json([
            'tarea' => [
                'id' => $tarea->id,
                'unidad' => $abierta->unidadId,
                'titulo' => $tarea->titulo,
                'instrucciones' => $tarea->instrucciones,
                'valor' => $tarea->valor,
                'abre' => $this->fecha($tarea->abre),
                'vence' => $this->fecha($tarea->vence),
            ],
            'entregas' => array_map(function (EntregaDeAlumno $de) {
                $alumno = $de->alumno;

                return [
                    'alumno' => ['id' => $alumno->id, 'nombres' => $alumno->nombres, 'apellidos' => $alumno->apellidos],
                    'entrega' => $this->entrega($de->entrega),
                ];
            }, $abierta->entregas),
        ]);
    }

    public function calificar(Request $request, CalificarEntrega $calificar, $tareaId, $alumnoId)
    {
        $entrega = $calificar->ejecutar(
            $this->usuario($request), $tareaId, $alumnoId, $this->pedido($request), new DateTimeImmutable()
        );

        return response()->json($this->entrega($entrega));
    }

    /** El navegador va directo al archivo, con un enlace que vence. */
    public function archivo(Request $request, AbrirEntregaDeAlumno $abrir, $tareaId, $alumnoId)
    {
        $enlace = $abrir->ejecutar($this->usuario($request), $tareaId, $alumnoId, new DateTimeImmutable());

        return redirect()->away($enlace->direccion);
    }

    public function comentarios(Request $request, VerComentarios $ver, $tareaId)
    {
        $pagina = $ver->ejecutar(
            $this->usuario($request), PuertaDeComentarios::DOCENTE, $tareaId, $request->query('antes_de'), new DateTimeImmutable()
        );

        return response()->json([
            'comentarios' => array_map([$this, 'comentario'], $pagina->comentarios),
            'hay_mas' => $pagina->hayMas,
        ]);
    }

    public function comentar(Request $request, Comentar $comentar, $tareaId)
    {
        $comentario = $comentar->ejecutar(
            $this->usuario($request), PuertaDeComentarios::DOCENTE, $tareaId, $this->pedido($request), new DateTimeImmutable()
        );

        return response()->json($this->comentario($comentario), 201);
    }

    private function entrega(Entrega $entrega)
    {
        return [
            'estado' => $entrega->estado,
            'nota' => $entrega->nota,
            'entregada_el' => $this->fecha($entrega->entregadaEl),
            'archivo' => $entrega->archivo,
        ];
    }

    private function comentario(Comentario $comentario)
    {
        return [
            'id' => $comentario->id,
            'texto' => $comentario->texto,
            'fecha' => $this->fecha($comentario->fecha),
            'autor' => $comentario->autor,
            'es_docente' => $comentario->esDelDocente,
        ];
    }

    private function fecha(DateTimeInterface $fecha = null)
    {
        return $fecha ? $fecha->format('d/m/Y H:i') : null;
    }
}
