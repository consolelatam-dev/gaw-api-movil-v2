<?php

namespace App\Movil\Nucleo\Alumnos;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Dice de qué alumnos puede ver datos una persona. Notas y pagos preguntan aquí antes de mostrar algo. */
class ConsultarAlumnos
{
    private $alumnos;

    public function __construct(Alumnos $alumnos)
    {
        $this->alumnos = $alumnos;
    }

    /** @return Alumno[] */
    public function ejecutar(Usuario $usuario, DateTimeInterface $hoy)
    {
        $desdeCiclo = self::desdeCiclo($hoy);

        switch ($usuario->rol()) {
            case 'encargado':
                return $this->alumnos->aCargoDe($usuario->id, $desdeCiclo);
            case 'alumno':
                return $this->alumnos->elMismo($usuario->id, $desdeCiclo);
            default:
                throw new Rechazo(Rechazo::SIN_PERMISO);
        }
    }

    /** El ciclo anterior también cuenta: en enero se siguen viendo las notas finales. */
    public static function desdeCiclo(DateTimeInterface $hoy)
    {
        return (int) $hoy->format('Y') - 1;
    }

    /** Si el alumno es de otra persona responde igual que si no existiera: así no se averigua quién estudia ahí. */
    public function comprobar(Usuario $usuario, $alumnoId, DateTimeInterface $hoy)
    {
        foreach ($this->ejecutar($usuario, $hoy) as $alumno) {
            if ($alumno->id === (int) $alumnoId) {
                return;
            }
        }

        throw new Rechazo(Rechazo::ALUMNO_NO_ENCONTRADO);
    }
}
