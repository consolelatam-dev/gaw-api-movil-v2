<?php

namespace App\Movil\Datos;

trait ArmaNombre
{
    private function nombre($nombres, $apellidos)
    {
        return trim(trim($nombres) . ' ' . trim($apellidos));
    }
}
