<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Notas\CursoConNotas;
use App\Movil\Nucleo\Notas\VerMisNotas;
use App\Movil\Nucleo\Pagos\Cobro;
use App\Movil\Nucleo\Pagos\VerMiSolvencia;
use DateTimeImmutable;
use Illuminate\Http\Request;

/** Las pestañas Notas y Solvencia del Inicio del alumno (W-15). Van juntas porque las dos dependen del ciclo elegido. */
class NotasDelAlumnoEnLaWebController
{
    use PedidoDeLaWeb;

    public function ver(Request $request, VerMisNotas $verNotas, VerMiSolvencia $verSolvencia)
    {
        $hoy = new DateTimeImmutable();
        $usuario = $this->usuario($request);
        $notas = $verNotas->ejecutar($usuario, $request->query('ciclo'), $request->query('semestre'), $hoy);
        $inscripcion = $notas['inscripcion'];
        if (!$inscripcion) {
            return response()->json(['ciclos' => []]);
        }
        $solvencia = $verSolvencia->ejecutar($usuario, $inscripcion->ciclo, $hoy);

        return response()->json([
            'ciclos' => $this->ciclos($notas['inscripciones']),
            'ciclo_id' => $inscripcion->cicloId,
            'ciclo' => $inscripcion->ciclo,
            'grado' => $inscripcion->grado,
            'semestral' => $inscripcion->semestral,
            'semestre' => $notas['semestre'],
            'unidades' => $inscripcion->unidades,
            'bloqueadas' => $inscripcion->bloqueada,
            'cursos' => $this->cursos($notas['cursos'], $this->decimales()),
            'solvencia' => [
                'vencidos' => $this->cobros($solvencia->vencidos),
                'por_vencer' => $this->cobros($solvencia->porVencer),
                'pagados' => $this->cobros($solvencia->pagados),
            ],
        ]);
    }

    /** Uno por ciclo, aunque el alumno tenga dos inscripciones en el mismo. */
    private function ciclos(array $inscripciones)
    {
        $ciclos = [];
        foreach ($inscripciones as $inscripcion) {
            $ciclos[$inscripcion->cicloId] = ['id' => $inscripcion->cicloId, 'ciclo' => $inscripcion->ciclo];
        }

        return array_values($ciclos);
    }

    private function cursos(array $cursos, $decimales)
    {
        return array_map(function (CursoConNotas $curso) use ($decimales) {
            return [
                'nombre' => $curso->nombre,
                'notas' => $curso->notas,
                'promedio' => $curso->promedio($decimales),
                'con_nota' => $curso->unidadesConNota(),
            ];
        }, $cursos);
    }

    /** Sin montos: el alumno no los ve. */
    private function cobros(array $cobros)
    {
        return array_map(function (Cobro $cobro) {
            return [
                'nombre' => $cobro->nombre,
                'vence' => $cobro->vence ? (new DateTimeImmutable($cobro->vence))->format('d/m/Y') : null,
            ];
        }, $cobros);
    }

    /** El colegio decide si los promedios llevan decimales. */
    private function decimales()
    {
        $parametros = session('PARAMETROS');

        return isset($parametros['DECIMALES_REPORTE_NOTAS']) && $parametros['DECIMALES_REPORTE_NOTAS'] === 'TRUE' ? 2 : 0;
    }
}
