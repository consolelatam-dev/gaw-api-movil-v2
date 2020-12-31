<?php

namespace App\Helpers\Routing;

/**
 * Generate the parameters from the an route generation options class
 */
class RouteParameter
{
    /** @var string $function The controller function name */
    public $function;

    /** @var \App\Helpers\Routing\RouterContext $context The context inherited from the route generator */
    protected $context;

    public function __construct($function, RouterContext $context)
    {
        $this->function = $function;
        $this->context = $context;
    }

    /**
     * Route
     *
     * Basic route from the function
     *
     * @return string
     **/
    public function getRoute()
    {
        return snake_case($this->function, '-');
    }

    /**
     * Binding Model Route
     *
     * Return an route with an binding model
     *
     * @return string
     **/
    public function getModelRouteBinding()
    {
        return $this->context->model->routeBinding($this->function);
    }

    /**
     * Controller Function
     *
     * Appends the function name to controller
     *
     * @param Type $var Description
     * @return string
     **/
    public function getControllerFunction()
    {
        return $this->context->controller->getName() . '@' . $this->function;
    }
}