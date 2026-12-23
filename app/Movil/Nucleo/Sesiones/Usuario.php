<?php

namespace App\Movil\Nucleo\Sesiones;

/** Solo los datos que la app muestra. */
class Usuario
{
    const ROLES = [3 => 'docente', 5 => 'alumno', 6 => 'encargado'];

    /** Administración, secretaría, docente, alumno y asistente. El encargado solo usa la app. */
    const ROLES_DE_LA_WEB = [1, 2, 3, 5, 7];

    /** Administración y secretaría. A los demás se lo corrige secretaría: su nombre sale en boletas y listas. */
    const ROLES_QUE_CAMBIAN_SU_NOMBRE = [1, 2];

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

    public function puedeUsarLaWeb()
    {
        return in_array($this->numeroDeRol, self::ROLES_DE_LA_WEB, true);
    }

    public function cambiaSuNombre()
    {
        return in_array($this->numeroDeRol, self::ROLES_QUE_CAMBIAN_SU_NOMBRE, true);
    }

    public function activaConCodigo()
    {
        return $this->puedeUsarLaApp() && $this->rol() !== 'docente';
    }

    /** "Rosa L.": alcanza para reconocerse, sin mostrar el nombre completo a quien encuentre el código. */
    public function nombreCorto()
    {
        $nombre = explode(' ', $this->nombres)[0];
        $inicial = mb_substr($this->apellidos, 0, 1, 'UTF-8');

        return trim($inicial === '' ? $nombre : "$nombre $inicial.");
    }

    public function rol()
    {
        return self::ROLES[$this->numeroDeRol];
    }
}
