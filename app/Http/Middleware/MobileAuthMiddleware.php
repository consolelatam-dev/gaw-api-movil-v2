<?php

namespace App\Http\Middleware;

use App\Helpers\TokenExceptionableHandler;
use App\Traits\ResponseStandardization;
use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

class MobileAuthMiddleware
{
    use ResponseStandardization;

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        try {
            JWTAuth::parseToken()->authenticate();
        } catch (\Exception $th) {
            if ($th instanceof TokenExpiredException) {
                // If token is recently expired then try generate a new token
                try {
                    $updated = JWTAuth::parseToken()->refresh();
                    $request->merge([
                        'updated_token' => $updated
                    ]);
                    $request['token'] = $updated;
                } catch (\Exception $th) {
                    return $this->unauthorizedRequest();
                }
            } else {
                return $this->unauthorizedRequest();
            }
        }
        return $next($request);
    }

    /**
     * Unauthorized Request
     *
     * Return an error response of an unauthorized request
     *
     * @return \Illuminate\Http\Response
     **/
    public function unauthorizedRequest()
    {
        return $this->errorResponse('Unauthorized', 401);
    }
}
