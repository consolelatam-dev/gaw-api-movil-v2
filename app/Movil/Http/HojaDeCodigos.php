<?php

namespace App\Movil\Http;

use App\Establecimiento\ParametrosPorNivel;
use App\Movil\Datos\InscritosEnMySql;
use App\Movil\Nucleo\Activacion\Persona;
use App\Parametros;
use DateTimeImmutable;
use DateTimeInterface;
use Dompdf\Dompdf;

/** Arma los papeles para recortar: el alumno a la izquierda y su encargado a la derecha. */
class HojaDeCodigos
{
    const FILAS_POR_PAGINA = 5;

    /** @param array $hoja lo que devuelve GenerarHoja */
    public function deSeccion(array $hoja)
    {
        $seccion = $hoja['seccion'];

        return $this->html(
            "$seccion->nombre, $seccion->ciclo",
            $this->filas($hoja),
            $hoja['venceEn'],
            $seccion->nivel
        );
    }

    public function dePersona(Persona $persona, $codigo, DateTimeInterface $venceEn)
    {
        $filas = [[$this->papel($persona, $persona->detalle, $codigo), null]];

        return $this->html($persona->nombreCompleto(), $filas, $venceEn, $persona->nivel);
    }

    public function pdf($html)
    {
        $pdf = new Dompdf();
        $pdf->loadHtml($html);
        $pdf->setPaper('letter');
        $pdf->render();

        return $pdf->output();
    }

    private function html($titulo, array $filas, DateTimeInterface $venceEn, $nivel)
    {
        return view('layouts.gestion.accesoapp.hoja', [
            'titulo' => $titulo,
            'paginas' => array_chunk($filas, self::FILAS_POR_PAGINA),
            'vence' => $venceEn->format('d/m/Y'),
            'colegio' => ParametrosPorNivel::aplicar(Parametros::getAll(), $nivel)->get('ESTABLECIMIENTO'),
            'codigoDelColegio' => config('movil.codigo_colegio'),
        ])->render();
    }

    private function filas(array $hoja)
    {
        $hijos = $this->hijosPorEncargado($hoja['familias']);
        $yaSalio = [];
        $filas = [];

        foreach ($hoja['familias'] as $familia) {
            $alumno = $familia->alumno;
            $izquierda = [$this->casilla($alumno, $hoja['seccion']->nombre, $hoja['codigos'])];
            $derecha = [];
            foreach ($familia->encargados as $encargado) {
                $derecha[] = isset($yaSalio[$encargado->id], $hoja['codigos'][$encargado->id])
                    ? $this->nota($encargado, 'Su papel está junto al de ' . $yaSalio[$encargado->id])
                    : $this->casilla($encargado, $this->encargadoDe($hijos[$encargado->id]), $hoja['codigos']);
                $yaSalio += [$encargado->id => $alumno->nombres];
            }
            $filas = array_merge($filas, $this->emparejar($izquierda, $derecha));
        }

        return $filas;
    }

    /** Con dos encargados salen dos filas. Las que no llevan ningún código no gastan papel. */
    private function emparejar(array $izquierda, array $derecha)
    {
        $filas = [];
        for ($i = 0; $i < max(count($izquierda), count($derecha)); $i++) {
            $fila = [$izquierda[$i] ?? null, $derecha[$i] ?? null];
            if (isset($fila[0]['codigo']) || isset($fila[1]['codigo'])) {
                $filas[] = $fila;
            }
        }

        return $filas;
    }

    private function hijosPorEncargado(array $familias)
    {
        $hijos = [];
        foreach ($familias as $familia) {
            foreach ($familia->encargados as $encargado) {
                $hijos[$encargado->id][] = $familia->alumno;
            }
        }

        return $hijos;
    }

    /** Con varios hijos van solo los nombres, para que quepan en el papel. */
    private function encargadoDe(array $hijos)
    {
        return InscritosEnMySql::encargadoDe(array_map(function (Persona $hijo) use ($hijos) {
            return count($hijos) > 1 ? $hijo->nombres : $hijo->nombreCompleto();
        }, $hijos));
    }

    private function casilla(Persona $persona, $detalle, array $codigos)
    {
        if (isset($codigos[$persona->id])) {
            return $this->papel($persona, $detalle, $codigos[$persona->id]);
        }
        $activa = $persona->estado(new DateTimeImmutable()) === Persona::CUENTA_ACTIVA;

        return $this->nota($persona, $activa ? 'Ya activó su cuenta' : 'Ya tiene un código vigente');
    }

    private function papel(Persona $persona, $detalle, $codigo)
    {
        return ['nombre' => $persona->nombreCompleto(), 'detalle' => $detalle, 'codigo' => $codigo];
    }

    private function nota(Persona $persona, $nota)
    {
        return ['nombre' => $persona->nombreCompleto(), 'nota' => $nota];
    }
}
