<?php
 
namespace App\Helpers;

use App\Estrategias\Printable\ReceiptEstrategia;
use App\Estrategias\Printable\MiscellaneousEstrategia;
use App\Estrategias\Printable\SolvenciesEstrategia;
use App\PrintTransacciones;
use App\Context\TransactionPrintContext;

class TypesDocumentsPrinting
 {
    protected $documentsPrintable = [
        '1' => ReceiptEstrategia::class,
        '2' => MiscellaneousEstrategia::class,
        '3' => SolvenciesEstrategia::class
    ];

    public function toPrint($typeDocument, PrintTransacciones $transaction)
    {
        $strategy = new $this->documentsPrintable[$typeDocument];
        $context = new TransactionPrintContext($strategy);

        return $context->runStrategy($transaction);
    }
 }
 