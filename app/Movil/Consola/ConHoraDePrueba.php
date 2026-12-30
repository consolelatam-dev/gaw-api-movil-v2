<?php

namespace App\Movil\Consola;

use DateTimeImmutable;

/** La opción --a-las, para probar en local como si fuera otra hora. */
trait ConHoraDePrueba
{
    /** @return DateTimeImmutable|null null si se pidió otra hora fuera de local: no se debe enviar nada */
    private function hora()
    {
        $hora = $this->option('a-las');
        if ($hora && !$this->laravel->environment('local', 'testing')) {
            $this->error('--a-las solo se puede usar en local.');

            return null;
        }

        return new DateTimeImmutable($hora ?: 'now');
    }

    /** @param int[] $cuenta por resultado, cuántos */
    private function mostrar(array $cuenta)
    {
        foreach ($cuenta as $resultado => $cantidad) {
            $this->line(str_replace('_', ' ', $resultado) . ": $cantidad");
        }
        if (!$cuenta) {
            $this->line('Nada por enviar a esta hora.');
        }
    }
}
