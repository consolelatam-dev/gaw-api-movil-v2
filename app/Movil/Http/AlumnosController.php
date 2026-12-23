<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Alumnos\ConsultarAlumnos;
use App\Movil\Nucleo\Notas\CursoConNotas;
use App\Movil\Nucleo\Notas\VerNotas;
use App\Movil\Nucleo\Pagos\Cobro;
use App\Movil\Nucleo\Pagos\VerPagos;
use DateTimeImmutable;
use Illuminate\Http\Request;

class AlumnosController
{
    public function listar(Request $request, ConsultarAlumnos $consultarAlumnos)
    {
        $alumnos = $consultarAlumnos->ejecutar($this->usuario($request), new DateTimeImmutable());

        return response()->json(['alumnos' => array_map(function (Alumno $alumno) {
            return ['id' => $alumno->id, 'nombres' => $alumno->nombres, 'apellidos' => $alumno->apellidos];
        }, $alumnos)]);
    }

    public function notas(Request $request, VerNotas $verNotas, $alumnoId)
    {
        $resultado = $verNotas->ejecutar($this->usuario($request), $alumnoId, new DateTimeImmutable());
        $inscripcion = $resultado['inscripcion'];

        return response()->json([
            'ciclo' => $inscripcion->ciclo,
            'grado' => $inscripcion->grado,
            'unidades' => $inscripcion->unidades,
            'bloqueadas' => $inscripcion->bloqueada,
            'cursos' => array_map(function (CursoConNotas $curso) {
                return [
                    'nombre' => $curso->nombre, 'notas' => $curso->notas, 'promedio' => $curso->promedio(),
                    'especial' => $curso->especial,
                ];
            }, $resultado['cursos']),
        ]);
    }

    public function pagos(Request $request, VerPagos $verPagos, $alumnoId)
    {
        $pagos = $verPagos->ejecutar($this->usuario($request), $alumnoId, new DateTimeImmutable());

        return response()->json([
            'centavos_vencidos' => $pagos->centavosVencidos(),
            'vencidos' => $this->cobros($pagos->vencidos),
            'proximos' => $this->cobros($pagos->proximos),
            'sin_fecha' => $this->cobros($pagos->sinFecha),
            'pagados' => $this->cobros($pagos->pagados),
        ]);
    }

    private function cobros(array $cobros)
    {
        return array_map(function (Cobro $cobro) {
            return [
                'nombre' => $cobro->nombre,
                'centavos' => $cobro->centavos,
                'vence' => $cobro->vence,
                'con_abono' => $cobro->conAbono,
                'puede_tener_recargo' => $cobro->puedeTenerRecargo,
            ];
        }, $cobros);
    }

    private function usuario(Request $request)
    {
        return $request->attributes->get(ExigirSesion::SESION)['usuario'];
    }
}
