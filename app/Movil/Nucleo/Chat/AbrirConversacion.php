<?php

namespace App\Movil\Nucleo\Chat;

use App\Movil\Nucleo\Docencia\Docencia;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class AbrirConversacion
{
    private $puerta;
    private $docencia;
    private $contactos;
    private $conversaciones;

    public function __construct(
        PuertaDelChat $puerta, Docencia $docencia, Contactos $contactos, Conversaciones $conversaciones
    ) {
        $this->puerta = $puerta;
        $this->docencia = $docencia;
        $this->contactos = $contactos;
        $this->conversaciones = $conversaciones;
    }

    /**
     * @param array $pedido clase y, si es docente, alumno, como llegaron en el JSON
     * @return array ['id' => int, 'nueva' => bool]
     */
    public function ejecutar(Usuario $usuario, array $pedido, DateTimeInterface $ahora)
    {
        $this->puerta->revisar($usuario);
        $contacto = $usuario->rol() === 'alumno'
            ? $this->comoAlumno($usuario, $pedido, $ahora)
            : $this->comoDocente($usuario, $pedido, $ahora);

        return $this->conversaciones->abrir($contacto, $ahora);
    }

    /** El alumno sale de la sesión: si el pedido trae otro, no se mira. */
    private function comoAlumno(Usuario $usuario, array $pedido, DateTimeInterface $ahora)
    {
        $contacto = $this->contactos->buscar($this->id($pedido, 'clase'), $usuario->id, $this->ciclo($ahora));
        if (!$contacto) {
            throw new Rechazo(Rechazo::CLASE_NO_ENCONTRADA);
        }

        return $contacto;
    }

    private function comoDocente(Usuario $usuario, array $pedido, DateTimeInterface $ahora)
    {
        $claseId = $this->id($pedido, 'clase');
        $alumnoId = $this->id($pedido, 'alumno');
        if (!$this->docencia->clase($usuario->id, $this->ciclo($ahora), $claseId)) {
            throw new Rechazo(Rechazo::CLASE_NO_ENCONTRADA);
        }
        $contacto = $this->contactos->buscar($claseId, $alumnoId, $this->ciclo($ahora));
        if (!$contacto) {
            throw new Rechazo(Rechazo::ALUMNO_NO_ENCONTRADO);
        }

        return $contacto;
    }

    private function ciclo(DateTimeInterface $ahora)
    {
        return (int) $ahora->format('Y');
    }

    private function id(array $pedido, $campo)
    {
        $id = isset($pedido[$campo]) ? $pedido[$campo] : null;
        if (!is_int($id) || $id <= 0) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, $campo);
        }

        return $id;
    }
}
