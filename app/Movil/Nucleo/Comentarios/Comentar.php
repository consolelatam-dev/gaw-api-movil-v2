<?php

namespace App\Movil\Nucleo\Comentarios;

use App\Movil\Nucleo\Planificacion\Textos;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class Comentar
{
    const MAXIMO = 255;

    private $puerta;
    private $comentarios;

    public function __construct(PuertaDeComentarios $puerta, Comentarios $comentarios)
    {
        $this->puerta = $puerta;
        $this->comentarios = $comentarios;
    }

    /**
     * El autor es quien tiene la sesión, nunca un id que mande el teléfono.
     * Se comenta aunque la tarea esté vencida o calificada.
     *
     * @param string $paraQuien PuertaDeComentarios::ALUMNO o DOCENTE
     * @param array $pedido texto, como llegó en el JSON
     * @return Comentario
     */
    public function ejecutar(Usuario $usuario, $paraQuien, $tareaId, array $pedido, DateTimeInterface $ahora)
    {
        $this->puerta->revisar($usuario, $paraQuien, $tareaId, $ahora);

        $texto = Textos::revisado(isset($pedido['texto']) ? $pedido['texto'] : null, 'texto', self::MAXIMO);
        if ($texto === '') {
            throw Rechazo::enCampo(Rechazo::COMENTARIO_VACIO, 'texto');
        }

        return $this->comentarios->agregar($tareaId, $usuario, $texto, $ahora);
    }
}
