<?php

namespace App\Movil\Nucleo\Perfil;

use App\Movil\Nucleo\Planificacion\Textos;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\ComprobarClave;
use App\Movil\Nucleo\Sesiones\Correo;
use App\Movil\Nucleo\Sesiones\Cuentas;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeImmutable;

/** W-18, reglas 4 a 8: la persona cambia sus propios datos en la web. */
class EditarDatos
{
    const LARGO_DE_TELEFONOS = 100;
    const LARGO_DE_DIRECCION = 255;
    /** La columna no tiene tope propio. Es holgado: el más largo de la demo tiene 21. */
    const LARGO_DE_NOMBRE = 100;

    private $cuentas;
    private $comprobarClave;

    public function __construct(Cuentas $cuentas, ComprobarClave $comprobarClave)
    {
        $this->cuentas = $cuentas;
        $this->comprobarClave = $comprobarClave;
    }

    /**
     * Lo que no viene en el pedido queda como estaba.
     *
     * @param array $pedido nombres, apellidos, correo, telefonos y direccion, como los escribió la persona
     * @param string|null $foto el nombre de la foto nueva, ya guardada
     */
    public function ejecutar(Usuario $usuario, array $pedido, $claveActual, $foto = null)
    {
        $datos = $this->nombre($usuario, $pedido) + $this->contacto($pedido);
        if (isset($pedido['correo']) && $pedido['correo'] !== $usuario->correo) {
            $this->permitirCambioDeCorreo($usuario, $pedido['correo'], $claveActual);
            $datos['correo'] = $pedido['correo'];
        }
        if ($foto !== null) {
            $datos['foto'] = $foto;
        }

        if ($datos) {
            $this->cuentas->guardarDatos($usuario->id, $datos, new DateTimeImmutable());
        }
    }

    /** Regla 5: a quien no puede cambiarlo se le ignora. Su pantalla tampoco lo manda. */
    private function nombre(Usuario $usuario, array $pedido)
    {
        $datos = [];
        foreach ($usuario->cambiaSuNombre() ? ['nombres', 'apellidos'] : [] as $campo) {
            if (!isset($pedido[$campo])) {
                continue;
            }
            $datos[$campo] = Textos::revisado($pedido[$campo], $campo, self::LARGO_DE_NOMBRE);
            if ($datos[$campo] === '') {
                throw Rechazo::enCampo(Rechazo::NOMBRE_VACIO, $campo);
            }
        }

        return $datos;
    }

    private function contacto(array $pedido)
    {
        $datos = [];
        foreach (['telefonos' => self::LARGO_DE_TELEFONOS, 'direccion' => self::LARGO_DE_DIRECCION] as $campo => $maximo) {
            if (isset($pedido[$campo])) {
                $datos[$campo] = Textos::revisado($pedido[$campo], $campo, $maximo);
            }
        }

        return $datos;
    }

    /** Regla 7: con el correo se recupera la contraseña. Quien lo cambia se queda con la cuenta. */
    private function permitirCambioDeCorreo(Usuario $usuario, $correo, $claveActual)
    {
        Correo::revisar($correo, 'correo');
        if (!is_string($claveActual) || $claveActual === '') {
            throw Rechazo::enCampo(Rechazo::FALTA_LA_CLAVE, 'clave_actual');
        }
        $this->comprobarClave->ejecutar($usuario, $claveActual);
    }
}
