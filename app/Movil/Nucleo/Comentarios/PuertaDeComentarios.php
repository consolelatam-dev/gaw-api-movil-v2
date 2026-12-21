<?php

namespace App\Movil\Nucleo\Comentarios;

use App\Movil\Nucleo\Docencia\Docencia;
use App\Movil\Nucleo\Docencia\ElegirCiclo;
use App\Movil\Nucleo\Entregas\BuscarTareaDelAlumno;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/**
 * Reglas 81 a 83: quién puede leer y escribir en los comentarios de una tarea.
 * Ver y comentar pasan por aquí, para que las dos acciones dejen entrar a las mismas personas.
 */
class PuertaDeComentarios
{
    const ALUMNO = 'alumno';
    const DOCENTE = 'docente';

    private $tareaDelAlumno;
    private $elegirCiclo;
    private $docencia;

    public function __construct(BuscarTareaDelAlumno $tareaDelAlumno, ElegirCiclo $elegirCiclo, Docencia $docencia)
    {
        $this->tareaDelAlumno = $tareaDelAlumno;
        $this->elegirCiclo = $elegirCiclo;
        $this->docencia = $docencia;
    }

    /**
     * Cada ruta dice para quién es. Quien no tenga ese rol recibe sin_permiso; una tarea ajena, lo mismo que una que no
     * existe. El encargado no entra por ninguna de las dos (regla 83).
     *
     * @param string $paraQuien ALUMNO o DOCENTE
     */
    public function revisar(Usuario $usuario, $paraQuien, $tareaId, DateTimeInterface $ahora)
    {
        if ($paraQuien === self::ALUMNO) {
            // Lanza tarea_no_encontrada si no es suya, también si está inscrito solo en el año siguiente
            $this->tareaDelAlumno->ejecutar($usuario, $tareaId, $ahora);

            return;
        }
        $ciclo = $this->elegirCiclo->ejecutar($usuario, $ahora);
        if (!$ciclo || !$this->docencia->tieneTarea($usuario->id, $ciclo, $tareaId)) {
            throw new Rechazo(Rechazo::TAREA_NO_ENCONTRADA);
        }
    }
}
