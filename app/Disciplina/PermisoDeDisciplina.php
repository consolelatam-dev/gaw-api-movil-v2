<?php

namespace App\Disciplina;

use App\Faltas;
use App\User;

/** Quién entra a Disciplina, qué faltas ve y quién las resuelve. */
class PermisoDeDisciplina
{
    /** Ver la pantalla y crear faltas. */
    public function entra(User $usuario)
    {
        return $usuario->isTeacher() || $this->resuelve($usuario);
    }

    /** Ver todas las faltas y resolverlas: administración, secretaría y los docentes de la comisión de disciplina. */
    public function resuelve(User $usuario)
    {
        return $usuario->isAdmin() || $usuario->isSecretary()
            || ($usuario->isTeacher() && $usuario->disciplina_tempt == 1);
    }

    public function ve(User $usuario, Faltas $falta)
    {
        return $this->resuelve($usuario) || ($usuario->isTeacher() && $falta->user_id == $usuario->id);
    }

    /** Lo mismo que ve(), para una consulta. SoloDisciplina ya dejó afuera a quien no es docente. */
    public function soloLasQueVe(User $usuario, $consulta)
    {
        return $this->resuelve($usuario) ? $consulta : $consulta->where('faltas.user_id', $usuario->id);
    }
}
