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
        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            $response = [
                'result'  => false,
                'message' => 'Token inválido',
                'records' => [],
            ];
            return response()->json($response, 401);
        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            $response = [
                'result'  => false,
                'message' => 'Token expirado',
                'records' => [],
            ];
            return response()->json($response, 401);
        } catch (\Exception $e) {
            $response = [
                'result'  => false,
                'message' => env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.',
                'records' => [],
            ];
            return response()->json($response, 400);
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
