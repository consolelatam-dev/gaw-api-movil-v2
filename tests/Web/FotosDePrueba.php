<?php

use Illuminate\Http\UploadedFile;

/** Una carpeta pública de mentira, para que ninguna prueba escriba en la de verdad. Se usa junto con FamiliaDePrueba. */
trait FotosDePrueba
{
    private $publica;
    private $carpetaDeAntes;

    private function usarCarpetaPublicaDePrueba()
    {
        $this->publica = sys_get_temp_dir() . '/fotos' . bin2hex(random_bytes(6));
        mkdir("$this->publica/usuarios", 0777, true);
        mkdir("$this->publica/disciplina");
        $this->app->instance('path.public', $this->publica);
        // Con Apache, gaw corre parado en public/: hay código que usa la ruta corta "usuarios/..."
        $this->carpetaDeAntes = getcwd();
        chdir($this->publica);
    }

    private function borrarCarpetaPublicaDePrueba()
    {
        chdir($this->carpetaDeAntes);
        foreach (glob("$this->publica/{*,*/*}", GLOB_BRACE) as $ruta) {
            is_file($ruta) && unlink($ruta);
        }
        rmdir("$this->publica/usuarios");
        rmdir("$this->publica/disciplina");
        rmdir($this->publica);
    }

    /** @return array los nombres guardados en esa carpeta */
    private function guardadas($carpeta)
    {
        return array_map('basename', glob("$this->publica/$carpeta/*"));
    }

    private function archivo($nombre, $contenido, $error = UPLOAD_ERR_OK)
    {
        $ruta = "$this->publica/" . bin2hex(random_bytes(6));
        file_put_contents($ruta, $contenido);

        return new UploadedFile($ruta, $nombre, null, strlen($contenido), $error, true);
    }

    private function png($nombre = 'foto.png', $bytes = 20000)
    {
        return $this->archivo($nombre, str_pad($this->dibujo('imagepng'), $bytes, "\0"));
    }

    private function jpg($nombre = 'foto.jpg')
    {
        return $this->archivo($nombre, str_pad($this->dibujo('imagejpeg'), 20000, "\0"));
    }

    /** Se abre como imagen, pero lleva PHP adentro y un nombre que el servidor ejecutaría. */
    private function imagenConPhp()
    {
        return $this->archivo('foto.php', str_pad($this->dibujo('imagepng') . '<?php echo "ejecutado";', 20000, "\0"));
    }

    private function dibujo($formato)
    {
        ob_start();
        $formato(imagecreatetruecolor(20, 20));

        return ob_get_clean();
    }
}
