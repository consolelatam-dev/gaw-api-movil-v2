<?php

namespace App\Reportes;

use Mpdf\Mpdf;

/** Calcula letra y anchos para que los cursos entren en una hoja carta horizontal sin partir palabras. */
class ColumnasDeCursos
{
    const PUNTOS = 6.5;
    const PUNTOS_NOTA = 8.5;
    const ANCHO_HOJA = 255.4;
    /** Milímetros de aire entre un curso y otro. */
    const AIRE = 0.9;
    const NUMERO = 3;
    const ESTUDIANTE = 19;
    const ESTUDIANTE_ANGOSTO = 15;

    private $medidor;
    private $anchoNota;

    /** $notaMasAncha: la nota más larga que puede salir, para que ninguna columna la parta. */
    public function __construct($notaMasAncha = '100')
    {
        $this->medidor = new Mpdf(['mode' => 'c', 'tempDir' => ReportePdf::carpetaTemporal()]);
        $this->medidor->SetFont('helvetica', 'B', self::PUNTOS_NOTA);
        $this->anchoNota = $this->medidor->GetStringWidth($notaMasAncha);
        $this->medidor->SetFont('helvetica', 'B', self::PUNTOS);
    }

    /** Letra en puntos y anchos en porcentaje. Si los cursos no entran, achica Estudiante y después la letra. */
    public function medir(array $nombres)
    {
        $palabras = array_map([$this, 'palabraMasAncha'], $nombres);
        $letra = self::PUNTOS;
        $estudiante = self::ESTUDIANTE;
        $anchos = $this->necesarios($palabras, $letra);
        if (array_sum($anchos) > $this->disponible($estudiante)) {
            $estudiante = self::ESTUDIANTE_ANGOSTO;
        }
        while (array_sum($anchos) > $this->disponible($estudiante) && $letra > 1) {
            $letra = round($letra - 0.1, 1);
            $anchos = $this->necesarios($palabras, $letra);
        }

        return ['letra' => $letra, 'estudiante' => $estudiante, 'anchos' => $this->repartir($anchos, $estudiante)];
    }

    private function necesarios(array $palabras, $letra)
    {
        return array_map(function ($palabra) use ($letra) {
            return max($palabra * $letra / self::PUNTOS, $this->anchoNota) + self::AIRE;
        }, $palabras);
    }

    private function repartir(array $anchos, $estudiante)
    {
        $total = array_sum($anchos);

        return array_map(function ($ancho) use ($total, $estudiante) {
            return round($ancho / $total * (100 - self::NUMERO - $estudiante), 3);
        }, $anchos);
    }

    /** Un guion también permite cambiar de renglón: "Lecto-escritura" cuenta como dos palabras. */
    private function palabraMasAncha($nombre)
    {
        return max(array_map([$this->medidor, 'GetStringWidth'], preg_split('/\s+|(?<=-)/u', $nombre)));
    }

    private function disponible($estudiante)
    {
        return self::ANCHO_HOJA * (100 - self::NUMERO - $estudiante) / 100;
    }
}
