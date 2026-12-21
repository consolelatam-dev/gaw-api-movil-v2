<?php

namespace App\Movil;

use App\Movil\Consola\EnviarAvisosCommand;
use App\Movil\Consola\GenerarCodigoCommand;
use App\Movil\Datos\AlmacenEnSpaces;
use App\Movil\Datos\AlumnosEnMySql;
use App\Movil\Datos\AvisosEnMySql;
use App\Movil\Datos\BandejaEnMySql;
use App\Movil\Datos\CodigosEnMySql;
use App\Movil\Datos\ComentariosEnMySql;
use App\Movil\Datos\CuentasEnMySql;
use App\Movil\Datos\CursosEnMySql;
use App\Movil\Datos\DeudoresEnMySql;
use App\Movil\Datos\DispositivosEnMySql;
use App\Movil\Datos\CalificacionesEnMySql;
use App\Movil\Datos\CargaDeNotasEnMySql;
use App\Movil\Datos\DocenciaEnMySql;
use App\Movil\Datos\EntregasEnMySql;
use App\Movil\Datos\EnviadorLocal;
use App\Movil\Datos\InscritosEnMySql;
use App\Movil\Datos\LimiteDeIntentosEnCache;
use App\Movil\Datos\NotasEnMySql;
use App\Movil\Datos\PagosEnMySql;
use App\Movil\Datos\PlanificacionEnMySql;
use App\Movil\Datos\SesionesEnMySql;
use App\Movil\Nucleo\Activacion\ActivarCuenta;
use App\Movil\Nucleo\Activacion\Codigos;
use App\Movil\Nucleo\Activacion\Huella;
use App\Movil\Nucleo\Activacion\Inscritos;
use App\Movil\Nucleo\Alumnos\Alumnos;
use App\Movil\Nucleo\Avisos\Avisos;
use App\Movil\Nucleo\Avisos\Bandeja;
use App\Movil\Nucleo\Avisos\Deudores;
use App\Movil\Nucleo\Avisos\Dispositivos;
use App\Movil\Nucleo\Avisos\Enviador;
use App\Movil\Nucleo\Comentarios\Comentarios;
use App\Movil\Nucleo\Cursos\Cursos;
use App\Movil\Nucleo\Docencia\Calificaciones;
use App\Movil\Nucleo\Docencia\CargaDeNotas;
use App\Movil\Nucleo\Docencia\Docencia;
use App\Movil\Nucleo\Entregas\Almacen;
use App\Movil\Nucleo\Entregas\Entregas;
use App\Movil\Nucleo\LimiteDeIntentos;
use App\Movil\Nucleo\Notas\Notas;
use App\Movil\Nucleo\Pagos\Pagos;
use App\Movil\Nucleo\Planificacion\Planificacion;
use App\Movil\Nucleo\Sesiones\CambiarClave;
use App\Movil\Nucleo\Sesiones\Cuentas;
use App\Movil\Nucleo\Sesiones\IniciarSesion;
use App\Movil\Nucleo\Sesiones\Sesiones;
use Illuminate\Cache\RateLimiter;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

/** Une cada interfaz del núcleo con la clase que la cumple. */
class MovilServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(Cuentas::class, CuentasEnMySql::class);
        $this->app->bind(Sesiones::class, SesionesEnMySql::class);
        $this->app->bind(Codigos::class, CodigosEnMySql::class);
        $this->app->bind(Inscritos::class, InscritosEnMySql::class);
        $this->app->bind(Alumnos::class, AlumnosEnMySql::class);
        $this->app->bind(Notas::class, NotasEnMySql::class);
        $this->app->bind(Cursos::class, CursosEnMySql::class);
        $this->app->bind(Docencia::class, DocenciaEnMySql::class);
        $this->app->bind(Calificaciones::class, CalificacionesEnMySql::class);
        $this->app->bind(CargaDeNotas::class, CargaDeNotasEnMySql::class);
        $this->app->bind(Planificacion::class, PlanificacionEnMySql::class);
        $this->app->bind(Entregas::class, EntregasEnMySql::class);
        $this->app->bind(Comentarios::class, ComentariosEnMySql::class);
        $this->app->bind(Almacen::class, AlmacenEnSpaces::class);
        $this->app->bind(Pagos::class, PagosEnMySql::class);
        $this->app->bind(Dispositivos::class, DispositivosEnMySql::class);
        $this->app->bind(Deudores::class, DeudoresEnMySql::class);
        $this->app->bind(Avisos::class, AvisosEnMySql::class);
        $this->app->bind(Bandeja::class, BandejaEnMySql::class);
        $this->app->bind(Enviador::class, function ($app) {
            return $this->enviador($app);
        });
        $this->app->bind(Huella::class, function ($app) {
            return new Huella($this->secreto($app));
        });

        // Al entrar se cuenta por correo. Al activar, por conexión: ahí puede estar el colegio entero.
        // Cambiar la clave usa el contador de entrar: los fallos de uno cuentan para el otro (B-27, regla 8)
        $this->limitar(IniciarSesion::class, 'entrar', 5);
        $this->limitar(CambiarClave::class, 'entrar', 5);
        $this->limitar(ActivarCuenta::class, 'activar', 30);

        $this->commands([EnviarAvisosCommand::class]);
        if ($this->app->environment('local')) {
            $this->commands([GenerarCodigoCommand::class]);
        }
    }

    private function limitar($casoDeUso, $accion, $intentos)
    {
        $this->app->when($casoDeUso)->needs(LimiteDeIntentos::class)->give(function ($app) use ($accion, $intentos) {
            return new LimiteDeIntentosEnCache($app->make(RateLimiter::class), $accion, $intentos);
        });
    }

    /** El local diría "enviado" sin enviar nada: en un servidor de verdad es mejor fallar. */
    private function enviador($app)
    {
        if (!$app->environment('local')) {
            throw new RuntimeException('Falta conectar Firebase: los avisos de pago no pueden salir.');
        }

        return new EnviadorLocal($app->storagePath() . '/app/avisos-locales.jsonl');
    }

    /** Sin secreto, las huellas de los códigos no protegerían nada: mejor fallar. */
    private function secreto($app)
    {
        $secreto = $app['config']->get('app.key');
        if (!$secreto) {
            throw new RuntimeException('Falta APP_KEY: sin ella no se pueden proteger los códigos.');
        }

        return $secreto;
    }
}
