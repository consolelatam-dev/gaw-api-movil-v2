<?php

namespace App\Movil\Nucleo\Inicio;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeImmutable;

/** No depende del ciclo elegido: en enero el Inicio abre en el año anterior, y el alumno igual tiene que ver que entró hoy. */
class VerMiAsistencia
{
    const FORMATO = 'd-m-Y';

    private $datos;

    public function __construct(DatosDeInicio $datos)
    {
        $this->datos = $datos;
    }

    /**
     * @param string|null $fecha como 15-01-2027; sin fecha, la de hoy
     * @return AsistenciaDelDia
     */
    public function ejecutar(Usuario $usuario, $fecha, DateTimeImmutable $hoy)
    {
        if ($usuario->rol() !== 'alumno') {
            throw new Rechazo(Rechazo::SIN_PERMISO);
        }

        return $this->datos->asistencia($usuario->id, $fecha ? $this->dia($fecha) : $hoy);
    }

    private function dia($fecha)
    {
        $dia = is_string($fecha) ? DateTimeImmutable::createFromFormat('!' . self::FORMATO, $fecha) : false;
        // Sin comparar, PHP convierte un 31 de febrero en 3 de marzo
        if (!$dia || $dia->format(self::FORMATO) !== $fecha) {
            throw new Rechazo(Rechazo::DATOS_INVALIDOS);
        }

        return $dia;
    }
}
