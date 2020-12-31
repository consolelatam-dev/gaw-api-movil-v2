<?php

namespace App\Helpers\Routing;

/**
 * Defines the helpers for an Controller
 */
class RouterController
{
    /** @var string $controller The base controller */
    protected $controller;

    public function __construct($controller)
    {
        $this->controller = $controller;
    }

    /**
     * Get Name
     *
     * Returns the base class name of the controller
     * @return string
     **/
    public function getName()
    {
        return class_basename($this->controller);
    }

    /**
     * Extract model name
     *
     * Extract model name from an controller classs
     *
     * @return \App\Helpers\Routing\RouterModel
     * @throws Exception The model isn´t extracted
     **/
    public function extractModel()
    {
        if (ends_with($this->getName(), 'Controller')) {
            return new RouterModel(substr($this->getName(), 0, -10));
        } else {
            throw new \Exception("The model isn´t extracted", 1);
        }
    }
}