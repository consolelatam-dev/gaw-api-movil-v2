<?php

namespace App\Helpers\Routing;

/**
 * Handle and provide helpers for the route generator options
 */
class RouterOptions
{
    /** @var array $except An array with the excepted methods Ej. Index, Show, ... */
    public $except;

    /** @var object $merge An object with the merged void */
    public $merge;

    public function __construct($options)
    {
        $this->except = isset($options['except'])
            ? $options['except']
            : [];

        $this->merge = isset($options['merge'])
            ? $options['merge']
            : null;
    }
}
