<?php

namespace App\Movil\Nucleo\Activacion;

use DateTimeInterface;

class Persona
{
    const SIN_CODIGO = 'sin_codigo';
    const CODIGO_VIGENTE = 'codigo_vigente';
    const CUENTA_ACTIVA = 'cuenta_activa';

    public $id;
    public $nombres;
    public $apellidos;
    public $detalle;
    public $nivel;
    public $venceEn;
    private $usadoEn;

    public function __construct(
        $id,
        $nombres,
        $apellidos,
        DateTimeInterface $venceEn = null,
        DateTimeInterface $usadoEn = null,
        $detalle = '',
        $nivel = null
    ) {
        $this->id = (int) $id;
        $this->nombres = trim($nombres);
        $this->apellidos = trim($apellidos);
        $this->venceEn = $venceEn;
        $this->usadoEn = $usadoEn;
        $this->detalle = $detalle;
        $this->nivel = $nivel;
    }

    public function estado(DateTimeInterface $ahora)
    {
        if ($this->usadoEn) {
            return self::CUENTA_ACTIVA;
        }

        return $this->venceEn && $this->venceEn > $ahora ? self::CODIGO_VIGENTE : self::SIN_CODIGO;
    }

    public function nombreCompleto()
    {
        return trim("$this->nombres $this->apellidos");
    }

    public function nombreDeLista()
    {
        return trim("$this->apellidos, $this->nombres", ', ');
    }
}
