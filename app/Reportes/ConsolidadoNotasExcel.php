<?php

namespace App\Reportes;

use OpenSpout\Common\Entity\Style\Border;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Writer\Common\Creator\Style\BorderBuilder;
use OpenSpout\Writer\Common\Creator\Style\StyleBuilder;
use OpenSpout\Writer\Common\Creator\WriterEntityFactory;

class ConsolidadoNotasExcel
{
    const ALTO_DE_FILA = 24;
    const ANCHO_NUMERO = 6;
    const ANCHO_MINIMO_ESTUDIANTE = 40;
    const ANCHO_MINIMO_CURSO = 12;

    private $conDecimales;
    private $estilos;

    public function __construct($conDecimales)
    {
        $this->conDecimales = $conDecimales;
        $this->estilos = $this->crearEstilos();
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
        $excel->setDefaultRowHeight(self::ALTO_DE_FILA);
        $excel->openToFile($archivo);
        foreach ($this->anchos($secciones) as $columna => $ancho) {
            $excel->setColumnWidth($ancho, $columna);
        }
        $excel->addRow(WriterEntityFactory::createRowFromArray([$titulo], $this->estilos['titulo']));
        $this->dejarFilaVacia($excel);
        $fila = 3;
        foreach ($secciones as $seccion) {
            $fila = $this->escribirSeccion($excel, $seccion, $fila);
        }
        $excel->close();
    }

    /** Todas las secciones comparten las columnas: cada una mide lo que necesita su texto más largo. */
    private function anchos(array $secciones)
    {
        $anchos = [1 => self::ANCHO_NUMERO, 2 => self::ANCHO_MINIMO_ESTUDIANTE];
        foreach ($secciones as $seccion) {
            foreach ($seccion['estudiantes'] as $estudiante) {
                $anchos[2] = max($anchos[2], mb_strlen($estudiante['nombre']));
            }
            foreach ($this->encabezados($seccion) as $indice => $curso) {
                $columna = $indice + 3;
                $actual = isset($anchos[$columna]) ? $anchos[$columna] : self::ANCHO_MINIMO_CURSO;
                $anchos[$columna] = max($actual, $this->anchoEnDosRenglones($curso));
            }
        }

        return $anchos;
    }

    /** La mitad del texto, más un margen porque los renglones se cortan entre palabras. */
    private function anchoEnDosRenglones($texto)
    {
        return ceil(mb_strlen($texto) / 2) + 4;
    }

    private function encabezados(array $seccion)
    {
        return array_merge(array_column($seccion['cursos'], 'curso'), ['Promedio']);
    }

    /** Devuelve el número de fila donde empieza la sección siguiente. */
    private function escribirSeccion($excel, array $seccion, $fila)
    {
        $encabezados = $this->encabezados($seccion);
        $totalCursos = count($seccion['cursos']);
        $nombre = array_merge(['', $seccion['nombre']], array_fill(0, $totalCursos + 1, ''));
        $excel->mergeCells([1, $fila], [$totalCursos + 2, $fila]);
        $excel->addRow(WriterEntityFactory::createRowFromArray($nombre, $this->estilos['seccion']));
        $excel->addRow(WriterEntityFactory::createRowFromArray(array_merge(['No.', 'Estudiantes'], $encabezados), $this->estilos['encabezado']));
        foreach ($seccion['estudiantes'] as $indice => $estudiante) {
            $excel->addRow($this->filaDeEstudiante($indice + 1, $estudiante, $totalCursos));
        }
        $this->dejarFilaVacia($excel);

        return $fila + count($seccion['estudiantes']) + 3;
    }

    private function dejarFilaVacia($excel)
    {
        $excel->addRow(WriterEntityFactory::createRowFromArray(['']));
    }

    private function filaDeEstudiante($numero, array $estudiante, $totalCursos)
    {
        $celdas = [
            WriterEntityFactory::createCell($numero, $this->estilos['numero']),
            WriterEntityFactory::createCell($estudiante['nombre'], $this->estilos['estudiante']),
        ];
        $suma = 0;
        foreach ($estudiante['notas'] as $nota) {
            $valor = NotaDeReporte::mostrar($nota['nota'], $this->conDecimales);
            $suma += $valor;
            $celdas[] = $this->celdaDeNota($valor);
        }
        $promedio = $totalCursos > 0 ? $suma / $totalCursos : 0;
        $celdas[] = $this->celdaDeNota(NotaDeReporte::mostrar($promedio, $this->conDecimales));

        return WriterEntityFactory::createRow($celdas);
    }

    private function celdaDeNota($valor)
    {
        return WriterEntityFactory::createCell($valor, $this->estilos[NotaDeReporte::aprueba($valor) ? 'aprobada' : 'reprobada']);
    }

    private function crearEstilos()
    {
        $centro = CellAlignment::CENTER;

        return [
            'titulo' => (new StyleBuilder())->setFontBold()->setFontSize(16)->setFontColor('2F75B5')->build(),
            'seccion' => (new StyleBuilder())->setFontBold()->setFontColor('FFFFFF')->setBackgroundColor('2F75B5')->build(),
            'encabezado' => $this->celda()->setFontBold()->setFontSize(9)->setFontColor('1F4E78')->setBackgroundColor('DDEBF7')
                ->setShouldWrapText()->setCellAlignment($centro)->build(),
            'numero' => $this->celda()->setCellAlignment($centro)->build(),
            'estudiante' => $this->celda()->build(),
            'aprobada' => $this->celda()->setFontColor('1B7F4B')->setBackgroundColor('E3F4EA')->setCellAlignment($centro)->build(),
            'reprobada' => $this->celda()->setFontBold()->setFontColor('C0392B')->setBackgroundColor('FBE3DF')->setCellAlignment($centro)->build(),
        ];
    }

    private function celda()
    {
        $gris = '9DB8C7';
        $fino = Border::WIDTH_THIN;
        $borde = (new BorderBuilder())->setBorderTop($gris, $fino)->setBorderBottom($gris, $fino)
            ->setBorderLeft($gris, $fino)->setBorderRight($gris, $fino)->build();

        return (new StyleBuilder())->setBorder($borde);
    }
}
