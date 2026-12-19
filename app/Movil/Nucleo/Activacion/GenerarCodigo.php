<?php

namespace App\Movil\Nucleo\Activacion;

use App\Movil\Nucleo\Rechazo;
use DateTimeImmutable;

class GenerarCodigo
{
    const DIAS = 30;

    private $codigos;
    private $huella;

    public function __construct(Codigos $codigos, Huella $huella)
    {
        $this->codigos = $codigos;
        $this->huella = $huella;
    }

    /**
     * El código solo se conoce aquí: después no se puede volver a ver.
     *
     * @param int|null $autorId quién lo genera; null desde la consola
     * @return array ['codigo' => string, 'venceEn' => DateTimeImmutable, 'usuario' => Usuario]
     */
    public function ejecutar($usuarioId, $autorId = null)
    {
        $usuario = $this->codigos->buscarPersona($usuarioId);
        if (!$usuario || !$usuario->activaConCodigo()) {
            throw new Rechazo(Rechazo::SIN_DERECHO_A_CODIGO);
        }

        $ahora = new DateTimeImmutable();
        $venceEn = $ahora->modify('+' . self::DIAS . ' days');
        $codigo = Codigo::nuevo();
        $this->codigos->guardar([$usuario->id => $this->huella->de($codigo)], $autorId, $ahora, $venceEn);

        return ['codigo' => $codigo, 'venceEn' => $venceEn, 'usuario' => $usuario];
    }
}
