<?php

namespace App\Movil\Nucleo\Claves;

use App\Movil\Nucleo\Sesiones\Clave;
use App\Movil\Nucleo\Sesiones\Token;
use DateTimeImmutable;

/** W-17, reglas 11 a 14: la persona abre su enlace y elige la contraseña. */
class ElegirClave
{
    private $enlaces;

    public function __construct(EnlacesDeClave $enlaces)
    {
        $this->enlaces = $enlaces;
    }

    /** Solo mira: abrir la página no gasta el enlace. */
    public function sirve($token)
    {
        return $this->enlaces->sirve(Token::huella($token), new DateTimeImmutable());
    }

    public function ejecutar($token, $clave)
    {
        Clave::revisarNueva($clave);

        $this->enlaces->usar(Token::huella($token), password_hash($clave, PASSWORD_BCRYPT), new DateTimeImmutable());
    }
}
