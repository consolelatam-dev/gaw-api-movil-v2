<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Rechazo;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;

/** Lo que el docente mandó para una tarea, ya revisado campo por campo (reglas 31, 32, 34 y 35). */
class DatosDeTarea
{
    /** Lo más que guarda la columna value, double(8,2). */
    const MAXIMO_EN_CENTAVOS = 99999999;
    const FORMATO = 'Y-m-d\\TH:i:s';

    public $titulo;
    /** @var string|null */
    public $instrucciones;
    /** Los puntos en centésimas, como entero: con decimales, 0.1 + 0.2 no da 0.3. */
    public $centesimas;
    /** @var DateTimeImmutable */
    public $abre;
    /** @var DateTimeImmutable */
    public $vence;
    public $aceptaAtrasos;

    private function __construct(array $campos)
    {
        foreach ($campos as $nombre => $valor) {
            $this->$nombre = $valor;
        }
    }

    /**
     * Sin "abre", abre ahora.
     *
     * @param DateTimeInterface|null $venceGuardado el de la tarea que se edita; null si es nueva
     */
    public static function desde(array $pedido, DateTimeInterface $ahora, DateTimeInterface $venceGuardado = null)
    {
        $valor = self::campo($pedido, 'valor');
        $atrasos = self::campo($pedido, 'acepta_atrasos');
        if (!(is_int($valor) || is_float($valor)) || !is_bool($atrasos)) {
            throw new Rechazo(Rechazo::DATOS_INVALIDOS);
        }
        $abre = self::fecha(self::campo($pedido, 'abre'), true) ?: DateTimeImmutable::createFromFormat('U', $ahora->getTimestamp());
        $vence = self::fecha(self::campo($pedido, 'vence'), false);
        // Regla 34: una tarea ya vencida se puede corregir sin cambiarle la fecha
        $cambiaVence = $venceGuardado === null || $vence->getTimestamp() !== $venceGuardado->getTimestamp();
        if ($cambiaVence && $vence->getTimestamp() <= $ahora->getTimestamp()) {
            throw Rechazo::enCampo(Rechazo::VENCE_EN_EL_PASADO, 'vence');
        }
        if ($vence <= $abre) {
            throw Rechazo::enCampo(Rechazo::VENCE_ANTES_DE_ABRIR, 'vence');
        }

        return new self([
            'titulo' => Textos::titulo(self::campo($pedido, 'titulo')),
            'instrucciones' => Textos::opcional(self::campo($pedido, 'instrucciones'), 'instrucciones'),
            'centesimas' => self::centesimas($valor),
            'abre' => $abre,
            'vence' => $vence,
            'aceptaAtrasos' => $atrasos,
        ]);
    }

    private static function centesimas($valor)
    {
        $centesimas = (int) round($valor * 100);
        if ($centesimas < 1 || $centesimas > self::MAXIMO_EN_CENTAVOS || abs($valor * 100 - $centesimas) > 0.000001) {
            throw Rechazo::enCampo(Rechazo::PUNTOS_INVALIDOS, 'valor');
        }

        return $centesimas;
    }

    /**
     * La hora del colegio, sin zona: 2026-09-08T23:59:59. La app trabaja con la hora del colegio aunque el teléfono
     * esté en otra zona, y no sabe en cuál está el colegio.
     */
    private static function fecha($texto, $puedeFaltar)
    {
        if ($texto === null && $puedeFaltar) {
            return null;
        }
        $zona = new DateTimeZone(date_default_timezone_get());
        $fecha = is_string($texto) ? DateTimeImmutable::createFromFormat(self::FORMATO, $texto, $zona) : false;
        if (!$fecha || $fecha->format(self::FORMATO) !== $texto) {
            throw new Rechazo(Rechazo::DATOS_INVALIDOS);
        }

        return $fecha;
    }

    private static function campo(array $pedido, $nombre)
    {
        return array_key_exists($nombre, $pedido) ? $pedido[$nombre] : null;
    }
}
