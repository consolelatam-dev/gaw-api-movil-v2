<?php

namespace App\Movil\Nucleo\Avisos;

use DateTimeInterface;

class Encargado
{
    public $id;
    public $nombres;
    public $apellidos;
    /** Como los escribió el colegio: pueden ser varios, separados por comas. */
    public $telefonos;
    public $leLlega;
    /** @var Aviso|null */
    public $ultimoAviso;

    public function __construct($id, $nombres, $apellidos, $telefonos, $leLlega, Aviso $ultimoAviso = null)
    {
        $this->id = (int) $id;
        $this->nombres = trim($nombres);
        $this->apellidos = trim($apellidos);
        $this->telefonos = trim((string) $telefonos);
        $this->leLlega = (bool) $leLlega;
        $this->ultimoAviso = $ultimoAviso;
    }

    /** Basta con mirar el último aviso: para que haya otro después, el anterior ya no impedía repetir. */
    public function sePuedeAvisar(DateTimeInterface $ahora)
    {
        $desde = $this->ultimoAviso ? $this->ultimoAviso->seRepiteDesde() : null;

        return $this->leLlega && ($desde === null || $ahora >= $desde);
    }
}
