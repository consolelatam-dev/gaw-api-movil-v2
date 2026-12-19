<?php

namespace App\Movil\Nucleo\Avisos;

use App\Movil\Nucleo\Alumnos\ConsultarAlumnos;
use App\Movil\Nucleo\Inicio\ResumenDeHijo;
use App\Movil\Nucleo\Pagos\EstadoDePagos;
use App\Movil\Nucleo\Pagos\Pagos;
use DateTimeInterface;

/** Lo vencido de todo el colegio, agrupado por la persona a la que se le avisa. */
class VerQuienDebe
{
    private $deudores;
    private $pagos;

    public function __construct(Deudores $deudores, Pagos $pagos)
    {
        $this->deudores = $deudores;
        $this->pagos = $pagos;
    }

    /** @return FamiliaQueDebe[] de la que más debe a la que menos; al final, los alumnos sin encargado */
    public function ejecutar(DateTimeInterface $hoy)
    {
        $anio = (int) $hoy->format('Y');
        $candidatos = $this->deudores->conAlgoVencido(ConsultarAlumnos::desdeCiclo($hoy), $hoy);
        $ids = array_map(function (array $candidato) {
            return $candidato['alumno']->id;
        }, $candidatos);
        $cobros = $this->pagos->cobrosDe($ids, $anio);
        $encargados = $this->deudores->encargadosDe($ids);

        $familias = $sinEncargado = [];
        foreach ($candidatos as $candidato) {
            $alumno = $candidato['alumno'];
            $hijo = new ResumenDeHijo($alumno, new EstadoDePagos($cobros[$alumno->id], $hoy));
            $deEsteAnio = $candidato['ciclo'] >= $anio;
            if (!$hijo->debe()) {
                continue; // pagó entre una consulta y la otra
            }
            if (empty($encargados[$alumno->id])) {
                $sinEncargado[] = $familia = new FamiliaQueDebe();
                $familia->agregar($hijo, $deEsteAnio);
                continue;
            }
            foreach ($encargados[$alumno->id] as $encargado) {
                if (!isset($familias[$encargado->id])) {
                    $familias[$encargado->id] = new FamiliaQueDebe($encargado);
                }
                $familias[$encargado->id]->agregar($hijo, $deEsteAnio);
            }
        }

        return array_merge($this->porDeuda($familias), $this->porDeuda($sinEncargado));
    }

    private function porDeuda(array $familias)
    {
        usort($familias, function (FamiliaQueDebe $una, FamiliaQueDebe $otra) {
            return $otra->centavosVencidos() <=> $una->centavosVencidos();
        });

        return $familias;
    }
}
