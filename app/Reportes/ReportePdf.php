<?php

namespace App\Reportes;

use Mpdf\HTMLParserMode;
use Mpdf\Mpdf;

class ReportePdf
{
    private $formato;

    public function __construct($formato = 'A4-L')
    {
        $this->formato = $formato;
    }

    /** Con $espacioMinimo (en mm), una parte que no tiene ese lugar en la hoja empieza en la siguiente. */
    public function respuesta($partesHtml, $nombre, $espacioMinimo = 0)
    {
        $pdf = new Mpdf(['mode' => 'c', 'format' => $this->formato, 'tempDir' => self::carpetaTemporal()]);
        $pdf->simpleTables = true;
        $pdf->packTableData = true;
        $pdf->SetBasePath(public_path() . '/');
        $modo = HTMLParserMode::DEFAULT_MODE;
        foreach ($partesHtml as $html) {
            if ($pdf->page > 0 && $pdf->PageBreakTrigger - $pdf->y < $espacioMinimo) {
                $pdf->AddPage();
            }
            $pdf->WriteHTML($html, $modo);
            $modo = HTMLParserMode::HTML_BODY;
        }

        return response($pdf->Output('', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . str_replace('"', '', $nombre) . '.pdf"',
        ]);
    }

    public static function carpetaTemporal()
    {
        $carpeta = storage_path('app/mpdf');
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0775, true);
        }

        return $carpeta;
    }
}
