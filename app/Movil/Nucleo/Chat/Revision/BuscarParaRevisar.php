<?php

namespace App\Movil\Nucleo\Chat\Revision;

use App\Movil\Nucleo\Chat\PuertaDelChat;
use App\Movil\Nucleo\Rechazo;

/** Lo que el administrador ve antes de dar un motivo: a quién y qué conversaciones, sin los textos. */
class BuscarParaRevisar
{
    const LETRAS_MINIMAS = 3;
    const RESULTADOS = 20;

    private $puerta;
    private $revisiones;

    public function __construct(PuertaDelChat $puerta, Revisiones $revisiones)
    {
        $this->puerta = $puerta;
        $this->revisiones = $revisiones;
    }

    /** @return AlumnoEncontrado[] */
    public function alumnos($texto)
    {
        $this->puerta->revisarEncendido();
        if (!is_string($texto) || mb_strlen(trim($texto), 'UTF-8') < self::LETRAS_MINIMAS) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'texto');
        }

        return $this->revisiones->buscarAlumnos(trim($texto), self::RESULTADOS);
    }

    /** @return ConversacionRevisable[] */
    public function conversaciones($alumnoId)
    {
        $this->puerta->revisarEncendido();

        return $this->revisiones->deAlumno($alumnoId);
    }
}
