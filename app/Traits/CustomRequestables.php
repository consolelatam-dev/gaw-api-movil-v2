<?php

namespace App\Traits;

use App\Task;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Request;

/**
 * Adds complementary functions to classes maked with make:request command
 */
trait CustomRequestables
{

    /**
     * Return the fields validated
     *
     * First gets the request rules and then get the keys of those rules,
     * then returns only those fields
     *
     * @param Illuminate\Foundation\Http\FormRequest $request The form request with rules
     * @return array
     **/
    function validated(FormRequest $request)
    {
        return $request->only(
            array_keys($request->rules())
        );
    }
}
