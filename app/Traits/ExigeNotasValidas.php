<?php

namespace App\Traits;

use App\Docencia\NotaDeUnidad;
use App\Notas;

/** Rechaza todo el pedido si una nota no sirve, y dice de quién es. Se usa junto con ExigePermisoDeClase, que da idDe y rechazar. */
trait ExigeNotasValidas
{
    private function exigirNotasValidas($notasJson)
    {
        foreach ((array) json_decode($notasJson, true) as $value) {
            if (!array_key_exists('nota', $value) || !NotaDeUnidad::esValida($value['nota'])) {
                $estudiante = Notas::find($this->idDe($value['idnota']))->fichaestudiante->solo_estudiante->nombre_completo;
                $this->rechazar(422, "Revise la nota de $estudiante: tiene que ser un número entero de 0 a 100. No se guardó ninguna.");
            }
        }
    }
}
