<?php

namespace App\Estrategias\Printable;

use App\PrintTransacciones;

interface Estrategia
{
    public function run(PrintTransacciones $transaction);
}
