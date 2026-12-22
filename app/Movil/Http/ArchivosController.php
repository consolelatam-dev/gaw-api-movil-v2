<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Docencia\AbrirEntregaDeAlumno;
use App\Movil\Nucleo\Entregas\AbrirEntregaEnLaWeb;
use App\Movil\Nucleo\Entregas\AbrirMiEntrega;
use App\Movil\Nucleo\Entregas\EnlaceDeArchivo;
use DateTimeImmutable;
use Illuminate\Http\Request;

/** Da el enlace para abrir una entrega. Se pide uno nuevo cada vez, porque vence (reglas 108 a 113). */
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

    /** En la web el navegador va directo al archivo. */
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
