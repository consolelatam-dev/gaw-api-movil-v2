<?php

namespace App\Movil\Nucleo\Notas;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Las notas del alumno en la web (W-15). A diferencia de la app, puede elegir cualquiera de sus ciclos. */
class VerMisNotas
{
    private $notas;
    private $elegir;

    public function __construct(Notas $notas, ElegirInscripcion $elegir)
    {
        $this->notas = $notas;
        $this->elegir = $elegir;
    }

    /**
     * @param int|null $cicloId null para abrir en el que corresponde
     * @return array ['inscripciones' => Inscripcion[], 'inscripcion' => Inscripcion|null, 'semestre' => int, 'cursos' => CursoConNotas[]]
     */
    public function ejecutar(Usuario $usuario, $cicloId, $semestre, DateTimeInterface $hoy)
    {
        if ($usuario->rol() !== 'alumno') {
            throw new Rechazo(Rechazo::SIN_PERMISO);
        }
        $inscripciones = $this->notas->inscripciones($usuario->id, $hoy);
        $inscripcion = $cicloId === null ? $this->alAbrir($inscripciones, $hoy) : $this->delCiclo($inscripciones, $cicloId);
        $semestre = $inscripcion && $inscripcion->semestral && (int) $semestre === 2 ? 2 : 1;

        return [
            'inscripciones' => $inscripciones,
            'inscripcion' => $inscripcion,
            'semestre' => $semestre,
            // Con un cobro vencido ni siquiera se consultan: lo que no sale del servidor no se puede leer
            'cursos' => !$inscripcion || $inscripcion->bloqueada ? [] : $this->notas->cursos($inscripcion, $semestre),
        ];
    }

    /** Quien ya se graduó no tiene ninguna reciente: abre en la última. */
    private function alAbrir(array $inscripciones, DateTimeInterface $hoy)
    {
        return $this->elegir->ejecutar($inscripciones, $hoy) ?: (reset($inscripciones) ?: null);
    }

    /** Con dos inscripciones en el ciclo, la que tiene notas, igual que al abrir. Si ninguna tiene, la más nueva. */
    private function delCiclo(array $inscripciones, $cicloId)
    {
        $delCiclo = array_filter($inscripciones, function (Inscripcion $inscripcion) use ($cicloId) {
            return $inscripcion->cicloId === (int) $cicloId;
        });
        if (!$delCiclo) {
            throw new Rechazo(Rechazo::DATOS_INVALIDOS);
        }
        $conNotas = array_filter($delCiclo, function (Inscripcion $inscripcion) {
            return $inscripcion->tieneNotas;
        });

        return reset($conNotas) ?: reset($delCiclo);
    }
}
