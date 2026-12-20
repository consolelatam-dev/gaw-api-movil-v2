<?php

namespace App\Http\Controllers;

use App\Reportes\ReportePdf;
use Illuminate\Http\Request;

class ReporteSolvenciasController extends Controller {
    const VISTAS = 'layouts.gestion.solvencia.pdf.';
    const FORMATOS = [
        'INDIVIDUAL' => ['papel' => [215.9, 140], 'porHoja' => 1, 'escala' => 1.65],
        'MULTIPLE' => ['papel' => 'Letter', 'porHoja' => 4, 'escala' => 0.95],
    ];

    public function reportePDFSolvenciasEstudiantes(Request $request) {
        try {
            $solvencias = json_decode($request->input('solvencias'), true);

            if (empty($solvencias)) {
                return response()->json(['error' => 'No hay datos para generar el PDF'], 400);
            }

            ini_set('memory_limit', '256M');
            ini_set('max_execution_time', 70);
            $formato = $this->formato();

            return (new ReportePdf($formato['papel']))->respuesta($this->partesDelPdf($solvencias, $formato), 'solvencias');
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function formato() {
        $nombre = strtoupper(Session('PARAMETROS')['FORMATO_SOLVENCIA'] ?? 'INDIVIDUAL');

        return self::FORMATOS[$nombre] ?? self::FORMATOS['INDIVIDUAL'];
    }

    private function partesDelPdf($solvencias, $formato) {
        yield view(self::VISTAS . 'encabezado', ['escala' => $formato['escala']])->render();
        foreach (array_values($solvencias) as $i => $solvencia) {
            if ($i > 0) {
                yield $i % $formato['porHoja'] === 0 ? '<pagebreak />' : view(self::VISTAS . 'corte')->render();
            }
            yield view(self::VISTAS . 'solvencia', compact('solvencia'))->render();
        }
        yield view(self::VISTAS . 'pie')->render();
    }
}
