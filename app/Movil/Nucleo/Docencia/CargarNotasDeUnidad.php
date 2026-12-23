<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Notas\NotasPorUnidad;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Reglas 13 a 23 de la etapa 6: el docente carga o corrige las notas de una unidad de su clase. */
class CargarNotasDeUnidad
{
    private $elegirCiclo;
    private $carga;

    public function __construct(ElegirCiclo $elegirCiclo, CargaDeNotas $carga)
    {
        $this->elegirCiclo = $elegirCiclo;
        $this->carga = $carga;
    }

    /**
     * @param array $pedido el cuerpo JSON, como llegó
     * @return ClaseConNotas como quedó
     */
    public function ejecutar(Usuario $usuario, $claseId, $unidad, array $pedido, DateTimeInterface $ahora)
    {
        $ciclo = $this->elegirCiclo->ejecutar($usuario, $ahora);
        $notas = PedidoDeNotas::leer($pedido);

        return $this->carga->transaccion(function () use ($usuario, $ciclo, $claseId, $unidad, $notas, $ahora) {
            $clase = $ciclo ? $this->carga->claseBloqueada($usuario->id, $ciclo, $claseId) : null;
            if (!$clase) {
                throw new Rechazo(Rechazo::CLASE_NO_ENCONTRADA);
            }
            $unidad = $this->unidadDelGrado($clase, $unidad);
            if ($clase->cerrada()) {
                throw new Rechazo(Rechazo::NOTAS_CERRADAS);
            }
            $cambios = $this->cambios($clase, $unidad, $notas);
            if ($cambios) {
                $this->carga->guardar($clase, $unidad, $cambios, $ahora);
            }

            return $this->comoQuedo($clase, $unidad, $cambios);
        });
    }

    /** Regla 15: cualquiera, sin orden, mientras el grado la tenga (3 o 4). Un curso especial siempre tiene 4. */
    private function unidadDelGrado(ClaseConNotas $clase, $unidad)
    {
        $unidad = (int) $unidad;
        if ($unidad < 1 || $unidad > $clase->unidades) {
            throw new Rechazo(Rechazo::UNIDAD_NO_ENCONTRADA);
        }

        return $unidad;
    }

    /**
     * Reglas 19 y 21: solo alumnos activos de la clase, y ninguno con una nota distinta de la que veía el docente.
     * Repetir la nota que ya tiene no es un choque: así un reintento después de un corte no falla.
     *
     * @return array [AlumnoConNotas, nota nueva]
     */
    private function cambios(ClaseConNotas $clase, $unidad, array $notas)
    {
        $porId = [];
        foreach ($clase->alumnos as $deAlumno) {
            $porId[$deAlumno->alumno->id] = $deAlumno;
        }

        $cambios = [];
        $cambiadas = [];
        foreach ($notas as $alumnoId => $pedida) {
            if (!isset($porId[$alumnoId])) {
                throw Rechazo::conDatos(Rechazo::ALUMNO_NO_ENCONTRADO, ['alumno' => $alumnoId]);
            }
            $actual = $porId[$alumnoId]->notas->notas[$unidad - 1];
            if ($actual === $pedida['nota']) {
                continue;
            }
            // La clase puede estar abierta solo para alguien que se inscribió después: lo finalizado no se cambia
            if ($porId[$alumnoId]->cerrada) {
                throw new Rechazo(Rechazo::NOTAS_CERRADAS);
            }
            if ($actual !== $pedida['anterior']) {
                $cambiadas[] = ['alumno' => $alumnoId, 'nota_actual' => $actual];
                continue;
            }
            $cambios[] = [$porId[$alumnoId], $pedida['nota']];
        }
        if ($cambiadas) {
            throw Rechazo::conDatos(Rechazo::NOTA_CAMBIADA, ['cambiadas' => $cambiadas]);
        }

        return $cambios;
    }

    /** Las filas siguen bloqueadas: lo leído más lo guardado es lo que hay en la base, sin volver a consultar. */
    private function comoQuedo(ClaseConNotas $clase, $unidad, array $cambios)
    {
        foreach ($cambios as list($deAlumno, $nota)) {
            $notas = $deAlumno->notas->notas;
            $notas[$unidad - 1] = $nota;
            $deAlumno->notas = new NotasPorUnidad($notas);
        }

        return $clase;
    }
}
