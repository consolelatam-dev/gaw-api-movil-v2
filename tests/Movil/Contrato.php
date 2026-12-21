<?php

use Symfony\Component\Yaml\Yaml;

/**
 * Lee app/Movil/contrato/openapi.yaml y dice en qué se diferencia de lo que la API respondió.
 * Es más estricto que OpenAPI: un campo que el contrato no describe cuenta como diferencia.
 * Solo entiende las partes de OpenAPI que usa ese archivo, y falla si encuentra otra.
 */
class Contrato
{
    const ARCHIVO = __DIR__ . '/../../app/Movil/contrato/openapi.yaml';
    const ENTENDIDAS = [
        'type', 'properties', 'required', 'items', 'enum', 'format', 'nullable', 'minLength', 'maxLength', 'description',
    ];
    const FORMATOS = [
        'date' => '/\A\d{4}-\d{2}-\d{2}\z/',
        'date-time' => '/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(Z|[+-]\d{2}:\d{2})\z/',
    ];

    private static $delArchivo;
    private $documento;

    public function __construct(array $documento)
    {
        $this->documento = $documento;
    }

    public static function delArchivo()
    {
        if (!self::$delArchivo) {
            self::$delArchivo = new self(Yaml::parse(file_get_contents(self::ARCHIVO)));
        }

        return self::$delArchivo;
    }

    /** @return array la descripción de cada ruta, con nombres como "GET /alumnos/{alumno}/notas" */
    public function rutas()
    {
        $rutas = [];
        foreach ($this->documento['paths'] as $direccion => $metodos) {
            unset($metodos['parameters']);
            foreach ($metodos as $metodo => $ruta) {
                $rutas[strtoupper($metodo) . ' ' . $direccion] = $ruta;
            }
        }

        return $rutas;
    }

    public function pideSesion($nombre)
    {
        return $this->valor($this->rutas()[$nombre], 'security', $this->documento['security']) !== [];
    }

    /** @return array [nombre de la ruta, estado, respuesta] de cada respuesta descrita */
    public function respuestas()
    {
        $respuestas = [];
        foreach ($this->rutas() as $nombre => $ruta) {
            foreach ($ruta['responses'] as $estado => $respuesta) {
                $respuestas[] = [$nombre, $estado, $this->seguir($respuesta)];
            }
        }

        return $respuestas;
    }

    /** @return string[] vacío si la respuesta cumple */
    public function diferenciasDeRespuesta($metodo, $direccion, $estado, $contenido)
    {
        $ruta = $this->buscar($metodo, $direccion);
        if (!$ruta) {
            // Una ruta que no existe: solo se promete la forma del error
            return $this->comparar(['$ref' => '#/components/schemas/Error'], json_decode($contenido), 'respuesta', true);
        }
        if (!isset($ruta['responses'][$estado])) {
            return ["el contrato no describe el estado $estado"];
        }

        $esquema = $this->esquemaDe($this->seguir($ruta['responses'][$estado]));
        if ($esquema === null) {
            return $contenido === '' ? [] : ["el estado $estado no debería traer contenido"];
        }

        return $this->comparar($esquema, json_decode($contenido), 'respuesta');
    }

    /** @return string[] vacío si lo que se mandó es lo que el contrato pide */
    public function diferenciasDePedido($metodo, $direccion, $contenido)
    {
        $ruta = $this->buscar($metodo, $direccion);
        if (!$ruta || !isset($ruta['requestBody'])) {
            return [];
        }

        // Un formulario por partes (multipart), como el de entregar, no se compara: lleva un archivo y no JSON
        $esquema = $this->esquemaDe($ruta['requestBody']);

        return $esquema === null ? [] : $this->comparar($esquema, json_decode($contenido), 'pedido');
    }

    /** @return string[] */
    public function comparar(array $esquema, $valor, $lugar, $permiteExtras = false)
    {
        $esquema = $this->resolver($esquema);
        $desconocidas = array_diff(array_keys($esquema), self::ENTENDIDAS);
        if ($desconocidas) {
            return ["$lugar: el comparador no entiende " . implode(', ', $desconocidas)];
        }
        if ($valor === null && $this->valor($esquema, 'nullable', false)) {
            return [];
        }
        if (!$this->esDeTipo($esquema['type'], $valor)) {
            return ["$lugar: se esperaba {$esquema['type']} y llegó " . gettype($valor)];
        }
        if ($esquema['type'] === 'object') {
            return $this->compararObjeto($esquema, $valor, $lugar, $permiteExtras);
        }
        if ($esquema['type'] === 'array') {
            return $this->compararLista($esquema['items'], $valor, $lugar);
        }

        return $this->compararDato($esquema, $valor, $lugar);
    }

    private function compararObjeto(array $esquema, $valor, $lugar, $permiteExtras)
    {
        $campos = get_object_vars($valor);
        $diferencias = [];
        foreach (array_diff($this->valor($esquema, 'required', []), array_keys($campos)) as $falta) {
            $diferencias[] = "$lugar.$falta: falta";
        }
        foreach ($campos as $nombre => $campo) {
            if (isset($esquema['properties'][$nombre])) {
                $nuevas = $this->comparar($esquema['properties'][$nombre], $campo, "$lugar.$nombre", $permiteExtras);
                $diferencias = array_merge($diferencias, $nuevas);
            } elseif (!$permiteExtras) {
                $diferencias[] = "$lugar.$nombre: el contrato no lo describe";
            }
        }

        return $diferencias;
    }

    private function compararLista(array $esquema, array $valores, $lugar)
    {
        $diferencias = [];
        foreach ($valores as $posicion => $valor) {
            $diferencias = array_merge($diferencias, $this->comparar($esquema, $valor, "{$lugar}[$posicion]"));
        }

        return $diferencias;
    }

    private function compararDato(array $esquema, $valor, $lugar)
    {
        if (isset($esquema['enum']) && !in_array($valor, $esquema['enum'], true)) {
            return ["$lugar: \"$valor\" no es uno de " . implode(', ', $esquema['enum'])];
        }
        if (isset($esquema['format']) && !preg_match(self::FORMATOS[$esquema['format']], $valor)) {
            return ["$lugar: \"$valor\" no tiene el formato {$esquema['format']}"];
        }
        $largo = mb_strlen((string) $valor, 'UTF-8');
        if ($largo < $this->valor($esquema, 'minLength', 0) || $largo > $this->valor($esquema, 'maxLength', PHP_INT_MAX)) {
            return ["$lugar: tiene $largo caracteres, fuera de lo permitido"];
        }

        return [];
    }

    private function esDeTipo($tipo, $valor)
    {
        switch ($tipo) {
            case 'object':
                return is_object($valor);
            case 'array':
                return is_array($valor);
            case 'string':
                return is_string($valor);
            case 'integer':
                return is_int($valor);
            case 'number':
                return is_int($valor) || is_float($valor);
            case 'boolean':
                return is_bool($valor);
            default:
                return false;
        }
    }

    private function buscar($metodo, $direccion)
    {
        foreach ($this->rutas() as $nombre => $ruta) {
            list($suMetodo, $suDireccion) = explode(' ', $nombre);
            $patron = '#\A' . preg_replace('/\\{\w+\}/', '[^/]+', $suDireccion) . '\z#';
            if ($suMetodo === $metodo && preg_match($patron, $direccion)) {
                return $ruta;
            }
        }

        return null;
    }

    /** @return array|null null si no lleva contenido JSON */
    public function esquemaDe(array $descripcion)
    {
        return isset($descripcion['content']['application/json']) ? $descripcion['content']['application/json']['schema'] : null;
    }

    /** Reemplaza los "$ref" y junta los "allOf" en un solo esquema. */
    public function resolver(array $esquema)
    {
        $esquema = $this->seguir($esquema);
        if (!isset($esquema['allOf'])) {
            return $esquema;
        }

        return call_user_func_array('array_replace_recursive', array_map([$this, 'resolver'], $esquema['allOf']));
    }

    /** Un "$ref" es una dirección dentro del mismo archivo, como #/components/schemas/Error. */
    private function seguir(array $parte)
    {
        while (isset($parte['$ref'])) {
            $destino = $this->documento;
            foreach (explode('/', substr($parte['$ref'], 2)) as $paso) {
                $destino = $destino[$paso];
            }
            $parte = $destino;
        }

        return $parte;
    }

    private function valor(array $datos, $clave, $siFalta)
    {
        return array_key_exists($clave, $datos) ? $datos[$clave] : $siFalta;
    }
}
