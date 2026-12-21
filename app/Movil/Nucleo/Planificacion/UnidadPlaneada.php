<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Rechazo;

/** Una unidad con sus temas y tareas. Aquí se revisa si un tema o una tarea caben (reglas 27 a 29, 32 y 36). */
class UnidadPlaneada
{
    public $id;
    public $valor;
    /** @var TemaPlaneado[] por id */
    private $temas;

    public function __construct($id, $valor, array $temas)
    {
        $this->id = (int) $id;
        $this->valor = (int) $valor;
        $this->temas = [];
        foreach ($temas as $tema) {
            $this->temas[$tema->id] = $tema;
        }
    }

    /** @param int|null $temaId el que se edita; null si es nuevo */
    public function revisarTema($temaId, DatosDeTema $datos)
    {
        $otros = $this->temas;
        unset($otros[$temaId]);
        $antes = $temaId === null ? null : $this->temas[$temaId]->titulo;
        // Regla 27: si ya estaba repetido de antes, no impide corregir lo demás
        if (!$this->igual($datos->titulo, $antes) && $this->hayTitulo($otros, $datos->titulo)) {
            throw Rechazo::enCampo(Rechazo::TITULO_REPETIDO, 'titulo');
        }
        $suma = array_sum(array_map(function (TemaPlaneado $tema) {
            return $tema->puntos;
        }, $otros));
        if ($suma + $datos->puntos > $this->valor) {
            throw Rechazo::enCampo(Rechazo::UNIDAD_SIN_ESPACIO, 'puntos');
        }
        if ($temaId !== null && $this->temas[$temaId]->sumaDeTareas() > $datos->puntos * 100) {
            throw Rechazo::enCampo(Rechazo::MENOS_QUE_SUS_TAREAS, 'puntos');
        }
    }

    /**
     * @param int|null $tareaId la que se edita; null si es nueva
     * @throws Rechazo si el tema no es de esta unidad o la tarea no cabe
     */
    public function revisarTarea($temaId, $tareaId, $centesimas)
    {
        if (!isset($this->temas[$temaId])) {
            throw new Rechazo(Rechazo::TEMA_NO_ENCONTRADO);
        }
        $tema = $this->temas[$temaId];
        if ($tema->sumaDeTareas($tareaId) + $centesimas > $tema->puntos * 100) {
            throw Rechazo::enCampo(Rechazo::TEMA_SIN_ESPACIO, 'valor');
        }
    }

    private function hayTitulo(array $temas, $titulo)
    {
        foreach ($temas as $tema) {
            if ($this->igual($tema->titulo, $titulo)) {
                return true;
            }
        }

        return false;
    }

    /** Sin distinguir mayúsculas, como la app. Los acentos sí cuentan. */
    private function igual($uno, $otro)
    {
        return $otro !== null && mb_strtolower($uno, 'UTF-8') === mb_strtolower($otro, 'UTF-8');
    }
}
