<?php

/**
 * Reemplazos de Excel y PDF para los tests: no generan archivos, solo guardan
 * los datos que el controlador les pasó. Excel real termina el proceso al descargar.
 */
class ExcelFalso
{
    public $datos = [];

    public function create($nombre, $armar)
    {
        $armar($this);

        return $this;
    }

    public function sheet($nombre, $armar)
    {
        $armar($this);

        return $this;
    }

    public function loadView($vista, $datos)
    {
        $this->datos = $datos;
    }

    public function export($formato)
    {
        return response('excel');
    }
}

class PdfFalso
{
    public function loadHTML($html)
    {
        return $this;
    }

    public function setPaper($papel, $orientacion = 'portrait')
    {
        return $this;
    }

    public function stream($nombre)
    {
        return response('pdf');
    }
}
