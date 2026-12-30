<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Chat\Mensaje;
use App\Movil\Nucleo\Chat\PaginaDeMensajes;
use App\Movil\Nucleo\Chat\Revision\AlumnoEncontrado;
use App\Movil\Nucleo\Chat\Revision\BuscarParaRevisar;
use App\Movil\Nucleo\Chat\Revision\ConversacionRevisable;
use App\Movil\Nucleo\Chat\Revision\RevisarConversacion;
use App\Movil\Nucleo\Chat\Revision\Revision;
use DateTimeImmutable;
use Illuminate\Http\Request;

class RevisionDeChatsController
{
    const FECHA = 'd/m/Y H:i';

    public function pantalla()
    {
        return view('layouts.gestion.revisionchats.index', [
            'encendido' => config('movil.chat'),
            'motivoMinimo' => RevisarConversacion::MOTIVO_MINIMO,
            'motivoMaximo' => RevisarConversacion::MOTIVO_MAXIMO,
        ]);
    }

    public function alumnos(Request $request, BuscarParaRevisar $buscar)
    {
        return response()->json(array_map(function (AlumnoEncontrado $alumno) {
            return [
                'id' => $alumno->id,
                'nombre' => $alumno->nombre,
                'carnet' => $alumno->carnet,
                'de_baja' => $alumno->deBaja,
                'conversaciones' => $alumno->conversaciones,
            ];
        }, $buscar->alumnos($request->query('texto'))));
    }

    public function conversaciones(BuscarParaRevisar $buscar, $alumnoId)
    {
        return response()->json(array_map(function (ConversacionRevisable $chat) {
            return [
                'id' => $chat->id,
                'curso' => $chat->curso,
                'grado' => $chat->grado,
                'ciclo' => $chat->ciclo,
                'docente' => $chat->docente,
                'mensajes' => $chat->mensajes,
                'ultimo' => $chat->ultimoEn->format(self::FECHA),
                'revisiones' => array_map(function (Revision $revision) {
                    return [
                        'quien' => $revision->administrador,
                        'motivo' => $revision->motivo,
                        'fecha' => $revision->fecha->format(self::FECHA),
                    ];
                }, $chat->revisiones),
            ];
        }, $buscar->conversaciones($alumnoId)));
    }

    public function abrir(Request $request, RevisarConversacion $revisar, $chatId)
    {
        $abierta = $revisar->abrir($request->user()->id, $chatId, $request->input('motivo'), new DateTimeImmutable());

        return $this->mensajes($abierta['pagina'], $abierta['alumno'], ['revision' => $abierta['revision']]);
    }

    public function anteriores(Request $request, RevisarConversacion $revisar, $revisionId)
    {
        $vista = $revisar->anteriores(
            $request->user()->id, $revisionId, $request->query('antes_de'), new DateTimeImmutable()
        );

        return $this->mensajes($vista['pagina'], $vista['alumno']);
    }

    private function mensajes(PaginaDeMensajes $pagina, $alumnoId, array $extra = [])
    {
        // Es una conversación privada: que el navegador no guarde copia
        return response()->json($extra + [
            'mensajes' => array_map(function (Mensaje $mensaje) use ($alumnoId) {
                return [
                    'id' => $mensaje->id,
                    'de' => $mensaje->autorId === $alumnoId ? 'alumno' : 'docente',
                    'texto' => $mensaje->texto,
                    'fecha' => $mensaje->fecha->format(self::FECHA),
                ];
            }, $pagina->mensajes),
            'hay_mas' => $pagina->hayMas,
        ], 200, ['Cache-Control' => 'no-store, private']);
    }
}
