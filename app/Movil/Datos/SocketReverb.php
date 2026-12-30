<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Chat\TiempoReal;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use Psr\Log\LoggerInterface;

class SocketReverb implements TiempoReal
{
    const APP = 'gam';
    const EVENTO = 'hay-novedad';
    const LARGO_DE_LA_CLAVE = 32;
    const SEGUNDOS_DE_ESPERA = 1;

    private $clave;
    private $servidor;
    private $direccion;
    private $cliente;
    private $registro;

    /**
     * @param string $servidor por dónde llega gaw al socket
     * @param string $direccion por dónde llega la app
     */
    public function __construct($clave, $servidor, $direccion, ClientInterface $cliente, LoggerInterface $registro)
    {
        $this->clave = $clave;
        $this->servidor = rtrim($servidor, '/');
        $this->direccion = rtrim($direccion, '/');
        $this->cliente = $cliente;
        $this->registro = $registro;
    }

    public function direccion()
    {
        return $this->direccion . '/app/' . self::APP;
    }

    public function pase($conexion, $usuarioId)
    {
        $canal = $this->canal($usuarioId);

        return ['canal' => $canal, 'pase' => self::APP . ':' . $this->firma("$conexion:$canal")];
    }

    public function avisar($usuarioId, $conversacionId)
    {
        $cuerpo = json_encode([
            'name' => self::EVENTO,
            'channels' => [$this->canal($usuarioId)],
            'data' => json_encode(['chat' => (int) $conversacionId]),
        ]);

        try {
            $estado = $this->cliente->request('POST', $this->url($cuerpo), [
                'headers' => ['Content-Type' => 'application/json'],
                'body' => $cuerpo,
                'timeout' => self::SEGUNDOS_DE_ESPERA,
                'connect_timeout' => self::SEGUNDOS_DE_ESPERA,
                'http_errors' => false,
                'allow_redirects' => false,
            ])->getStatusCode();
        } catch (GuzzleException $e) {
            $this->anotar($this->motivo($e));

            return;
        }
        if ($estado !== 200) {
            $this->anotar("respondió $estado");
        }
    }

    private function url($cuerpo)
    {
        $ruta = '/apps/' . self::APP . '/events';
        // El socket los ordena por nombre antes de comprobar la firma
        $datos = http_build_query([
            'auth_key' => self::APP,
            'auth_timestamp' => time(),
            'auth_version' => '1.0',
            'body_md5' => md5($cuerpo),
        ], '', '&');

        return "{$this->servidor}$ruta?$datos&auth_signature=" . $this->firma("POST\n$ruta\n$datos");
    }

    private function canal($usuarioId)
    {
        return 'private-persona-' . (int) $usuarioId;
    }

    private function firma($texto)
    {
        return hash_hmac('sha256', $texto, $this->clave);
    }

    /** No usar getMessage: puede traer la dirección completa, con la firma. */
    private function motivo(GuzzleException $e)
    {
        $detalle = $e instanceof RequestException ? $e->getHandlerContext() : [];

        return empty($detalle['error']) ? get_class($e) : $detalle['error'];
    }

    private function anotar($motivo)
    {
        $this->registro->warning("El socket no recibió el aviso de un mensaje nuevo: $motivo");
    }
}
