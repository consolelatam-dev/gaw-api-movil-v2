<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReporteSolvenciasController extends Controller {
    public function reportePDFSolvenciasEstudiantes(Request $request) {
        try {
            $solvencias = json_decode($request->input('solvencias'), true);

            if (empty($solvencias)) {
                return response()->json(['error' => 'No hay datos para generar el PDF'], 400);
            }

            $formato = strtoupper(Session('PARAMETROS')['FORMATO_SOLVENCIA'] ?? 'INDIVIDUAL');

            if ($formato === 'MULTIPLE') {
                $vista = 'layouts.gestion.solvencia.pdfsolvencias_multiple';
                $papel = 'legal';
            } else {
                $vista = 'layouts.gestion.solvencia.pdfsolvenciasestudiantes';
                $papel = [0, 0, 612, 396.85];
            }

            $view = view($vista, compact('solvencias'))->render();

            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $pdf = new Dompdf($options);
            $pdf->loadHtml($view);
            $pdf->setPaper($papel, 'portrait');
            $pdf->render();

            return response($pdf->output(), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="archivo.pdf"');
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}