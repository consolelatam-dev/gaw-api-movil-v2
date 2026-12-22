<?php

namespace App\Traits;

use App\DocenteCursos;
use App\Docencia\PermisoDeClase;
use Auth;
use Hashids;
use Illuminate\Http\Exception\HttpResponseException;

/**
 * Corta el pedido de quien no tiene permiso sobre una clase o sus notas.
 * Se llama fuera del try de cada método: adentro, el catch convertiría el 403 en un 500.
 */
trait ExigePermisoDeClase
{
    /** @return DocenteCursos la clase pedida, si el usuario entra en ella */
    private function exigirClase($claseHash)
    {
        $clase = DocenteCursos::find($this->idDe($claseHash));
        if (!$this->permisoDeClase()->entra(Auth::user(), $clase)) {
            $this->rechazar(403, 'No tiene permiso para ver o cambiar las notas de esta clase.');
        }
        if (!$clase) {
            $this->rechazar(404, 'No existe la clase.');
        }

        return $clase;
    }

    private function exigirNotasDeLaClase(DocenteCursos $clase, $notasJson)
    {
        if (!$this->permisoDeClase()->sonDeLaClase($clase, $this->idsDeNotas($notasJson))) {
            $this->rechazar(403, 'Hay notas que no son de esta clase. No se guardó ninguna.');
        }
    }

    private function exigirRecuperarNotas($notasJson)
    {
        if (!$this->permisoDeClase()->recupera(Auth::user(), $this->idsDeNotas($notasJson))) {
            $this->rechazar(403, 'Hay notas que no son de sus clases. No se guardó ninguna.');
        }
    }

    private function exigirVerAlAlumno($fichaHash)
    {
        if (!$this->permisoDeClase()->veAlAlumno(Auth::user(), $this->idDe($fichaHash))) {
            $this->rechazar(403, 'No tiene permiso para ver los cursos de este alumno.');
        }
    }

    private function permisoDeClase()
    {
        return new PermisoDeClase;
    }

    /** Una nota sin id, o con uno inventado, queda como 0: no existe, así que se rechaza. */
    private function idsDeNotas($notasJson)
    {
        return array_map(function ($nota) {
            return $this->idDe(isset($nota['idnota']) ? $nota['idnota'] : '');
        }, array_values((array) json_decode($notasJson, true)));
    }

    /** La pantalla manda como número un hash hecho solo de cifras: jQuery lo convierte. Por eso se pasa a texto. */
    private function idDe($hash)
    {
        $id = is_scalar($hash) ? Hashids::decode((string) $hash) : [];

        return $id ? $id[0] : 0;
    }

    private function rechazar($estado, $mensaje)
    {
        throw new HttpResponseException(response()->json(['result' => false, 'message' => $mensaje, 'records' => []], $estado));
    }
}
