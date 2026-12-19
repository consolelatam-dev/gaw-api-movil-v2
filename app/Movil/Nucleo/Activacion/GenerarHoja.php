<?php

namespace App\Movil\Nucleo\Activacion;

use App\Movil\Nucleo\Rechazo;
use DateTimeImmutable;

/** Crea de una vez los códigos que faltan en una sección. */
class GenerarHoja
{
    private $inscritos;
    private $codigos;
    private $huella;

    public function __construct(Inscritos $inscritos, Codigos $codigos, Huella $huella)
    {
        $this->inscritos = $inscritos;
        $this->codigos = $codigos;
        $this->huella = $huella;
    }

    /**
     * @param bool $cambiarVigentes también a quien ya tiene un papel que sirve, que deja de servir
     * @return array ['seccion' => Seccion, 'familias' => Familia[], 'codigos' => [id => codigo], 'venceEn' => DateTimeImmutable]
     */
    public function ejecutar($seccionId, $cambiarVigentes, $autorId)
    {
        $seccion = $this->inscritos->seccion($seccionId);
        if (!$seccion) {
            throw new Rechazo(Rechazo::SECCION_NO_EXISTE);
        }

        $ahora = new DateTimeImmutable();
        $familias = $this->inscritos->familias($seccionId);
        $codigos = $this->codigosNuevos($familias, $cambiarVigentes, $ahora);
        if (!$codigos) {
            throw new Rechazo(Rechazo::NADIE_SIN_CODIGO);
        }

        $venceEn = $ahora->modify('+' . GenerarCodigo::DIAS . ' days');
        $this->codigos->guardar(array_map([$this->huella, 'de'], $codigos), $autorId, $ahora, $venceEn);

        return compact('seccion', 'familias', 'codigos', 'venceEn');
    }

    /** La clave es el id: un encargado con dos hijos en la sección recibe un solo código. */
    private function codigosNuevos(array $familias, $cambiarVigentes, DateTimeImmutable $ahora)
    {
        $codigos = [];
        foreach ($familias as $familia) {
            foreach ($familia->personas() as $persona) {
                $estado = $persona->estado($ahora);
                $leToca = $estado === Persona::SIN_CODIGO
                    || ($cambiarVigentes && $estado === Persona::CODIGO_VIGENTE);
                if ($leToca && !isset($codigos[$persona->id])) {
                    $codigos[$persona->id] = Codigo::nuevo();
                }
            }
        }

        return $codigos;
    }
}
