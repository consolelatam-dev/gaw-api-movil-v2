<?php

namespace App\Helpers\Routing;

/**
 * Defines the helpers for an router model
 */
class RouterModel
{
    /** @var string $name The model class name */
    public $name;

    public function __construct($modelName)
    {
        $this->name = $modelName;
    }

    /**
     * Named Route Model
     *
     * Get the plural class model name
     *
     * @return string
     **/
    public function toPlural()
    {
        return str_plural($this->name);
    }

    /**
     * Url Model
     *
     * Get the plural class model name with snake case nomenclature
     * @return string
     **/
    public function urlConvention()
    {
        return snake_case($this->toPlural(), '-');
    }

    /**
     * Binding Model
     *
     * Get the class model name with camel case nomenclature
     *
     * @return string
     **/
    public function binding()
    {
        return camel_case($this->name);
    }

    /**
     * Named Route Model
     *
     * Get the plural class model name with camel case nomenclature
     *
     * @return string
     **/
    public function routeNameConvention()
    {
        return camel_case($this->toPlural());
    }

    /**
     * Model Binding
     *
     * Returns an url with model binding
     *
     * @param $method Method with model
     * @param $methodFirst If the method will go before the binding
     * @return string
     **/
    public function routeBinding($method, $methodFirst = true)
    {
        $bindingCharacters = '{' . $this->binding() . '}';
        return $methodFirst
            ? $method . '/' . $bindingCharacters
            : $bindingCharacters . '/' . $method;
    }
}
