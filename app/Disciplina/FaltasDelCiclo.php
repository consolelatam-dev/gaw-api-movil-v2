<?php

namespace App\Disciplina;

use App\Ciclos;
use App\Faltas;
use App\FichaInscripciones;
use App\User;

/** Las faltas y los alumnos del ciclo elegido en Disciplina (W-19). */
class FaltasDelCiclo
{
    private $permiso;

    public function __construct(PermisoDeDisciplina $permiso)
    {
        $this->permiso = $permiso;
    }

    /** El que se eligió en la pantalla. Si todavía no se abrió, el de este año. */
    public function cicloElegido()
    {
        $ciclo = session()->get('ciclosesiondisciplina') ?: Ciclos::currentCycle();

        return $ciclo ? $ciclo->id : null;
    }

    /** De la más nueva a la más vieja, solo las que el usuario puede ver. Las de un alumno retirado también salen. */
    public function lista(User $usuario, $estado)
    {
        $faltas = $this->permiso->soloLasQueVe($usuario, Faltas::with('registro', 'resolvio'))
            ->join('ficha_inscripciones as f', 'f.id', '=', 'faltas.ficha_inscripcion_id')
            ->join('ciclo_grados as cg', 'cg.id', '=', 'f.ciclo_grado_id')
            ->leftJoin('users as alumno', function ($union) {
                $union->on('alumno.id', '=', 'f.estudiante_id')->whereNull('alumno.deleted_at');
            })
            ->whereNull('f.deleted_at')->whereNull('cg.deleted_at')
            ->where('cg.ciclo_id', $this->cicloElegido())
            ->where('faltas.estado', (int) $estado)
            ->orderByRaw('COALESCE(faltas.fechahora, faltas.created_at) DESC, faltas.id DESC')
            ->get(['faltas.*', 'alumno.last_name as alumno_apellidos', 'alumno.first_name as alumno_nombres']);

        return $faltas->values()->map(function (Faltas $falta, $posicion) {
            return [
                'id' => $falta->id,
                'rownum' => $posicion + 1,
                'estudiante' => trim($falta->alumno_apellidos . ' ' . $falta->alumno_nombres),
                'registro' => $this->nombre($falta->registro),
                'descripcion' => $falta->descripcion,
                'resolucion' => $falta->resolucion,
                'resolvio' => $this->nombre($falta->resolvio),
                'fechahora' => $falta->fechahora ?: (string) $falta->created_at,
                'estado' => $falta->estado,
            ];
        });
    }

    /** A quién se le puede crear una falta. Solo lo que la pantalla muestra: el docente no recibe datos del encargado. */
    public function alumnos()
    {
        return $this->activas()->with('estudiante')->get()->filter(function ($ficha) {
            return $ficha->estudiante !== null;
        })->map(function ($ficha) {
            return [
                'ficha_id' => $ficha->id_hash,
                'carnet' => $ficha->estudiante->carnet,
                'estudiante' => $ficha->estudiante->nombre_completo,
            ];
        })->sortBy('estudiante')->values();
    }

    public function admite($fichaId)
    {
        return $this->activas()->where('ficha_inscripciones.id', $fichaId)->exists();
    }

    private function activas()
    {
        return FichaInscripciones::where('ficha_inscripciones.estado', 1)
            ->join('ciclo_grados as cg', 'cg.id', '=', 'ficha_inscripciones.ciclo_grado_id')
            ->whereNull('cg.deleted_at')
            ->where('cg.ciclo_id', $this->cicloElegido())
            ->select('ficha_inscripciones.*');
    }

    private function nombre($persona)
    {
        return $persona ? trim($persona->last_name . ' ' . $persona->first_name) : '';
    }
}
