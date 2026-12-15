<?php

namespace App\Reportes;

use Mpdf\HTMLParserMode;
use Mpdf\Mpdf;

class ConsolidadoNotasPdf
{
    public function respuesta($partesHtml, $nombre)
    {
        $pdf = new Mpdf(['mode' => 'c', 'format' => 'A4-L', 'tempDir' => $this->carpetaTemporal()]);
        $pdf->simpleTables = true;
        $pdf->packTableData = true;
        $pdf->SetBasePath(public_path() . '/');
        $modo = HTMLParserMode::DEFAULT_MODE;
        foreach ($partesHtml as $html) {
            $pdf->WriteHTML($html, $modo);
            $modo = HTMLParserMode::HTML_BODY;
        }

        return response($pdf->Output('', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . str_replace('"', '', $nombre) . '.pdf"',
        ]);
    }

    private function carpetaTemporal()
    {
        $carpeta = storage_path('app/mpdf');
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0775, true);
        }

        return $carpeta;
    }
}
