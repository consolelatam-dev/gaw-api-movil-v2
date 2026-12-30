<?php

namespace App\Movil;

use App\Http\Controllers\EntrarController;
use App\Movil\Consola\EnviarAvisosCommand;
use App\Movil\Consola\EnviarAvisosDeChatCommand;
use App\Movil\Consola\GenerarCodigoCommand;
use App\Movil\Datos\AlmacenEnSpaces;
use App\Movil\Datos\AlumnosEnMySql;
use App\Movil\Datos\AvisosDeChatEnMySql;
use App\Movil\Datos\AvisosEnMySql;
use App\Movil\Datos\BandejaEnMySql;
use App\Movil\Datos\CodigosEnMySql;
use App\Movil\Datos\ComentariosEnMySql;
use App\Movil\Datos\ContactosEnMySql;
use App\Movil\Datos\ConversacionesEnMySql;
use App\Movil\Datos\CorreoDeClaveConLaravel;
use App\Movil\Datos\CorridasEnMySql;
use App\Movil\Datos\CredencialDeFirebase;
use App\Movil\Datos\CuentasEnMySql;
use App\Movil\Datos\CursosEnMySql;
use App\Movil\Datos\DatosDeInicioEnMySql;
use App\Movil\Datos\DeudoresEnMySql;
use App\Movil\Datos\DispositivosEnMySql;
use App\Movil\Datos\CalificacionesEnMySql;
use App\Movil\Datos\CargaDeNotasEnMySql;
use App\Movil\Datos\DocenciaEnMySql;
use App\Movil\Datos\EnlacesDeClaveEnMySql;
use App\Movil\Datos\EntregasEnMySql;
use App\Movil\Datos\EnviadorFirebase;
use App\Movil\Datos\EnviadorLocal;
use App\Movil\Datos\InscritosEnMySql;
use App\Movil\Datos\LimiteDeIntentosEnCache;
use App\Movil\Datos\MensajesEnMySql;
use App\Movil\Datos\NotasEnMySql;
use App\Movil\Datos\PagosEnMySql;
use App\Movil\Datos\PlanificacionEnMySql;
use App\Movil\Datos\RevisionesEnMySql;
use App\Movil\Datos\SesionesEnMySql;
use App\Movil\Datos\SinTiempoReal;
use App\Movil\Datos\SocketReverb;
use App\Movil\Http\ApagarAppAnterior;
use App\Movil\Nucleo\Activacion\ActivarCuenta;
use App\Movil\Nucleo\Activacion\Codigos;
use App\Movil\Nucleo\Activacion\Huella;
use App\Movil\Nucleo\Activacion\Inscritos;
use App\Movil\Nucleo\Alumnos\Alumnos;
use App\Movil\Nucleo\Avisos\Avisos;
use App\Movil\Nucleo\Avisos\Bandeja;
use App\Movil\Nucleo\Avisos\Corridas;
use App\Movil\Nucleo\Avisos\Deudores;
use App\Movil\Nucleo\Avisos\Dispositivos;
use App\Movil\Nucleo\Avisos\Enviador;
use App\Movil\Nucleo\Chat\AvisosDeChat;
use App\Movil\Nucleo\Chat\Contactos;
use App\Movil\Nucleo\Chat\Conversaciones;
use App\Movil\Nucleo\Chat\EnviarMensaje;
use App\Movil\Nucleo\Chat\Mensajes;
use App\Movil\Nucleo\Chat\PuertaDelChat;
use App\Movil\Nucleo\Chat\Revision\Revisiones;
use App\Movil\Nucleo\Chat\TiempoReal;
use App\Movil\Nucleo\Claves\CorreoDeClave;
use App\Movil\Nucleo\Claves\EnlacesDeClave;
use App\Movil\Nucleo\Claves\PedirEnlace;
use App\Movil\Nucleo\Comentarios\Comentarios;
use App\Movil\Nucleo\Cursos\Cursos;
use App\Movil\Nucleo\Docencia\Calificaciones;
use App\Movil\Nucleo\Docencia\CargaDeNotas;
use App\Movil\Nucleo\Docencia\Docencia;
use App\Movil\Nucleo\Entregas\Almacen;
use App\Movil\Nucleo\Entregas\Entregas;
use App\Movil\Nucleo\Inicio\DatosDeInicio;
use App\Movil\Nucleo\LimiteDeIntentos;
use App\Movil\Nucleo\Notas\Notas;
use App\Movil\Nucleo\Pagos\Pagos;
use App\Movil\Nucleo\Planificacion\Planificacion;
use App\Movil\Nucleo\Sesiones\ComprobarClave;
use App\Movil\Nucleo\Sesiones\Cuentas;
use App\Movil\Nucleo\Sesiones\IniciarSesion;
use App\Movil\Nucleo\Sesiones\Sesiones;
use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Uri;
use Illuminate\Cache\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Psr\Http\Message\RequestInterface;
use Psr\Log\LoggerInterface;
use RuntimeException;

class MovilServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(Cuentas::class, CuentasEnMySql::class);
        $this->app->bind(Sesiones::class, SesionesEnMySql::class);
        $this->app->bind(Codigos::class, CodigosEnMySql::class);
        $this->app->bind(EnlacesDeClave::class, EnlacesDeClaveEnMySql::class);
        $this->app->bind(CorreoDeClave::class, CorreoDeClaveConLaravel::class);
        $this->app->bind(Inscritos::class, InscritosEnMySql::class);
        $this->app->bind(Alumnos::class, AlumnosEnMySql::class);
        $this->app->bind(Notas::class, NotasEnMySql::class);
        $this->app->bind(Cursos::class, CursosEnMySql::class);
        $this->app->bind(Docencia::class, DocenciaEnMySql::class);
        $this->app->bind(DatosDeInicio::class, DatosDeInicioEnMySql::class);
        $this->app->bind(Calificaciones::class, CalificacionesEnMySql::class);
        $this->app->bind(CargaDeNotas::class, CargaDeNotasEnMySql::class);
        $this->app->bind(Planificacion::class, PlanificacionEnMySql::class);
        $this->app->bind(Entregas::class, EntregasEnMySql::class);
        $this->app->bind(Comentarios::class, ComentariosEnMySql::class);
        $this->app->bind(Contactos::class, ContactosEnMySql::class);
        $this->app->bind(Conversaciones::class, ConversacionesEnMySql::class);
        $this->app->bind(Mensajes::class, MensajesEnMySql::class);
        $this->app->bind(AvisosDeChat::class, AvisosDeChatEnMySql::class);
        $this->app->bind(Revisiones::class, RevisionesEnMySql::class);
        $this->app->when(PuertaDelChat::class)->needs('$encendido')->give(function ($app) {
            return $app['config']->get('movil.chat');
        });
        $this->app->bind(TiempoReal::class, function ($app) {
            return $this->tiempoReal($app);
        });
        $this->app->bind(Almacen::class, function ($app) {
            return $this->almacen($app);
        });
        $this->app->bind(Pagos::class, PagosEnMySql::class);
        $this->app->bind(Dispositivos::class, DispositivosEnMySql::class);
        $this->app->bind(Deudores::class, DeudoresEnMySql::class);
        $this->app->bind(Avisos::class, AvisosEnMySql::class);
        $this->app->bind(Bandeja::class, BandejaEnMySql::class);
        $this->app->bind(Corridas::class, CorridasEnMySql::class);
        $this->app->bind(Enviador::class, function ($app) {
            return $this->enviador($app);
        });
        $this->app->bind(Huella::class, function ($app) {
            return new Huella($this->secreto($app));
        });

        // Al entrar se cuenta por correo. Al activar, por conexión: ahí puede estar el colegio entero.
        // Comprobar la clave actual usa el contador de entrar: los fallos de uno cuentan para el otro
        $this->limitar(IniciarSesion::class, 'entrar', 5);
        $this->limitar(ComprobarClave::class, 'entrar', 5);
        $this->limitar(EntrarController::class, 'entrar', 5);
        $this->limitar(ActivarCuenta::class, 'activar', 30);
        $this->limitar(PedirEnlace::class, 'enlace', 3, 60);
        $this->limitar(EnviarMensaje::class, 'chat', 30);

        $this->commands([EnviarAvisosCommand::class, EnviarAvisosDeChatCommand::class]);
        if ($this->app->environment('local')) {
            $this->commands([GenerarCodigoCommand::class]);
        }
    }

    private function limitar($casoDeUso, $accion, $intentos, $minutos = 1)
    {
        $this->app->when($casoDeUso)->needs(LimiteDeIntentos::class)->give(function ($app) use ($accion, $intentos, $minutos) {
            return new LimiteDeIntentosEnCache($app->make(RateLimiter::class), $accion, $intentos, $minutos);
        });
    }

    /** La app Flutter abre las entregas por su dirección fija: solo se guardan privadas si ya está apagada. */
    private function almacen($app)
    {
        $visibleEn = $app['config']->get('movil.almacen_visible') ?: null;
        if ($visibleEn && !$app->environment('local')) {
            throw new RuntimeException('MOVIL_ALMACEN_VISIBLE solo se usa en local: con él, los enlaces no abren.');
        }

        return new AlmacenEnSpaces(
            ApagarAppAnterior::estaEncendido() ? 'private' : 'public',
            $visibleEn ? str_replace('{servidor}', $app['request']->getHost(), $visibleEn) : null
        );
    }

    private function tiempoReal($app)
    {
        $datos = (array) $app['config']->get('movil.tiempo_real') + ['clave' => '', 'servidor' => '', 'direccion' => ''];
        if (strlen($datos['clave']) < SocketReverb::LARGO_DE_LA_CLAVE || !$datos['servidor'] || !$datos['direccion']) {
            return new SinTiempoReal();
        }

        return new SocketReverb(
            $datos['clave'],
            $datos['servidor'],
            str_replace('{servidor}', $app['request']->getHost(), $datos['direccion']),
            new Client(),
            $app->make(LoggerInterface::class)
        );
    }

    /**
     * En local nunca se llega a Google: va el enviador falso, o el de Firebase hacia uno simulado. El falso diría
     * "enviado" sin enviar nada: en un servidor, sin credencial, es mejor fallar.
     */
    private function enviador($app)
    {
        $local = $app->environment('local');
        $simulado = $app['config']->get('movil.firebase_simulado');
        if ($simulado && !$local) {
            throw new RuntimeException('MOVIL_FIREBASE_SIMULADO solo se usa en local: con él, los avisos no llegan a nadie.');
        }
        if ($local && !$simulado) {
            return new EnviadorLocal($app->storagePath() . '/app/avisos-locales.jsonl');
        }

        return new EnviadorFirebase(
            CredencialDeFirebase::leer($app['config']->get('movil.firebase_credencial')),
            $simulado ? $this->clienteHacia($simulado) : new Client(),
            $app->make(LoggerInterface::class)
        );
    }

    private function clienteHacia($simulado)
    {
        $destino = new Uri($simulado);
        $pasos = HandlerStack::create();
        $pasos->push(Middleware::mapRequest(function (RequestInterface $pedido) use ($destino) {
            return $pedido->withUri($destino->withPath($pedido->getUri()->getPath()));
        }));

        return new Client(['handler' => $pasos]);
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
