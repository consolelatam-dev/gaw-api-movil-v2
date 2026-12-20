<?php

namespace App\Reportes;

/** Calcula las notas y los promedios que se imprimen en la boleta de un estudiante. */
class BoletaDeNotas
{
    const NUMEROS = ['I', 'II', 'III', 'IV'];
    /** El promedio considerado usa, como máximo, los tres primeros bimestres. */
    const BIMESTRES_CONSIDERADOS = 3;

    /** Con más cursos que estos, las filas van más juntas para no llegar a las observaciones y la firma. */
    const CURSOS_CON_FILAS_AMPLIAS = 14;

    private $estudiante;
    private $decimales;
    private $cantidadBimestres;

    public function __construct(array $estudiante, $conDecimales)
    {
        $this->estudiante = $estudiante;
        $this->decimales = $conDecimales ? 2 : 0;
        $this->cantidadBimestres = (int) $estudiante['grado']['cantidad_ingreso_notas'];
    }

    public function bimestres()
    {
        return array_slice(self::NUMEROS, 0, $this->cantidadBimestres);
    }

    public function cursos()
    {
        return array_map(function ($nota) {
            $notas = array_slice($this->cuatroNotas($nota), 0, $this->cantidadBimestres);

            return [
                'curso' => $nota['curso'],
                'notas' => $notas,
                'promedio' => $this->promediar($notas),
                'recuperacion' => $this->redondear($nota['recuperacion']),
            ];
        }, $this->estudiante['notas']);
    }

    /** Seminario y Práctica Supervisada: siempre cuatro fases y sin promedio. */
    public function fases()
    {
        return array_map(function ($nota) {
            return ['curso' => $nota['curso'], 'notas' => $this->cuatroNotas($nota)];
        }, isset($this->estudiante['notas_especiales']) ? $this->estudiante['notas_especiales'] : []);
    }

    public function tieneMuchosCursos()
    {
        return count($this->estudiante['notas']) + count($this->fases()) > self::CURSOS_CON_FILAS_AMPLIAS;
    }

    public function promediosPorBimestre()
    {
        return array_slice($this->promediosDeLosCuatro(), 0, $this->cantidadBimestres);
    }

    public function promedioConsiderado()
    {
        $cantidad = $this->cantidadBimestres >= self::BIMESTRES_CONSIDERADOS ? self::BIMESTRES_CONSIDERADOS : 2;

        return $this->promediar(array_slice($this->promediosDeLosCuatro(), 0, $cantidad));
    }

    private function promediosDeLosCuatro()
    {
        $notas = array_map([$this, 'cuatroNotas'], $this->estudiante['notas']);

        return array_map(function ($bimestre) use ($notas) {
            return $this->promediar(array_column($notas, $bimestre));
        }, array_keys(self::NUMEROS));
    }

    private function cuatroNotas($nota)
    {
        return array_map([$this, 'redondear'], [$nota['nota1'], $nota['nota2'], $nota['nota3'], $nota['nota4']]);
    }

    private function promediar(array $notas)
    {
        return count($notas) > 0 ? $this->redondear(array_sum($notas) / count($notas)) : 0;
    }

    private function redondear($nota)
    {
        return round($nota, $this->decimales);
    }
}
