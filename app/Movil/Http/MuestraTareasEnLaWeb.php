<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Comentarios\Comentar;
use App\Movil\Nucleo\Comentarios\Comentario;
use App\Movil\Nucleo\Comentarios\VerComentarios;
use App\Movil\Nucleo\Cursos\Entrega;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Http\Request;

/** Lo que las pantallas de una tarea muestran igual al docente y al alumno: la entrega, los comentarios y las fechas. */
trait MuestraTareasEnLaWeb
{
    use CuerpoJson;
    use PedidoDeLaWeb;

    /** @param string $paraQuien ALUMNO o DOCENTE, de PuertaDeComentarios */
    private function paginaDeComentarios(Request $request, VerComentarios $ver, $paraQuien, $tareaId)
    {
        $pagina = $ver->ejecutar(
            $this->usuario($request), $paraQuien, $tareaId, $request->query('antes_de'), new DateTimeImmutable()
        );

        return response()->json([
            'comentarios' => array_map([$this, 'comentario'], $pagina->comentarios),
            'hay_mas' => $pagina->hayMas,
        ]);
    }

    private function guardarComentario(Request $request, Comentar $comentar, $paraQuien, $tareaId)
    {
        $comentario = $comentar->ejecutar(
            $this->usuario($request), $paraQuien, $tareaId, $this->pedido($request), new DateTimeImmutable()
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
