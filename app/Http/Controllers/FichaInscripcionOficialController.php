<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\FichaInscripciones;
use App\CicloGrados;
use App\Recibos;
use Hashids;
use Carbon\Carbon;

class FichaInscripcionOficialController extends Controller
{
    public function getFichaTemplateWord($id){
        $moneda = new \NumberFormatter('es_GT', \NumberFormatter::CURRENCY);
        $ficha               = FichaInscripciones::with('estudiante', 'ciclo_grado','registro')->find(Hashids::decode($id))[0];
        $estudiante          = $ficha->estudiante;
        $carnet              = $estudiante->carnet ?: '';
        $registro            = $ficha->registro;
        $imprimirFicha       = false;
        $noReciboInscripcion = "1";
        $valorInscripcion    = "0";
        $mensualidad         = "0";
        $fechaInscripcion    = "01/01/2018";

        $ciclogrado             = CicloGrados::with('ciclo', 'grado', 'seccion')->find($ficha->ciclo_grado_id);
        $ficharecibos           = Recibos::with('cajasesion', 'detalle')->where('estado', 1)->where('ficha_inscripcion_id', $ficha->id)->get();

        foreach ($ficharecibos as $key => $value) {
            foreach($value->detalle as $inscripcion){
                if($inscripcion['ficha_cargo']['cargo']){
                    if($inscripcion['ficha_cargo']['cargo']['tipo_cargo'] === 2){
                        $imprimirFicha       = true;
                        $noReciboInscripcion = $value->no_recibo;
                        $valorInscripcion    = $moneda->formatCurrency($inscripcion['monto'], 'GTQ');
                        $fechaInscripcion    = Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->format('d/m/Y');
                        break;
                    }
                }
            }

            foreach($value->detalle as $mes){
                if($mes['ficha_cargo']['cargo_grado']){
                    if($mes['ficha_cargo']['cargo_grado']['cargo']){
                        if($mes['ficha_cargo']['cargo_grado']['cargo']['tipo_cargo'] === 1){
                            $mensualidad = $moneda->formatCurrency($mes['monto'], 'GTQ');
                            break;
                        }
                    }
                }
            }
        }

        if(!$imprimirFicha){
            return 'Aun no se ha pagado la inscripción.';
        }

        $data = array(
            $estudiante->last_name,
            $estudiante->first_name,
            $estudiante->full_address,
            $estudiante->telefonos,
            Carbon::createFromFormat('Y-m-d', $estudiante->fecha_nacimiento)->format('d/m/Y'),
            $estudiante->edad,
            $ciclogrado->grado->nombre,
            $ciclogrado->grado->descripcion_nivel,
            $ciclogrado->seccion->letra,
            $ciclogrado->grado->descripcion_nivel,
            $noReciboInscripcion,
            $valorInscripcion,
            $mensualidad,
            $fechaInscripcion,
            $estudiante->mother() ? $estudiante->mother()->nombre_completo : '',
            $estudiante->father() ? $estudiante->father()->nombre_completo : '',
            $estudiante->manager() ? $estudiante->manager()->nombre_completo : '',
            $estudiante->manager() ? $estudiante->manager()->full_address : '',
            $estudiante->manager() ? $estudiante->manager()->telefonos : '',
            $estudiante->descriptionRelationship() ?: '',
            $estudiante->manager() ? ($estudiante->manager()->email ?: '') : '',
            $registro->short_name
        );
        
        $path = public_path() . "/templates/ficha_s21_guate.docx";        
        $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($path);
        //$templateProcessor->setValue('last-name-student', 'Lapoyeu Bac');
        $templateProcessor->setValue(array(
            'last_name_student', 
            'first_name_student',
            'address_student',
            'phones_student',
            'born_student',
            'age_student',
            'carer_student',
            'level_carer_student',
            'section_carer_student',
            'working_day',
            'number',
            'mount',
            'ppm',
            'created_at',
            'mother',
            'father',
            'manager',
            'address_manager',
            'phones_manager',
            'relationship',
            'email_manager',
            'by_employee'), $data);

        $export_file = public_path("$estudiante->first_name.docx");

        $templateProcessor->saveAs($export_file);
        return response()->download($export_file)->deleteFileAfterSend(true);
    }
}
