<?php

namespace App\Movil\Nucleo\Claves;

use App\Movil\Nucleo\LimiteDeIntentos;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Cuentas;
use App\Movil\Nucleo\Sesiones\Token;
use DateTimeImmutable;

/** W-17, reglas 6 a 11. Pedir el enlace no cambia la contraseña: eso lo hace ElegirClave. */
class PedirEnlace
{
    const DURACION = '+1 hour';

    private $cuentas;
    private $enlaces;
    private $correo;
    private $limite;

    public function __construct(Cuentas $cuentas, EnlacesDeClave $enlaces, CorreoDeClave $correo, LimiteDeIntentos $limite)
    {
        $this->cuentas = $cuentas;
        $this->enlaces = $enlaces;
        $this->correo = $correo;
        $this->limite = $limite;
    }

    public function ejecutar($correo)
    {
        $cuenta = $this->cuentas->buscarPorCorreo($correo);
        if (!$cuenta || !$cuenta['usuario']->puedeUsarLaWeb()) {
            throw new Rechazo(Rechazo::SIN_CUENTA_EN_LA_WEB);
        }

        $usuario = $cuenta['usuario'];
        $espera = $this->limite->segundosDeEspera($usuario->id);
        if ($espera > 0) {
            throw new Rechazo(Rechazo::DEMASIADOS_ENLACES, $espera);
        }
        // Aquí no se cuentan fallos sino pedidos: también cuenta el que no pudo salir
        $this->limite->anotarFallo($usuario->id);

        // Primero el correo: si no sale, el enlace anterior sigue sirviendo
        $token = Token::nuevo();
        $this->correo->enviar($usuario, $token);
        $ahora = new DateTimeImmutable();
        $this->enlaces->guardar($usuario->id, Token::huella($token), $ahora, $ahora->modify(self::DURACION));
    }
}
