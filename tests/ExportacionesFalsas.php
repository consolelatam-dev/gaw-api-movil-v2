<?php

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
