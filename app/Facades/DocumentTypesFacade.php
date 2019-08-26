<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class DocumentTypesFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'document';
    }
}