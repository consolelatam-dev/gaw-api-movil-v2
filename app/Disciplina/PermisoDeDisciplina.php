<?php

namespace App\Disciplina;

use App\Faltas;
use App\User;

class PermisoDeDisciplina
{
    public function entra(User $usuario)
    {
        return $usuario->isTeacher() || $this->resuelve($usuario);
    }

    public function resuelve(User $usuario)
    {
        return $usuario->isAdmin() || $usuario->isSecretary()
            || ($usuario->isTeacher() && $usuario->disciplina_tempt == 1);
    }

    public function ve(User $usuario, Faltas $falta)
    {
        return $this->resuelve($usuario) || ($usuario->isTeacher() && $falta->user_id == $usuario->id);
    }

    public function soloLasQueVe(User $usuario, $consulta)
    {
        return $this->resuelve($usuario) ? $consulta : $consulta->where('faltas.user_id', $usuario->id);
    }
}
