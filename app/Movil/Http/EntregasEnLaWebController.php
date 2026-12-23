<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Comentarios\Comentar;
use App\Movil\Nucleo\Comentarios\PuertaDeComentarios;
use App\Movil\Nucleo\Comentarios\VerComentarios;
use App\Movil\Nucleo\Docencia\AbrirEntregaDeAlumno;
use App\Movil\Nucleo\Docencia\CalificarEntrega;
use App\Movil\Nucleo\Docencia\EntregaDeAlumno;
use App\Movil\Nucleo\Docencia\VerTareaConEntregas;
use DateTimeImmutable;
use Illuminate\Http\Request;

/** La pantalla de una tarea del docente (W-13): entregas, notas y comentarios. Las reglas son las mismas de la app. */
class EntregasEnLaWebController
{
    use MuestraTareasEnLaWeb;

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
        return $this->paginaDeComentarios($request, $ver, PuertaDeComentarios::DOCENTE, $tareaId);
    }

    public function comentar(Request $request, Comentar $comentar, $tareaId)
    {
        return $this->guardarComentario($request, $comentar, PuertaDeComentarios::DOCENTE, $tareaId);
    }
}
