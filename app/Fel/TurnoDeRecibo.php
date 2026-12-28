<?php

namespace App\Fel;

/**
 * Deja que un solo pedido a la vez certifique o anule un recibo.
 * No bloquea la fila con lockForUpdate porque los cobros también bloquean los recibos: se frenarían mientras la SAT responde.
 */
class TurnoDeRecibo
{
    private $nombre;
    private $tomado = false;

    public function __construct($idRecibo)
    {
        $this->nombre = 'recibo-' . \DB::getDatabaseName() . '-' . (int) $idRecibo;
    }

    /** No espera: si otro pedido lo tiene, devuelve false. */
    public function tomar()
    {
        $this->tomado = \DB::selectOne('select get_lock(?, 0) as tomado', [$this->nombre])->tomado == 1;

        return $this->tomado;
    }

    /** Si el programa se cae antes de llegar aquí, MySQL lo suelta al cerrar la conexión. */
    public function soltar()
    {
        if ($this->tomado) {
            \DB::selectOne('select release_lock(?) as soltado', [$this->nombre]);
            $this->tomado = false;
        }
    }
}
