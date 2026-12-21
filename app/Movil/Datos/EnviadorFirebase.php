<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Avisos\Enviador;
use App\Movil\Nucleo\Avisos\Mensaje;
use Exception;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Google\Auth\HttpHandler\Guzzle6HttpHandler;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Entrega los avisos a Firebase, que los lleva a los teléfonos. Primero pide un permiso (dura una hora) y lo usa
 * para todo el grupo. El registro nunca lleva el permiso, la credencial ni la dirección completa.
 */
class EnviadorFirebase implements Enviador
{
    const SOLO_AVISOS = 'https://www.googleapis.com/auth/firebase.messaging';
    const SEGUNDOS_DE_ESPERA = 5;
    /** Con el teléfono apagado, Google lo guarda un día. Después ya no llega. */
    const GUARDAR = '86400s';

    private $credencial;
    private $cliente;
    private $registro;
    private $permiso;
    private $sinPermiso = false;

    /** @param array $credencial la que devuelve CredencialDeFirebase::leer */
    public function __construct(array $credencial, ClientInterface $cliente, LoggerInterface $registro)
    {
        $this->credencial = $credencial;
        $this->cliente = $cliente;
        $this->registro = $registro;
    }

    public function enviar($direccion, Mensaje $mensaje)
    {
        if (!$this->tienePermiso()) {
            return self::NO_SE_PUDO;
        }

        try {
            $respuesta = $this->cliente->request('POST', $this->url(), $this->opciones() + [
                'headers' => ['Authorization' => "Bearer {$this->permiso}"],
                'json' => ['message' => $this->contenido($direccion, $mensaje)],
            ]);
        } catch (GuzzleException $e) {
            $this->anotar($direccion, $e->getMessage());

            return self::NO_SE_PUDO;
        }

        return $this->interpretar($respuesta, $direccion);
    }

    /** Si Google no da el permiso, no se le vuelve a pedir por cada teléfono: los demás fallarían igual. */
    private function tienePermiso()
    {
        if ($this->permiso || $this->sinPermiso) {
            return (bool) $this->permiso;
        }

        $motivo = 'la respuesta no trae el permiso';
        try {
            $google = new ServiceAccountCredentials(self::SOLO_AVISOS, $this->credencial);
            $pedir = new Guzzle6HttpHandler($this->cliente);
            $respuesta = $google->fetchAuthToken(function ($pedido) use ($pedir) {
                return $pedir($pedido, $this->opciones());
            });
            $this->permiso = isset($respuesta['access_token']) ? $respuesta['access_token'] : null;
            $motivo = isset($respuesta['error']) && is_string($respuesta['error']) ? $respuesta['error'] : $motivo;
        } catch (Exception $e) {
            // La librería de Google lanza Exception a secas si la respuesta no es JSON
            $motivo = $e->getMessage();
        }
        if (!$this->permiso) {
            $this->sinPermiso = true;
            $this->registro->error("Firebase no dio permiso para enviar avisos: $motivo");
        }

        return (bool) $this->permiso;
    }

    private function interpretar(ResponseInterface $respuesta, $direccion)
    {
        $estado = $respuesta->getStatusCode();
        if ($estado === 200) {
            return self::ACEPTADO;
        }

        // Un 404 también sale con el proyecto mal escrito: solo UNREGISTERED habla del teléfono
        $codigo = $this->codigoDeError($respuesta);
        if ($estado === 404 && $codigo === 'UNREGISTERED') {
            return self::YA_NO_EXISTE;
        }
        $this->anotar($direccion, "respondió $estado " . ($codigo ?: 'sin código'));

        return self::NO_SE_PUDO;
    }

    private function codigoDeError(ResponseInterface $respuesta)
    {
        $cuerpo = json_decode((string) $respuesta->getBody(), true);
        $detalles = isset($cuerpo['error']['details']) ? (array) $cuerpo['error']['details'] : [];
        foreach ($detalles as $detalle) {
            if (isset($detalle['errorCode'])) {
                return $detalle['errorCode'];
            }
        }

        return isset($cuerpo['error']['status']) ? $cuerpo['error']['status'] : null;
    }

    /** Va como "data": así la notificación la arma la app, igual que en local, y no Android por su cuenta. */
    private function contenido($direccion, Mensaje $mensaje)
    {
        return [
            'token' => $direccion,
            'data' => ['titulo' => $mensaje->titulo, 'texto' => $mensaje->texto],
            // Con prioridad normal, un teléfono en reposo lo recibiría horas después
            'android' => ['priority' => 'HIGH', 'ttl' => self::GUARDAR],
        ];
    }

    private function url()
    {
        return "https://fcm.googleapis.com/v1/projects/{$this->credencial['project_id']}/messages:send";
    }

    private function opciones()
    {
        return [
            'timeout' => self::SEGUNDOS_DE_ESPERA,
            'connect_timeout' => self::SEGUNDOS_DE_ESPERA,
            'http_errors' => false,
            'allow_redirects' => false,
        ];
    }

    private function anotar($direccion, $motivo)
    {
        $this->registro->warning('Firebase no aceptó el aviso para ' . substr($direccion, 0, 8) . "...: $motivo");
    }
}
