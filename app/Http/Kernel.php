<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [
        \Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode::class,
        \App\Http\Middleware\TransformsRequest::class,
        \App\Http\Middleware\TrimStrings::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \App\Http\Middleware\CerrarSesionSiCambioLaClave::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'config' => [],

        'api' => [
            'throttle:60,1',
            'bindings',
        ],

        'desktop' => [],

        'movil' => [],

        'mobile' => [
            'throttle:60,1',
            'auth.mobile',
            'bindings'
        ]
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'auth' => \Illuminate\Auth\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'bindings' => \Illuminate\Routing\Middleware\SubstituteBindings::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verifyopenbox' => \App\Http\Middleware\VerifyOpenBoxMiddleware::class,
        'admin' => \App\Http\Middleware\adminMiddleware::class,
        'secretaria' => \App\Http\Middleware\SecretariaMiddleware::class,
        'docente'   => \App\Http\Middleware\DocenteMiddleware::class,
        'estudiante' => \App\Http\Middleware\EstudianteMiddleware::class,
        'usuariosregistradores' => \App\Http\Middleware\UsuariosRegistradoresMiddleware::class,
        'notas' => \App\Http\Middleware\AddEditNotas::class,
        'auth.mobile' => \App\Http\Middleware\MobileAuthMiddleware::class
    ];
}
