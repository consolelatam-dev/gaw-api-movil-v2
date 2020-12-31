<?php

namespace App\Facades;

use App\Helpers\Routing\RouteGenerator;
use Illuminate\Support\Facades\Facade;

/**
 * Facade of Route Generator class
 */
class RouteGeneratorFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return RouteGenerator::class;
    }
}
