<?php

/** El núcleo debe poder pasar a otro Laravel sin cambios. */
class NucleoSinLaravelTest extends PHPUnit_Framework_TestCase
{
    public function testElNucleoNoUsaNadaDeLaravel()
    {
        $carpeta = new RecursiveDirectoryIterator(__DIR__ . '/../../app/Movil/Nucleo', FilesystemIterator::SKIP_DOTS);
        $revisados = 0;

        foreach (new RecursiveIteratorIterator($carpeta) as $archivo) {
            $codigo = file_get_contents($archivo);
            $this->assertNotRegExp('/Illuminate|App\\\\(?!Movil\\\\Nucleo)/', $codigo, $archivo);
            $revisados++;
        }

        $this->assertGreaterThan(0, $revisados);
    }
}
