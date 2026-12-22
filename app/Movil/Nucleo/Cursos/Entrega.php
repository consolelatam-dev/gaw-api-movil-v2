<?php

namespace App\Movil\Nucleo\Cursos;

use DateTimeInterface;

/** En qué va la tarea de un alumno. */
class Entrega
{
    const SIN_ENTREGAR = 'sin_entregar';
    /** Los números con los que gaw lo guarda. Cualquier otro es sin entregar. */
    const ESTADOS = [2 => 'entregada', 3 => 'calificada'];

    public $estado;
    public $nota;
    /** @var DateTimeInterface|null */
    public $entregadaEl;
    /** El nombre que tenía el archivo en el teléfono. */
    public $archivo;
    /** Dónde está guardado. No se manda al teléfono: para abrirlo se pide un enlace (regla 111). */
    public $direccion;

    public function __construct($numeroDeEstado, $nota, DateTimeInterface $entregadaEl = null, $direccion = null)
    {
        $numero = (int) $numeroDeEstado;
        $this->estado = isset(self::ESTADOS[$numero]) ? self::ESTADOS[$numero] : self::SIN_ENTREGAR;
        $this->nota = $nota === null ? null : (float) $nota;
        $this->entregadaEl = $entregadaEl;
        $this->archivo = $this->nombreDeArchivo((string) $direccion);
        $this->direccion = (string) $direccion === '' ? null : $direccion;
    }

    /** gaw guarda "cuaderno.pdf" como ".../cuaderno__1797189815.pdf" para que no se repita. */
    private function nombreDeArchivo($direccion)
    {
        $partes = explode('/', $direccion);
        $nombre = preg_replace('/__\d+(?=\.[^.]*$)/', '', end($partes));

        return $nombre === '' ? null : $nombre;
    }
}
