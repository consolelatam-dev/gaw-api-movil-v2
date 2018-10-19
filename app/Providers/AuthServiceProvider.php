<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('content-admin',function($user){
            return $user->role == 1;
        });
        Gate::define('content-usuariosregistradores',function($user){
            return $user->role == 1 || $user->role == 2;
        });
        Gate::define('content-docentes',function($user){
            return $user->role == 3;
        });
        Gate::define('content-estudiantesyencargados',function($user){
            return $user->role == 5 || $user->role == 6;
        });
        Gate::define('content-estudiantes',function($user){
            return $user->role == 5;
        });
        Gate::define('content-encargados',function($user){
            return $user->role == 6;
        });
        Gate::define('content-notas', function($user){
            return $user->role == 1 || $user->role == 3;
        });
    }
}
