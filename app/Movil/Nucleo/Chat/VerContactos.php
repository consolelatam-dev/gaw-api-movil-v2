<?php

namespace App\Movil\Nucleo\Chat;

use App\Movil\Nucleo\Docencia\Docencia;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerContactos
{
    private $puerta;
    private $docencia;
    private $contactos;

    public function __construct(PuertaDelChat $puerta, Docencia $docencia, Contactos $contactos)
    {
        $this->puerta = $puerta;
        $this->docencia = $docencia;
        $this->contactos = $contactos;
    }

    /**
     * Solo las clases de este año, también en diciembre: quien ya se inscribió en el siguiente espera a enero.
     *
     * @param string|null $claseId la que pide el docente, como llegó. Al alumno no le hace falta
     * @return Contacto[]
     */
    public function ejecutar(Usuario $usuario, $claseId, DateTimeInterface $hoy)
    {
        $this->puerta->revisar($usuario);
        $ciclo = (int) $hoy->format('Y');
        if ($usuario->rol() === 'alumno') {
            return $this->contactos->delAlumno($usuario->id, $ciclo);
        }

        if (!is_string($claseId) || !ctype_digit($claseId)) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'clase');
        }
        if (!$this->docencia->clase($usuario->id, $ciclo, $claseId)) {
            throw new Rechazo(Rechazo::CLASE_NO_ENCONTRADA);
        }

        return $this->contactos->deClase($claseId, $ciclo);
    }
}
