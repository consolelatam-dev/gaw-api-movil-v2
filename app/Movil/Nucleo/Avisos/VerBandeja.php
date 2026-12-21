<?php

namespace App\Movil\Nucleo\Avisos;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Reglas 1 a 9 de la etapa 5: la bandeja del encargado. */
class VerBandeja
{
    /** Un aviso no se repite antes de 7 días: 50 son casi un año */
    const CUANTOS = 50;

    private $bandeja;

    public function __construct(Bandeja $bandeja)
    {
        $this->bandeja = $bandeja;
    }

    /** @return array ['avisos' => AvisoRecibido[], 'sinLeer' => int] */
    public function ejecutar(Usuario $usuario)
    {
        $this->soloEncargado($usuario);

        return [
            'avisos' => $this->bandeja->recibidos($usuario->id, self::CUANTOS),
            'sinLeer' => $this->bandeja->sinLeer($usuario->id),
        ];
    }

    /** Para el número de la campana, que viaja con Inicio. */
    public function sinLeer(Usuario $usuario)
    {
        $this->soloEncargado($usuario);

        return $this->bandeja->sinLeer($usuario->id);
    }

    /**
     * Hasta el id más alto que la app mostró: si llegó otro mientras la bandeja estaba abierta, sigue sin leer.
     *
     * @param mixed $hastaId lo que mandó el teléfono, sin revisar
     */
    public function marcarLeidos(Usuario $usuario, $hastaId, DateTimeInterface $ahora)
    {
        $this->soloEncargado($usuario);
        if (!is_int($hastaId) || $hastaId < 1) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'hasta');
        }

        $this->bandeja->marcarLeidos($usuario->id, $hastaId, $ahora);
    }

    /** Solo al encargado le llegan avisos: a los demás, una bandeja vacía les prometería algo que no existe. */
    private function soloEncargado(Usuario $usuario)
    {
        if ($usuario->rol() !== 'encargado') {
            throw new Rechazo(Rechazo::SIN_PERMISO);
        }
    }
}
