<?php

namespace App\Movil\Nucleo\Avisos;

/** Lo que se lee en el teléfono. Nunca lleva nombres ni montos: la pantalla bloqueada la ve cualquiera. */
class Mensaje
{
    public $titulo;
    public $texto;
    /** Le dice a la app qué abrir y dónde mostrarlo. El de pago no lo lleva: es el único que existía. */
    public $tipo;

    /** @return array lo que viaja al teléfono */
    public function datos()
    {
        return ['titulo' => $this->titulo, 'texto' => $this->texto] + ($this->tipo ? ['tipo' => $this->tipo] : []);
    }

    private function __construct($titulo, $texto, $tipo = null)
    {
        $this->titulo = $titulo;
        $this->texto = $texto;
        $this->tipo = $tipo;
    }

    public static function pagoPendiente()
    {
        return new self('Tienes un pago pendiente', 'Toca para ver el detalle');
    }

    public static function chat()
    {
        return new self('Tienes mensajes nuevos', 'Toca para ver tus chats', 'chat');
    }

    /** Los de la bandeja: hoy, solo el de pago. Un tipo nuevo sin texto debe fallar aquí, no mostrarse vacío. */
    public static function deTipo($tipo)
    {
        if ($tipo !== Aviso::PAGO_PENDIENTE) {
            throw new \DomainException("El aviso de tipo $tipo no tiene texto");
        }

        return self::pagoPendiente();
    }
}
