<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Docencia\AbrirEntregaDeAlumno;
use App\Movil\Nucleo\Entregas\AbrirEntregaEnLaWeb;
use App\Movil\Nucleo\Entregas\AbrirMiEntrega;
use App\Movil\Nucleo\Entregas\EnlaceDeArchivo;
use DateTimeImmutable;
use Illuminate\Http\Request;

class ArchivosController
{
    use MuestraCursos;

    public function delAlumno(Request $request, AbrirMiEntrega $abrir, $tareaId)
    {
        return $this->enlace($abrir->ejecutar($this->usuario($request), $tareaId, new DateTimeImmutable()));
    }

    public function delDocente(Request $request, AbrirEntregaDeAlumno $abrir, $tareaId, $alumnoId)
    {
        return $this->enlace($abrir->ejecutar($this->usuario($request), $tareaId, $alumnoId, new DateTimeImmutable()));
    }

    public function enLaWeb(Request $request, AbrirEntregaEnLaWeb $abrir, $asignacionId)
    {
        $enlace = $abrir->ejecutar($request->user()->id, $asignacionId, new DateTimeImmutable());
        if ($enlace === null) {
            abort(404);
        }

        return redirect()->away($enlace->direccion);
    }

    private function enlace(EnlaceDeArchivo $enlace)
    {
        return response()->json(['direccion' => $enlace->direccion, 'vence_en' => $this->fecha($enlace->venceEn)]);
    }
}
