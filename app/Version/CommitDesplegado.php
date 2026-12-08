<?php

namespace App\Version;

/**
 * Commit que está publicado, leído de los archivos de la carpeta .git.
 * No ejecuta el comando git porque algunos servidores no lo permiten desde PHP.
 */
class CommitDesplegado
{
    const LARGO_CORTO = 7;

    private $carpetaGit;

    public function __construct($carpetaGit)
    {
        $this->carpetaGit = $carpetaGit;
    }

    /** Primeros 7 caracteres del commit, o null si no se puede saber. */
    public function corto()
    {
        $head = $this->leer('HEAD');
        $commit = strpos($head, 'ref: ') === 0 ? $this->commitDeLaRama(substr($head, 5)) : $head;

        return $this->esCommit($commit) ? substr($commit, 0, self::LARGO_CORTO) : null;
    }

    private function commitDeLaRama($rama)
    {
        return $this->leer($rama) ?: $this->commitEmpaquetado($rama);
    }

    /** Git a veces junta todas las ramas en packed-refs, una por línea: "<commit> <rama>". */
    private function commitEmpaquetado($rama)
    {
        foreach (explode("\n", $this->leer('packed-refs')) as $linea) {
            $partes = explode(' ', trim($linea));
            if (count($partes) === 2 && $partes[1] === $rama) {
                return $partes[0];
            }
        }

        return '';
    }

    private function leer($archivo)
    {
        $ruta = $this->carpetaGit . '/' . $archivo;

        return is_file($ruta) && is_readable($ruta) ? trim(file_get_contents($ruta)) : '';
    }

    private function esCommit($texto)
    {
        return preg_match('/^[0-9a-f]{40}$/', $texto) === 1;
    }
}
