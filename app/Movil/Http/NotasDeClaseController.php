<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Docencia\AlumnoConNotas;
use App\Movil\Nucleo\Docencia\CargarNotasDeUnidad;
use App\Movil\Nucleo\Docencia\ClaseConNotas;
use App\Movil\Nucleo\Docencia\VerNotasDeClase;
use DateTimeImmutable;
use Illuminate\Http\Request;

/** Las notas de unidad de una clase del docente: verlas (B-24) y cargarlas (B-25). Las reglas están en el núcleo. */
class NotasDeClaseController
{
    use MuestraCursos;

    public function ver(Request $request, VerNotasDeClase $verNotas, $claseId)
    {
        $clase = $verNotas->ejecutar($this->usuario($request), $claseId, new DateTimeImmutable());

        return response()->json($this->clase($clase));
    }

    /** Responde la clase completa como quedó: la app no tiene que pedirla otra vez. */
    public function cargar(Request $request, CargarNotasDeUnidad $cargar, $claseId, $unidad)
    {
        // Solo el cuerpo JSON: así un número llega como número y no como texto
        $pedido = $request->isJson() ? $request->json()->all() : [];
        $clase = $cargar->ejecutar(
            $this->usuario($request),
            $claseId,
            $unidad,
            is_array($pedido) ? $pedido : [],
            new DateTimeImmutable()
        );

        return response()->json($this->clase($clase));
    }

    private function clase(ClaseConNotas $clase)
    {
        return [
            'clase' => $clase->id,
            'ciclo' => $clase->ciclo,
            'curso' => $clase->curso,
            'grado' => $clase->grado,
            'unidades' => $clase->unidades,
            'especial' => $clase->especial,
            'cerrada' => $clase->cerrada(),
            'alumnos' => array_map(function (AlumnoConNotas $de) use ($clase) {
                $alumno = $de->alumno;

                return [
                    'id' => $alumno->id, 'nombres' => $alumno->nombres, 'apellidos' => $alumno->apellidos,
                    'notas' => $de->notas->notas, 'promedio' => $clase->especial ? null : $de->notas->promedio(),
                    'cerrada' => $de->cerrada,
                ];
            }, $clase->alumnos),
        ];
    }
}
