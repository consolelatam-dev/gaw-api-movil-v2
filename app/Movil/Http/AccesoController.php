<?php

namespace App\Movil\Http;

use App\Http\Controllers\Controller;
use App\Movil\Datos\InscritosEnMySql;
use App\Movil\Nucleo\Activacion\Familia;
use App\Movil\Nucleo\Activacion\GenerarCodigo;
use App\Movil\Nucleo\Activacion\GenerarHoja;
use App\Movil\Nucleo\Activacion\Persona;
use App\Movil\Nucleo\Rechazo;
use DateTimeImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** La pantalla Gestión > Acceso a la app. Es parte de la web de gaw, no de la API. */
class AccesoController extends Controller
{
    const LETRAS_MINIMAS = 3;
    const RESULTADOS = 20;

    private $inscritos;
    private $hoja;

    public function __construct(InscritosEnMySql $inscritos, HojaDeCodigos $hoja)
    {
        $this->inscritos = $inscritos;
        $this->hoja = $hoja;
    }

    public function pantalla()
    {
        return view('layouts.gestion.accesoapp.index', [
            'ciclos' => $this->inscritos->ciclos((int) date('Y')),
            'cicloActual' => (int) date('Y'),
            'faltaCodigoDelColegio' => !config('movil.codigo_colegio'),
        ]);
    }

    public function secciones($cicloId)
    {
        return response()->json($this->inscritos->secciones($cicloId));
    }

    public function familias($seccionId)
    {
        return response()->json(array_map(function (Familia $familia) {
            return [
                'alumno' => $this->paraPantalla($familia->alumno),
                'encargados' => array_map([$this, 'paraPantalla'], $familia->encargados),
            ];
        }, $this->inscritos->familias($seccionId)));
    }

    public function buscar(Request $request)
    {
        $texto = $request->input('texto');
        if (!is_string($texto) || mb_strlen(trim($texto), 'UTF-8') < self::LETRAS_MINIMAS) {
            throw new Rechazo(Rechazo::DATOS_INVALIDOS);
        }

        return response()->json(array_map([$this, 'paraPantalla'], $this->inscritos->buscar($texto, self::RESULTADOS)));
    }

    public function generarHoja(Request $request, GenerarHoja $generarHoja, $seccionId)
    {
        return $this->pdfConCodigos(function () use ($request, $generarHoja, $seccionId) {
            $cambiarVigentes = $request->input('cambiar_vigentes') === '1';

            return $this->hoja->deSeccion($generarHoja->ejecutar($seccionId, $cambiarVigentes, $request->user()->id));
        });
    }

    public function generarCodigo(Request $request, GenerarCodigo $generarCodigo, $usuarioId)
    {
        return $this->pdfConCodigos(function () use ($request, $generarCodigo, $usuarioId) {
            $generado = $generarCodigo->ejecutar($usuarioId, $request->user()->id);
            $persona = $this->inscritos->persona($usuarioId);

            return $this->hoja->dePersona($persona, $generado['codigo'], $generado['venceEn']);
        });
    }

    /** Si el PDF falla, la transacción deshace los códigos: los papeles anteriores siguen sirviendo. */
    private function pdfConCodigos(callable $html)
    {
        if (!config('movil.codigo_colegio')) {
            throw new Rechazo(Rechazo::SIN_CODIGO_DE_COLEGIO);
        }

        $pdf = DB::transaction(function () use ($html) {
            return $this->hoja->pdf($html());
        });

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            // Trae códigos que sirven: que ni el navegador ni un intermediario guarden copia
            'Cache-Control' => 'no-store, private',
        ]);
    }

    private function paraPantalla(Persona $persona)
    {
        return [
            'id' => $persona->id,
            'nombre' => $persona->nombreDeLista(),
            'detalle' => $persona->detalle,
            'estado' => $persona->estado(new DateTimeImmutable()),
            'vence' => $persona->venceEn ? $persona->venceEn->format('d/m/Y') : null,
        ];
    }
}
