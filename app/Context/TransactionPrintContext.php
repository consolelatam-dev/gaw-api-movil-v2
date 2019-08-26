<?php

namespace App\Context;

use App\Estrategias\Printable\Estrategia;

class TransactionPrintContext
{
    private $strategy;

    public function __construct(Estrategia $strategy)
    {
        $this->strategy = $strategy;
    }

    public function runStrategy($transaction)
    {
        return $this->strategy->run($transaction);
    }
}
