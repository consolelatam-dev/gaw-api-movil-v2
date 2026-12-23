<?php

namespace App\Movil\Nucleo\Sesiones;

use App\Movil\Nucleo\LimiteDeIntentos;
use App\Movil\Nucleo\Rechazo;
use DateTimeImmutable;

class IniciarSesion
{
    /** Clave cifrada que no es de nadie: ver comprobarClave. */
    const CLAVE_DE_NADIE = '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';

    private $cuentas;
    private $sesiones;
    private $limite;

    public function __construct(Cuentas $cuentas, Sesiones $sesiones, LimiteDeIntentos $limite)
    {
        $this->cuentas = $cuentas;
        $this->sesiones = $sesiones;
        $this->limite = $limite;
    }

    /** @return array ['token' => string, 'venceEn' => DateTimeImmutable, 'usuario' => Usuario] */
    public function ejecutar($correo, $clave)
    {
        $cuenta = $this->cuentas->buscarPorCorreo($correo);
        // Los fallos son de la cuenta, no de cómo se escribió el correo: MySQL la encuentra también con tildes de más
        $quien = $cuenta ? $cuenta['usuario']->correo : $correo;
        $espera = $this->limite->segundosDeEspera($quien);
        if ($espera > 0) {
            throw new Rechazo(Rechazo::DEMASIADOS_INTENTOS, $espera);
        }

        $usuario = $this->comprobarClave($cuenta, $quien, $clave);
        if (!$usuario->puedeUsarLaApp()) {
            throw new Rechazo(Rechazo::ROL_SIN_ACCESO);
        }

        return $this->abrir($usuario);
    }

    /**
     * Compara la clave aunque el correo no exista: si no, la respuesta llegaría más rápido
     * y el tiempo revelaría quién tiene cuenta.
     *
     * @param array|null $cuenta
     */
    private function comprobarClave($cuenta, $quien, $clave)
    {
        $cifrada = $cuenta && $cuenta['claveCifrada'] ? $cuenta['claveCifrada'] : self::CLAVE_DE_NADIE;
        $coincide = password_verify($clave, $cifrada);

        if (!$coincide || $cifrada === self::CLAVE_DE_NADIE) {
            $this->limite->anotarFallo($quien);
            throw new Rechazo(Rechazo::CREDENCIALES_INCORRECTAS);
        }

        $this->limite->olvidar($quien);

        return $cuenta['usuario'];
    }

    private function abrir(Usuario $usuario)
    {
        $ahora = new DateTimeImmutable();
        $token = Token::nuevo();
        $venceEn = Vigencia::desde($ahora);
        $this->sesiones->abrir($usuario->id, Token::huella($token), $ahora, $venceEn);

        return ['token' => $token, 'venceEn' => $venceEn, 'usuario' => $usuario];
    }
}
