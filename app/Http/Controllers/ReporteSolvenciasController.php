<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReporteSolvenciasController extends Controller {
    public function reportePDFSolvenciasEstudiantes(Request $request) {
        try {
            $request->validate([
                'solvencias' => 'required|json',
            ]);

            $solvencias = json_decode($request->input('solvencias'), true);

            if (empty($solvencias)) {
                return response()->json(['error' => 'No hay datos para generar el PDF'], 400);
            }

            $view = view('layouts.gestion.solvencia.pdfsolvenciasestudiantes', compact('solvencias'))->render();

            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $pdf = new Dompdf($options);
            $pdf->loadHtml($view);
            $pdf->setPaper([0, 0, 612, 396.85], 'portrait');
            $pdf->render();

            return response($pdf->output(), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="archivo.pdf"');
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}