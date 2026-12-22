<?php

use App\User;

/** Entrar en la web con un rol, sin pasar por la contraseña. Se usa junto con FamiliaDePrueba. */
trait UsuariosDePrueba
{
    private function usuario($rol)
    {
        return User::find($this->crearPersona('Persona', $rol));
    }

    private function comoRol($rol)
    {
        return $this->actingAs($this->usuario($rol));
    }
}
