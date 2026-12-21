<?php

namespace App\Movil\Nucleo\Entregas;

use App\Movil\Nucleo\Cursos\ElegirInscripcion;
use App\Movil\Nucleo\Cursos\Entrega;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;
use Exception;

/** Reglas 47 a 56 de la etapa 7: el alumno entrega una tarea. */
class EntregarTarea
{
    /** Lo que /mobile anuncia desde siempre. El servidor puede tener un tope menor. */
    const MAXIMO_BYTES = 10000000;
    const EXTENSIONES = ['jpg', 'jpeg', 'png', 'bmp', 'gif', 'pdf', 'doc', 'docx', 'txt', 'xls', 'xlsx'];

    private $elegirInscripcion;
    private $entregas;
    private $almacen;

    public function __construct(ElegirInscripcion $elegirInscripcion, Entregas $entregas, Almacen $almacen)
    {
        $this->elegirInscripcion = $elegirInscripcion;
        $this->entregas = $entregas;
        $this->almacen = $almacen;
    }

    /**
     * @param ArchivoRecibido|null $archivo null si el pedido no traía archivo
     * @param int $topeDelServidor lo que deja pasar PHP en este servidor
     */
    public function ejecutar(Usuario $usuario, $tareaId, $archivo, $topeDelServidor, DateTimeInterface $ahora)
    {
        $tarea = $this->tareaQueSePuedeEntregar($usuario, $tareaId, $ahora);
        $this->revisarArchivo($archivo, min(self::MAXIMO_BYTES, $topeDelServidor));

        // Primero el archivo y después la base: nunca queda "entregada" sin archivo (regla 55)
        $direccion = $this->almacen->guardar($tarea->carpeta(), $this->nombreEnElAlmacen($archivo, $ahora), $archivo);
        try {
            $marcada = $this->entregas->marcarEntregada($tarea->asignacionId, $direccion, $archivo->tipo, $ahora);
        } catch (Exception $falla) {
            $this->almacen->borrar($direccion);
            throw $falla;
        }
        if (!$marcada) {
            $this->almacen->borrar($direccion);
            throw new Rechazo(Rechazo::YA_ENTREGADA);
        }

        return new Entrega(2, null, $ahora, $direccion);
    }

    private function tareaQueSePuedeEntregar(Usuario $usuario, $tareaId, DateTimeInterface $ahora)
    {
        $inscripcion = $this->elegirInscripcion->ejecutar($usuario, $ahora);
        $tarea = $inscripcion ? $this->entregas->tareaDelAlumno($tareaId, $usuario->id, $inscripcion) : null;
        if (!$tarea) {
            throw new Rechazo(Rechazo::TAREA_NO_ENCONTRADA);
        }
        if ($tarea->abre && $ahora < $tarea->abre) {
            throw new Rechazo(Rechazo::TODAVIA_NO_ABRE);
        }
        if ($tarea->yaEntregada()) {
            throw new Rechazo(Rechazo::YA_ENTREGADA);
        }
        if ($tarea->vence && $ahora > $tarea->vence && !$tarea->aceptaAtrasos) {
            throw new Rechazo(Rechazo::FUERA_DE_FECHA);
        }

        return $tarea;
    }

    private function revisarArchivo($archivo, $tope)
    {
        if (!$archivo) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'archivo');
        }
        if ($archivo->excedeElTope || $archivo->bytes > $tope) {
            throw Rechazo::conDatos(Rechazo::ARCHIVO_MUY_GRANDE, ['maximo_bytes' => (int) $tope]);
        }
        if ($archivo->bytes === 0 || !in_array($archivo->extensionReal, self::EXTENSIONES, true)) {
            throw new Rechazo(Rechazo::ARCHIVO_NO_ACEPTADO);
        }
    }

    /** "mi tarea.pdf" queda "mi_tarea__1797189815.pdf", como en /mobile: así no se pisa con otro del mismo nombre. */
    private function nombreEnElAlmacen(ArchivoRecibido $archivo, DateTimeInterface $ahora)
    {
        $nombre = basename(str_replace('\\', '/', $archivo->nombre));
        $punto = strrpos($nombre, '.');
        $base = $punto === false ? $nombre : substr($nombre, 0, $punto);
        $extension = $punto === false ? '.' . $archivo->extensionReal : substr($nombre, $punto);
        $base = str_replace(' ', '_', $base === '' ? 'entrega' : $base);

        return $base . '__' . $ahora->getTimestamp() . $extension;
    }
}
