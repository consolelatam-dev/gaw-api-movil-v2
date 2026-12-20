<?php

namespace App\Movil\Nucleo\Pagos;

use DateTimeInterface;

class Cobro
{
    const MESES = 'enero|febrero|marzo|abril|mayo|junio|julio|agosto|septiembre|octubre|noviembre|diciembre';

    public $nombre;
    /** Lo que falta pagar. En centavos, que son enteros: sumar decimales puede dar un centavo de más o de menos. */
    public $centavos;
    /** @var string|null fecha límite, como 2026-09-05 */
    public $vence;
    public $pagado;
    public $conAbono;
    public $puedeTenerRecargo;
    /** Año del ciclo al que pertenece, aunque venza en otro. */
    public $ciclo;

    public function __construct($nombre, $centavos, $vence, $pagado, $conAbono, $puedeTenerRecargo, $ciclo)
    {
        $this->nombre = $this->legible($nombre);
        $this->centavos = (int) $centavos;
        $this->vence = $vence;
        $this->pagado = (bool) $pagado;
        $this->conAbono = (bool) $conAbono;
        $this->puedeTenerRecargo = (bool) $puedeTenerRecargo;
        $this->ciclo = (int) $ciclo;
    }

    /** El día del vencimiento todavía se puede pagar a tiempo. */
    public function vencido(DateTimeInterface $hoy)
    {
        return !$this->pagado && $this->vence !== null && $this->vence < $hoy->format('Y-m-d');
    }

    /** gaw llama "Septiembre" a la colegiatura de septiembre. Los demás nombres quedan como los puso el colegio. */
    private function legible($nombre)
    {
        $nombre = trim(preg_replace('/\s+/u', ' ', $nombre));
        if (preg_match('/^(' . self::MESES . ')\b/iu', $nombre)) {
            return 'Colegiatura de ' . mb_strtolower(mb_substr($nombre, 0, 1, 'UTF-8'), 'UTF-8')
                . mb_substr($nombre, 1, null, 'UTF-8');
        }

        return $nombre === '' ? 'Cobro del colegio' : $nombre;
    }
}
