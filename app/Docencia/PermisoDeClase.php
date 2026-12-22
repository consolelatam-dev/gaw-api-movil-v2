<?php

namespace App\Docencia;

use App\DocenteCursos;
use App\Notas;
use App\User;

/**
 * De quién es una clase y quién toca sus notas en la web.
 * Una clase es una materia en una sección y un año: una fila de docente_cursos. Dar la misma materia en otra no alcanza.
 */
class PermisoDeClase
{
    /** Ver, cargar, finalizar y recuperar notas: administración en todas, el docente solo en las suyas. */
    public function entra(User $usuario, DocenteCursos $clase = null)
    {
        return $usuario->isAdmin() || ($usuario->isTeacher() && $clase && $clase->user_id == $usuario->id);
    }

    /** Ver los cursos perdidos de un alumno: el docente, solo si le da alguna clase. */
    public function veAlAlumno(User $usuario, $fichaId)
    {
        return $usuario->isAdmin() || ($usuario->isTeacher()
            && $this->notasDelDocente($usuario)->where('ficha_inscripcion_id', $fichaId)->exists());
    }

    /** Si todas las notas son de clases en las que entra. */
    public function recupera(User $usuario, array $notasIds)
    {
        return $usuario->isAdmin() || ($usuario->isTeacher()
            && $this->estanTodas($this->notasDelDocente($usuario), $notasIds));
    }

    /** Si todas las notas son de esa clase. Vale también para administración: evita guardar en una clase equivocada. */
    public function sonDeLaClase(DocenteCursos $clase, array $notasIds)
    {
        return $this->estanTodas(Notas::where('docente_curso_id', $clase->id), $notasIds);
    }

    private function notasDelDocente(User $usuario)
    {
        return Notas::whereHas('docentecurso', function ($clase) use ($usuario) {
            $clase->where('user_id', $usuario->id);
        });
    }

    private function estanTodas($notas, array $ids)
    {
        $ids = array_unique($ids);

        return $notas->whereIn('id', $ids)->count() === count($ids);
    }
}
