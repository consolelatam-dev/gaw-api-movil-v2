<?php

use OpenSpout\Reader\Common\Creator\ReaderEntityFactory;

trait LeerExcel
{
    private function filasDelExcel()
    {
        $this->assertResponseOk();
        $archivo = $this->response->getFile()->getPathname();
        $lector = ReaderEntityFactory::createXLSXReader();
        $lector->open($archivo);
        $filas = [];
        foreach ($lector->getSheetIterator() as $hoja) {
            foreach ($hoja->getRowIterator() as $fila) {
                $filas[] = $fila->toArray();
            }
        }
        $lector->close();
        unlink($archivo);

        return $filas;
    }

    private function seccionesDelExcel(array $filas)
    {
        $secciones = [];
        for ($i = 2; $i < count($filas); $i++) {
            if (isset($filas[$i + 1][1]) && $filas[$i + 1][1] === 'Estudiantes') {
                $secciones[] = ['nombre' => $filas[$i][1], 'cursos' => array_slice($filas[$i + 1], 2, -1), 'estudiantes' => []];
                $i++;
                continue;
            }
            $secciones[count($secciones) - 1]['estudiantes'][] = $filas[$i];
        }

        return $secciones;
    }
}
