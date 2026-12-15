<?php

namespace App\Reportes;

use OpenSpout\Writer\Common\Creator\Style\StyleBuilder;
use OpenSpout\Writer\Common\Creator\WriterEntityFactory;

class ConsolidadoNotasExcel
{
    const REPROBADO = 'D26A5C';
    const APROBADO = '46C37B';
    const SECCION = 'CDEFDB';

    private $conDecimales;

    public function __construct($conDecimales)
    {
        $this->conDecimales = $conDecimales;
    }

    public function respuesta(array $secciones, $titulo, $nombre)
    {
        $archivo = tempnam(storage_path('app'), 'consolidado');
        $this->escribir($archivo, $secciones, $titulo);

        return response()->download($archivo, $nombre . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function escribir($archivo, array $secciones, $titulo)
    {
        $excel = WriterEntityFactory::createXLSXWriter();
        $excel->openToFile($archivo);
        $negrita = (new StyleBuilder())->setFontBold()->build();
        $excel->addRow(WriterEntityFactory::createRowFromArray([$titulo], $negrita));
        $excel->addRow(WriterEntityFactory::createRowFromArray(['No.', 'Grado'], $negrita));
        foreach ($secciones as $seccion) {
            $this->escribirSeccion($excel, $seccion, $negrita);
        }
        $excel->close();
    }

    private function escribirSeccion($excel, array $seccion, $negrita)
    {
        $fondo = (new StyleBuilder())->setBackgroundColor(self::SECCION)->build();
        $excel->addRow(WriterEntityFactory::createRow([
            WriterEntityFactory::createCell(''),
            WriterEntityFactory::createCell($seccion['nombre'], $fondo),
        ]));
        $cursos = array_column($seccion['cursos'], 'curso');
        $excel->addRow(WriterEntityFactory::createRowFromArray(array_merge(['', 'Estudiantes'], $cursos, ['Promedio']), $negrita));
        foreach ($seccion['estudiantes'] as $estudiante) {
            $excel->addRow($this->filaDeEstudiante($estudiante, count($seccion['cursos'])));
        }
    }

    private function filaDeEstudiante(array $estudiante, $totalCursos)
    {
        $celdas = [WriterEntityFactory::createCell(''), WriterEntityFactory::createCell($estudiante['nombre'])];
        $suma = 0;
        foreach ($estudiante['notas'] as $nota) {
            $valor = $this->redondear($nota['nota']);
            $suma += $valor;
            $celdas[] = $this->celdaDeNota($valor);
        }
        $celdas[] = $this->celdaDeNota($this->redondear($totalCursos > 0 ? $suma / $totalCursos : 0));

        return WriterEntityFactory::createRow($celdas);
    }

    private function celdaDeNota($valor)
    {
        $color = $valor <= 60 ? self::REPROBADO : self::APROBADO;

        return WriterEntityFactory::createCell($valor, (new StyleBuilder())->setBackgroundColor($color)->build());
    }

    private function redondear($valor)
    {
        return $this->conDecimales ? round($valor, 2) : round($valor);
    }
}
