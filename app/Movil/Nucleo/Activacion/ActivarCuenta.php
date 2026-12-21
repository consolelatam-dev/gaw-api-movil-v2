<?php

namespace App\Movil\Nucleo\Activacion;

use App\Movil\Nucleo\LimiteDeIntentos;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Clave;
use DateTimeImmutable;

/** Alumnos y encargados ponen su correo y su clave con el código que les dio el colegio. */
class ActivarCuenta
{
    const CORREO_MAXIMO = 100;

    private $codigos;
    private $huella;
    private $limite;

    public function __construct(Codigos $codigos, Huella $huella, LimiteDeIntentos $limite)
    {
        $this->codigos = $codigos;
        $this->huella = $huella;
        $this->limite = $limite;
    }

    /** @return string de quién es el código, como "Rosa L." */
    public function consultar($codigo, $conexion)
    {
        return $this->contandoFallos($conexion, function () use ($codigo) {
            $dueno = $this->codigos->buscarDueno($this->huella->de($codigo), new DateTimeImmutable());
            if (!$dueno) {
                throw new Rechazo(Rechazo::CODIGO_NO_SIRVE);
            }

            return $dueno->nombreCorto();
        });
    }

    public function activar($codigo, $correo, $clave, $conexion)
    {
        $this->revisar($correo, $clave);
        $this->contandoFallos($conexion, function () use ($codigo, $correo, $clave) {
            $huella = $this->huella->de($codigo);
            $this->codigos->activar($huella, $correo, password_hash($clave, PASSWORD_BCRYPT), new DateTimeImmutable());
        });
    }

    private function revisar($correo, $clave)
    {
        if (strlen($correo) > self::CORREO_MAXIMO || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new Rechazo(Rechazo::CORREO_INVALIDO);
        }
        if (mb_strlen($clave, 'UTF-8') < Clave::MINIMA) {
            throw new Rechazo(Rechazo::CLAVE_CORTA);
        }
    }

    /** Acertar no borra los fallos: si no, quien tenga un código propio podría probar otros sin límite. */
    private function contandoFallos($conexion, callable $accion)
    {
        $espera = $this->limite->segundosDeEspera($conexion);
        if ($espera > 0) {
            throw new Rechazo(Rechazo::DEMASIADOS_INTENTOS, $espera);
        }

        try {
            return $accion();
        } catch (Rechazo $rechazo) {
            if ($rechazo->motivo() === Rechazo::CODIGO_NO_SIRVE) {
                $this->limite->anotarFallo($conexion);
            }
            throw $rechazo;
        }
    }
}
