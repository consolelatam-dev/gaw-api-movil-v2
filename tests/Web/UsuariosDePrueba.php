<?php

use App\User;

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
