<?php

namespace App\Traits;

const genericError = 'An error is ocurred';
const updateError = 'The update has failed';
const deleteError = 'The deleted has failed';

/**
 * Api response estandarization for mobile resources
 */
trait ResponseStandardization
{
    /**
     * Conditional Response
     *
     * If the boolean is true returns an success response, if is false returns an error response
     *
     * @param bool $conditional True is an success response
     * @param mixed $onSuccessPayload The payload in case the conditional is true
     * @param mixed $onError The error field in case the conditional is false
     * @return \Illuminate\Http\Response
     **/
    public function conditionalResponse($conditional, $onSuccessPayload = null, $onError = genericError)
    {
        return $conditional
            ? $this->successResponse($onSuccessPayload)
            : $this->errorResponse($onError);
    }

    /**
     * Success Response
     *
     * Returns the standarized http response
     *
     * @param mixed $payload The payload of the response
     * @return \Illuminate\Http\Response
     **/
    public function successResponse($payload = null)
    {
        return response()->json($this->responseFormatter(
            true,
            $payload,
            null
        ));
    }

    /**
     * Error Response
     *
     * Returns the standarized error http response
     *
     * @param mixed $error The error field to the response
     * @param int $code The http error code to the response
     * @return \Illuminate\Http\Response
     **/
    public function errorResponse($error = genericError, $code = 500)
    {
        return response()->json($this->responseFormatter(
            false,
            null,
            $error
        ), $code);
    }

    /**
     * Form Requests Error Formatter
     *
     * This method provides the standarized format for the form requests method named formatErrors
     *
     * @param mixed $validator The contract validator to extract errors
     * @return array
     **/
    public function formValidatorFormat($validator)
    {
        return $this->responseFormatter(false, null, $validator->errors());
    }

    /**
     * Response Formatter
     *
     * Returns an array with the standarized fields to converto to JavaScript Object Notation and
     * send the HTTP Response
     *
     * @param bool $success If the request has been correctly processed then returns true
     * @param mixed $payload The "body" or primary content of the response
     * @param mixed $error If the request has return an error 
     * then this field contains the error(s) message(s)
     * @return array
     **/
    public function responseFormatter($success, $payload, $error)
    {
        $updatedToken = request('updated_token');
        
        $base = [
            'success' => $success,
            'payload' => $payload
        ];

        if ($updatedToken != null) {
            $base['updated_token'] = $updatedToken;
        }
        if ($error) {
            $base['error'] = $error;
        }

        return $base;
    }

    public function fileResponse($path)
    {
        return response()->file($path, [
            'updated-token' => request('updated_token')
        ]);
    }
}
