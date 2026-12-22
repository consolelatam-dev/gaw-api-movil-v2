<?php

namespace App\Fotos;

use App\Movil\Http\TopeDeSubida;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * El único lugar que guarda y borra fotos de perfil y de faltas. Quedan en una carpeta pública: por eso nunca se
 * usa el nombre ni la extensión que trae el archivo. Un "foto.php" ahí adentro lo ejecutaría el servidor (S-20).
 */
class Fotos
{
    const PERFIL = 'usuarios';
    const FALTAS = 'disciplina';
    const MAXIMO_BYTES = 5242880;
    const EXTENSIONES = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png'];

    private $tope;

    public function __construct(TopeDeSubida $tope)
    {
        $this->tope = $tope;
    }

    /**
     * Las fotos de un campo, ya revisadas. Si una no se acepta, no se acepta ninguna.
     * Un texto en ese campo no es una foto: se ignora.
     *
     * @return UploadedFile[] vacío si no se eligió ninguna
     * @throws FotoRechazada
     */
    public function recibir(Request $request, $campo, $maximo = 1)
    {
        // Si el pedido pasa el tope, PHP lo vacía sin avisar: parecería que no se eligió ninguna foto
        if ($this->tope->pedidoDescartado($request->server('CONTENT_LENGTH'))) {
            throw $this->muyGrande();
        }
        $campos = $request->allFiles();
        $elegidas = isset($campos[$campo]) ? $campos[$campo] : [];
        $fotos = array_values(array_filter(is_array($elegidas) ? $elegidas : [$elegidas]));
        if (count($fotos) > $maximo) {
            throw new FotoRechazada($maximo === 1 ? 'Solo se puede subir una foto.' : "Se pueden subir $maximo fotos como máximo.");
        }
        foreach ($fotos as $foto) {
            $this->revisar($foto);
        }

        return $fotos;
    }

    /** @return string el nombre con el que quedó: es lo que se anota en la base */
    public function guardar($carpeta, UploadedFile $foto)
    {
        $nombre = str_random(40) . '.' . $this->extension($foto);
        $foto->move(public_path($carpeta), $nombre);

        return $nombre;
    }

    /** Si ya no está, no pasa nada. Un nombre con carpetas ("../index.php") no es de una foto: no se toca. */
    public function borrar($carpeta, $nombre)
    {
        $ruta = public_path($carpeta) . '/' . $nombre;
        if ($nombre && $nombre === basename($nombre) && is_file($ruta)) {
            unlink($ruta);
        }
    }

    private function revisar($foto)
    {
        if (!$foto instanceof UploadedFile) {
            throw new FotoRechazada('La foto no llegó bien. Intenta otra vez.');
        }
        if (in_array($foto->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            throw $this->muyGrande();
        }
        if (!$foto->isValid()) {
            throw new FotoRechazada('La foto no llegó completa. Intenta otra vez.');
        }
        if ($foto->getSize() > $this->maximo()) {
            throw $this->muyGrande();
        }
        if (!$this->extension($foto)) {
            throw new FotoRechazada('Solo se aceptan fotos JPG o PNG.');
        }
    }

    /** Sale del contenido, no del nombre. @return string|null null si no es JPG ni PNG */
    private function extension(UploadedFile $foto)
    {
        $datos = @getimagesize($foto->getPathname());

        return $datos && isset(self::EXTENSIONES[$datos[2]]) ? self::EXTENSIONES[$datos[2]] : null;
    }

    private function maximo()
    {
        return min(self::MAXIMO_BYTES, $this->tope->bytes());
    }

    private function muyGrande()
    {
        return new FotoRechazada('La foto es muy grande. El máximo es ' . round($this->maximo() / 1048576, 1) . ' MB.');
    }
}
