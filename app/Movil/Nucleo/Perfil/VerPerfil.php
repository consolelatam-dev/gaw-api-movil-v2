<?php

namespace App\Movil\Nucleo\Perfil;

use App\Movil\Nucleo\Alumnos\ConsultarAlumnos;
use App\Movil\Nucleo\Notas\Notas;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerPerfil
{
    private $alumnos;
    private $notas;

    public function __construct(ConsultarAlumnos $alumnos, Notas $notas)
    {
        $this->alumnos = $alumnos;
        $this->notas = $notas;
    }

    /** @return array ['grado' => string|null, 'hijos' => Alumno[]] */
    public function ejecutar(Usuario $usuario, DateTimeInterface $hoy)
    {
        switch ($usuario->rol()) {
            case 'alumno':
                return ['grado' => $this->gradoDe($usuario->id, $hoy), 'hijos' => []];
            case 'encargado':
                return ['grado' => null, 'hijos' => $this->alumnos->ejecutar($usuario, $hoy)];
            default:
                return ['grado' => null, 'hijos' => []];
        }
    }

    /**
     * El del ciclo de este año. Si solo está inscrito para el siguiente, ese.
     * Solo del año pasado no se muestra: ya no es su grado.
     */
    private function gradoDe($alumnoId, DateTimeInterface $hoy)
    {
        $anio = (int) $hoy->format('Y');
        $siguiente = null;
        foreach ($this->notas->inscripciones($alumnoId, $hoy) as $inscripcion) {
            if ($inscripcion->ciclo === $anio) {
                return $inscripcion->grado;
            }
            if ($inscripcion->ciclo > $anio) {
                $siguiente = $inscripcion->grado;
            }
        }

        return $siguiente;
    }
}
