<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Cursos\Entrega;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Reglas 69 a 79 de la etapa 7: el docente califica una entrega o corrige su nota. */
class CalificarEntrega
{
    private $elegirCiclo;
    private $docencia;
    private $calificaciones;

    public function __construct(ElegirCiclo $elegirCiclo, Docencia $docencia, Calificaciones $calificaciones)
    {
        $this->elegirCiclo = $elegirCiclo;
        $this->docencia = $docencia;
        $this->calificaciones = $calificaciones;
    }

    /**
     * @param array $pedido nota y nota_anterior, como llegaron en el JSON
     * @return Entrega como quedó
     */
    public function ejecutar(Usuario $usuario, $tareaId, $alumnoId, array $pedido, DateTimeInterface $ahora)
    {
        $porCalificar = $this->entregaSuya($usuario, $tareaId, $alumnoId, $ahora);
        $nota = $this->notaValida($pedido, $porCalificar->valor);
        $notaAnterior = $this->notaAnterior($pedido);

        // Repetir la misma nota, por ejemplo después de un corte, no es un choque (regla 78)
        if ($porCalificar->centavos() === Centavos::de($nota)) {
            return $porCalificar->entrega;
        }
        if ($porCalificar->centavos() !== Centavos::de($notaAnterior)) {
            throw $this->notaCambiada($porCalificar);
        }
        if (!$this->calificaciones->ponerNota($porCalificar->asignacionId, Centavos::de($notaAnterior), $nota, $ahora)) {
            return $this->despuesDeUnChoque($tareaId, $alumnoId, $nota);
        }

        $antes = $porCalificar->entrega;

        return new Entrega(3, $nota, $antes->entregadaEl, $antes->direccion);
    }

    private function entregaSuya(Usuario $usuario, $tareaId, $alumnoId, DateTimeInterface $ahora)
    {
        $ciclo = $this->elegirCiclo->ejecutar($usuario, $ahora);
        if (!$ciclo || !$this->docencia->tieneTarea($usuario->id, $ciclo, $tareaId)) {
            throw new Rechazo(Rechazo::TAREA_NO_ENCONTRADA);
        }
        $porCalificar = $this->calificaciones->entregaDe($tareaId, $alumnoId);
        if ($porCalificar === null) {
            throw new Rechazo(Rechazo::ALUMNO_NO_ENCONTRADO);
        }
        if ($porCalificar->sinEntregar()) {
            throw new Rechazo(Rechazo::ALUMNO_SIN_ENTREGA);
        }

        return $porCalificar;
    }

    /** Regla 72: un número de 0 al valor de la tarea, con 2 decimales como máximo. */
    private function notaValida(array $pedido, $valor)
    {
        $nota = isset($pedido['nota']) ? $pedido['nota'] : null;
        $esNumero = is_int($nota) || is_float($nota);
        if (!$esNumero || $nota < 0 || Centavos::de($nota) > Centavos::de($valor) || !Centavos::exactos($nota)) {
            throw Rechazo::enCampo(Rechazo::NOTA_INVALIDA, 'nota');
        }

        return (float) $nota;
    }

    /** Si no viene, es que el docente no veía ninguna nota. */
    private function notaAnterior(array $pedido)
    {
        $anterior = isset($pedido['nota_anterior']) ? $pedido['nota_anterior'] : null;
        if ($anterior !== null && !is_int($anterior) && !is_float($anterior)) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'nota_anterior');
        }

        return $anterior === null ? null : (float) $anterior;
    }

    /** El UPDATE no cambió nada: se lee otra vez para saber por qué. */
    private function despuesDeUnChoque($tareaId, $alumnoId, $nota)
    {
        $ahoraEsta = $this->calificaciones->entregaDe($tareaId, $alumnoId);
        if ($ahoraEsta === null) {
            throw new Rechazo(Rechazo::ALUMNO_NO_ENCONTRADO);
        }
        // Dos toques que llegan a la vez con la misma nota: el segundo ya la encuentra puesta
        if ($ahoraEsta->centavos() === Centavos::de($nota)) {
            return $ahoraEsta->entrega;
        }

        throw $this->notaCambiada($ahoraEsta);
    }

    private function notaCambiada(EntregaPorCalificar $porCalificar)
    {
        return Rechazo::conDatos(Rechazo::NOTA_CAMBIADA, ['nota_actual' => $porCalificar->entrega->nota]);
    }
}
