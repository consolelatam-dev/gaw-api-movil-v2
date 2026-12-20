<?php

namespace App\Movil\Nucleo\Avisos;

use App\Movil\Nucleo\Alumnos\ConsultarAlumnos;
use App\Movil\Nucleo\Inicio\ResumenDeHijo;
use App\Movil\Nucleo\Pagos\Cobro;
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

    /** @return int[] los ciclos para elegir, del más nuevo al más viejo. El actual, el del año en curso, siempre está */
    public function ciclos(DateTimeInterface $hoy)
    {
        $ciclos = $this->deudores->ciclosConAlgoVencido(ConsultarAlumnos::desdeCiclo($hoy), $hoy);
        $ciclos = array_unique(array_merge($ciclos, [(int) $hoy->format('Y')]));
        rsort($ciclos);

        return $ciclos;
    }

    /**
     * @param int|null $ciclo solo suma los cobros de ese ciclo, y quien no debe de ese ciclo no sale. null: de todos
     * @return FamiliaQueDebe[] de la que más debe a la que menos; al final, los alumnos sin encargado
     */
    public function ejecutar(DateTimeInterface $hoy, $ciclo = null)
    {
        $anio = (int) $hoy->format('Y');
        $alumnos = $this->deudores->conAlgoVencido(ConsultarAlumnos::desdeCiclo($hoy), $hoy);
        $ids = array_column($alumnos, 'id');
        $cobros = $this->pagos->cobrosDe($ids, $anio);
        $encargados = $this->deudores->encargadosDe($ids);

        $familias = $sinEncargado = [];
        foreach ($alumnos as $alumno) {
            $suyos = $ciclo === null ? $cobros[$alumno->id] : $this->delCiclo($ciclo, $cobros[$alumno->id]);
            $hijo = new ResumenDeHijo($alumno, new EstadoDePagos($suyos, $hoy));
            if (!$hijo->debe()) {
                continue; // debe de otro ciclo, o pagó entre una consulta y la otra
            }
            if (empty($encargados[$alumno->id])) {
                $sinEncargado[] = $familia = new FamiliaQueDebe();
                $familia->agregar($hijo);
                continue;
            }
            foreach ($encargados[$alumno->id] as $encargado) {
                if (!isset($familias[$encargado->id])) {
                    $familias[$encargado->id] = new FamiliaQueDebe($encargado);
                }
                $familias[$encargado->id]->agregar($hijo);
            }
        }

        return array_merge($this->porDeuda($familias), $this->porDeuda($sinEncargado));
    }

    private function delCiclo($ciclo, array $cobros)
    {
        return array_filter($cobros, function (Cobro $cobro) use ($ciclo) {
            return $cobro->ciclo === $ciclo;
        });
    }

    private function porDeuda(array $familias)
    {
        usort($familias, function (FamiliaQueDebe $una, FamiliaQueDebe $otra) {
            return $otra->centavosVencidos() <=> $una->centavosVencidos();
        });

        return $familias;
    }
}
