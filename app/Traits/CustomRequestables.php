<?php

namespace App\Traits;

use App\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Request;

/**
 * Adds complementary functions to classes maked with make:request command
 */
trait CustomRequestables
{
    function getMobileAuth()
    {
       return Auth::guard('mobile')->setToken(request('token'))->user();
    }

    /**
     * Return the fields validated
     *
     * First gets the request rules and then get the keys of those rules,
     * then returns only those fields
     *
     * @param Illuminate\Foundation\Http\FormRequest $request The form request with rules
     * @throws \Exception If the options parameters isn´t an array
     * @return array
     **/
    function validated(FormRequest $request, $options = null)
    {
        $validated = $request->only(
            array_keys($request->rules())
        );

        if (isset($options)) {
            if (isset($options['except'])) {
                $except = $options['except'];
                if (gettype($except) == 'array') {
                    foreach ($except as $field) {
                        unset($validated[$field]);
                    }
                } else {
                    unset($validated[$except]);
                }
            }

            if (isset($options['merge'])) {
                $merge = $options['merge'];

                if (gettype($merge) != 'array') {
                    throw new \Exception("The merge must be an array", 1);
                }

                foreach ($merge as $key => $value) {
                    $validated[$key] = $value;
                }
            }
        }

        return $validated;
    }
}
