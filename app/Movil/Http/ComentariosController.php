<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Comentarios\Comentar;
use App\Movil\Nucleo\Comentarios\Comentario;
use App\Movil\Nucleo\Comentarios\PuertaDeComentarios;
use App\Movil\Nucleo\Comentarios\VerComentarios;
use DateTimeImmutable;
use Illuminate\Http\Request;

/** Los comentarios de una tarea, para el alumno y para el docente. Las reglas están en el núcleo. */
class ComentariosController
{
    use MuestraCursos;

    public function verComoAlumno(Request $request, VerComentarios $ver, $tareaId)
    {
        return $this->ver($request, $ver, PuertaDeComentarios::ALUMNO, $tareaId);
    }

    public function verComoDocente(Request $request, VerComentarios $ver, $tareaId)
    {
        return $this->ver($request, $ver, PuertaDeComentarios::DOCENTE, $tareaId);
    }

    public function comentarComoAlumno(Request $request, Comentar $comentar, $tareaId)
    {
        return $this->comentar($request, $comentar, PuertaDeComentarios::ALUMNO, $tareaId);
    }

    public function comentarComoDocente(Request $request, Comentar $comentar, $tareaId)
    {
        return $this->comentar($request, $comentar, PuertaDeComentarios::DOCENTE, $tareaId);
    }

    private function ver(Request $request, VerComentarios $ver, $paraQuien, $tareaId)
    {
        $pagina = $ver->ejecutar(
            $this->usuario($request), $paraQuien, $tareaId, $request->query('antes_de'), new DateTimeImmutable()
        );

        return response()->json([
            'comentarios' => array_map([$this, 'comentario'], $pagina->comentarios),
            'hay_mas' => $pagina->hayMas,
        ]);
    }

    private function comentar(Request $request, Comentar $comentar, $paraQuien, $tareaId)
    {
        $pedido = $request->isJson() ? $request->json()->all() : [];
        $comentario = $comentar->ejecutar(
            $this->usuario($request), $paraQuien, $tareaId, is_array($pedido) ? $pedido : [], new DateTimeImmutable()
        );

        return response()->json($this->comentario($comentario), 201);
    }

    private function comentario(Comentario $comentario)
    {
        return [
            'id' => $comentario->id,
            'texto' => $comentario->texto,
            'fecha' => $this->fecha($comentario->fecha),
            'autor' => ['nombre' => $comentario->autor, 'es_docente' => $comentario->esDelDocente],
        ];
    }
}
