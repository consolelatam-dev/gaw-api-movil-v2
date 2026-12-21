<?php

namespace App\Movil\Http;

/**
 * Lo más grande que deja pasar PHP en este servidor: upload_max_filesize y post_max_size (B-08 de hallazgos.md).
 * Las pruebas lo reemplazan para no depender de la configuración del contenedor.
 */
class TopeDeSubida
{
    /** Lo que ocupa el pedido además del archivo: los encabezados de la parte. */
    const MARGEN = 8192;

    public function bytes()
    {
        return min($this->leer('upload_max_filesize'), $this->leer('post_max_size') - self::MARGEN);
    }

    /** Si el pedido entero pasa post_max_size, PHP descarta todo sin avisar: solo queda el tamaño anunciado. */
    public function pedidoDescartado($bytesDelPedido)
    {
        $maximo = $this->leer('post_max_size');

        return $maximo > 0 && $bytesDelPedido > $maximo;
    }

    /** "2M" son 2097152 bytes. 0 o vacío es sin límite. */
    private function leer($opcion)
    {
        $valor = trim((string) ini_get($opcion));
        $numero = (int) $valor;
        $unidad = strtoupper(substr($valor, -1));
        $multiplo = ['K' => 1024, 'M' => 1048576, 'G' => 1073741824];
        $bytes = isset($multiplo[$unidad]) ? $numero * $multiplo[$unidad] : $numero;

        return $bytes > 0 ? $bytes : PHP_INT_MAX;
    }
}
