<?php

namespace App\Movil\Nucleo\Sesiones;

use App\Movil\Nucleo\Rechazo;
use DateTimeImmutable;

/** Quién pide sale siempre del token, nunca de lo que mande la app. */
class IdentificarUsuario
{
    private $sesiones;

    public function __construct(Sesiones $sesiones)
    {
        $this->sesiones = $sesiones;
    }

    /** @return array ['venceEn' => DateTimeImmutable, 'usuario' => Usuario] */
    public function ejecutar($token)
    {
        $ahora = new DateTimeImmutable();
        $huella = Token::huella((string) $token);
        $sesion = $this->sesiones->buscarVigente($huella, $ahora);

        if (!$sesion || !$sesion['usuario']->puedeUsarLaApp()) {
            throw new Rechazo(Rechazo::SESION_INVALIDA);
        }

        if (Vigencia::convieneExtender($sesion['venceEn'], $ahora)) {
            $sesion['venceEn'] = Vigencia::desde($ahora);
            $this->sesiones->extender($huella, $sesion['venceEn']);
        }

        return $sesion;
    }
}
