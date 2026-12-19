<?php

namespace App\Movil\Nucleo\Activacion;

/**
 * En la base se guarda solo la huella del código. Un código es corto: sin el secreto del servidor,
 * quien copie la base podría probarlos todos hasta dar con cada uno.
 */
class Huella
{
    private $secreto;

    public function __construct($secreto)
    {
        $this->secreto = $secreto;
    }

    public function de($codigo)
    {
        return hash_hmac('sha256', Codigo::normalizar($codigo), $this->secreto);
    }
}
