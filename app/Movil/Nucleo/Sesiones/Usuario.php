<?php

namespace App\Movil\Nucleo\Sesiones;

/** Solo los datos que la app muestra. */
class Usuario
{
    const ROLES = [3 => 'docente', 5 => 'alumno', 6 => 'encargado'];

    public $id;
    public $nombres;
    public $apellidos;
    public $correo;
    private $numeroDeRol;

    public function __construct($id, $nombres, $apellidos, $correo, $numeroDeRol)
    {
        $this->id = (int) $id;
        $this->nombres = trim($nombres);
        $this->apellidos = trim($apellidos);
        $this->correo = $correo;
        $this->numeroDeRol = (int) $numeroDeRol;
    }

    public function puedeUsarLaApp()
    {
        return isset(self::ROLES[$this->numeroDeRol]);
    }

    public function rol()
    {
        return self::ROLES[$this->numeroDeRol];
    }
}
