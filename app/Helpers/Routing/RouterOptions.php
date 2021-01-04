<?php

namespace App\Helpers\Routing;

/**
 * Handle and provide helpers for the route generator options
 */
class RouterOptions
{
    /** @var array $except An array with the excepted methods Ej. Index, Show, ... */
    public $except;

    /** @var object $append An object with the appended void */
    public $append;

    public function __construct($options)
    {
        $this->except = isset($options['except'])
            ? $options['except']
            : [];

        $this->append = isset($options['append'])
            ? $options['append']
            : null;
    }
}
