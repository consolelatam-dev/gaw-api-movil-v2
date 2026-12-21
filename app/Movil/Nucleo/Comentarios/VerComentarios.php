<?php

namespace App\Movil\Nucleo\Comentarios;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Reglas 85 a 88: una página de los comentarios de la tarea. */
class VerComentarios
{
    const POR_PAGINA = 30;

    private $puerta;
    private $comentarios;

    public function __construct(PuertaDeComentarios $puerta, Comentarios $comentarios)
    {
        $this->puerta = $puerta;
        $this->comentarios = $comentarios;
    }

    /**
     * @param string $paraQuien PuertaDeComentarios::ALUMNO o DOCENTE
     * @param string|null $antesDe como llegó en la dirección
     * @return PaginaDeComentarios
     */
    public function ejecutar(Usuario $usuario, $paraQuien, $tareaId, $antesDe, DateTimeInterface $ahora)
    {
        $this->puerta->revisar($usuario, $paraQuien, $tareaId, $ahora);

        // Se pide uno de más: si llega, es que quedan comentarios más viejos
        $filas = $this->comentarios->anteriores($tareaId, $this->idValido($antesDe), self::POR_PAGINA + 1);
        $hayMas = count($filas) > self::POR_PAGINA;

        return new PaginaDeComentarios(array_reverse(array_slice($filas, 0, self::POR_PAGINA)), $hayMas);
    }

    private function idValido($antesDe)
    {
        if ($antesDe === null) {
            return null;
        }
        if (!is_string($antesDe) || !preg_match('/\A[1-9][0-9]{0,9}\z/', $antesDe)) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'antes_de');
        }

        return (int) $antesDe;
    }
}
