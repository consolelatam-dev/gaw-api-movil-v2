<?php

namespace App\Movil\Nucleo\Notas;

use App\Movil\Nucleo\Alumnos\ConsultarAlumnos;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerNotas
{
    private $alumnos;
    private $notas;

    public function __construct(ConsultarAlumnos $alumnos, Notas $notas)
    {
        $this->alumnos = $alumnos;
        $this->notas = $notas;
    }

    /** @return array ['inscripcion' => Inscripcion, 'cursos' => CursoConNotas[]] */
    public function ejecutar(Usuario $usuario, $alumnoId, DateTimeInterface $hoy)
    {
        $this->alumnos->comprobar($usuario, $alumnoId, $hoy);
        $inscripcion = $this->elegir($this->notas->inscripciones($alumnoId, $hoy), (int) $hoy->format('Y'));

        return [
            'inscripcion' => $inscripcion,
            // Con un cobro vencido ni siquiera se consultan: lo que no sale del servidor no se puede leer
            'cursos' => $inscripcion->bloqueada ? [] : $this->notas->cursos($inscripcion),
        ];
    }

    /**
     * La más reciente que ya empezó y tiene alguna nota. Si ninguna tiene, la más reciente que ya empezó,
     * y si el alumno solo está inscrito para el año siguiente, esa.
     */
    private function elegir(array $inscripciones, $anio)
    {
        if (!$inscripciones) {
            throw new Rechazo(Rechazo::ALUMNO_NO_ENCONTRADO);
        }
        $empezadas = array_filter($inscripciones, function (Inscripcion $inscripcion) use ($anio) {
            return $inscripcion->ciclo <= $anio;
        });
        foreach ($empezadas as $inscripcion) {
            if ($inscripcion->tieneNotas) {
                return $inscripcion;
            }
        }

        return $empezadas ? reset($empezadas) : end($inscripciones);
    }
}
