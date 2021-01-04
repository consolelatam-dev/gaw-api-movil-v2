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
     * Function name for named route
     *
     * Convert to snake case the function name for url route convention

     * @return string
     **/
    public function getName()
    {
        return snake_case($this->function, '-');
    }

    /**
     * Route
     *
     * Basic route from the function
     *
     * @param bool $binding True if the route will contain your binding model
     * @param bool $includesMethod True if the route will contain the controller method name
     * @return string
     **/
    public function getRoute($binding = true, $includesMethod = true)
    {
        $method = $includesMethod ? $this->getName() : null;

        return $binding
            ? $this->context->model->routeBinding($method)
            : $method;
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
