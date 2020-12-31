<?php

namespace App\Helpers\Routing;

/**
 * Defines the route context
 */
class RouterContext
{
    /** @var \App\Helpers\Routing\RouterController $controller The base controller */
    public $controller;

    /** @var \App\Helpers\Routing\RouterModel $model The base model */
    public $model;

    public function __construct($controller)
    {
        $this->controller = new RouterController($controller);
        $this->model = $this->controller->extractModel();
    }
}