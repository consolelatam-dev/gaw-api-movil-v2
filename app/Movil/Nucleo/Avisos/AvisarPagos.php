<?php

namespace App\Movil\Nucleo\Avisos;

use App\Movil\Nucleo\Rechazo;
use DateTimeInterface;

/** Deja en espera un aviso de pago para cada encargado elegido. No envía nada. */
class AvisarPagos
{
    private $verQuienDebe;
    private $avisos;

    public function __construct(VerQuienDebe $verQuienDebe, Avisos $avisos)
    {
        $this->verQuienDebe = $verQuienDebe;
        $this->avisos = $avisos;
    }

    /**
     * La pantalla pudo quedar abierta un rato: se vuelve a revisar a quién se le puede avisar.
     *
     * @return array ['avisados' => int, 'omitidos' => int]
     */
    public function ejecutar($encargadosIds, $autorId, DateTimeInterface $ahora)
    {
        $elegidos = $this->validar($encargadosIds);

        return $this->avisos->apartando($elegidos, function () use ($elegidos, $autorId, $ahora) {
            $avisables = array_values(array_intersect($elegidos, $this->avisables($ahora)));
            if ($avisables) {
                $this->avisos->dejarEnEspera($avisables, Aviso::PAGO_PENDIENTE, $autorId, $ahora);
            }

            return ['avisados' => count($avisables), 'omitidos' => count($elegidos) - count($avisables)];
        });
    }

    /** @return int[] sin repetidos */
    private function validar($ids)
    {
        if (!is_array($ids) || !$ids) {
            throw new Rechazo(Rechazo::DATOS_INVALIDOS);
        }
        foreach ($ids as $id) {
            if (!is_int($id) || $id < 1) {
                throw new Rechazo(Rechazo::DATOS_INVALIDOS);
            }
        }

        return array_values(array_unique($ids));
    }

    /** @return int[] */
    private function avisables(DateTimeInterface $ahora)
    {
        $ids = [];
        foreach ($this->verQuienDebe->ejecutar($ahora) as $familia) {
            if ($familia->sePuedeAvisar($ahora)) {
                $ids[] = $familia->encargado->id;
            }
        }

        return $ids;
    }
}
