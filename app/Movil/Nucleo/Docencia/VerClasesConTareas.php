<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Las clases del docente en una sola lista, para elegir una y su unidad en la pantalla Tareas. */
class VerClasesConTareas
{
    private $verGrados;
    private $docencia;

    public function __construct(VerGrados $verGrados, Docencia $docencia)
    {
        $this->verGrados = $verGrados;
        $this->docencia = $docencia;
    }

    /** @return array ['ciclo' => int|null, 'clases' => ClaseConTareas[]] */
    public function ejecutar(Usuario $usuario, DateTimeInterface $ahora)
    {
        $resultado = $this->verGrados->ejecutar($usuario, $ahora);
        $ciclo = $resultado['ciclo'];
        $resumenes = $ciclo ? $this->docencia->resumenDeUnidades($usuario->id, $ciclo, $ahora) : [];
        $clases = [];
        foreach ($resultado['grados'] as $grado) {
            foreach ($grado->cursos as $curso) {
                $clases[] = new ClaseConTareas(
                    $curso->clase, "$grado->nombre - $curso->nombre", $curso->unidades, $resumenes
                );
            }
        }

        return ['ciclo' => $ciclo, 'clases' => $clases];
    }
}
