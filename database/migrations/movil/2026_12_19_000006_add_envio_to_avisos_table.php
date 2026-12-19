<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddEnvioToAvisosTable extends Migration
{
    /**
     * intentar_desde: antes de esa hora nadie toma el aviso. Sirve para esperar entre un intento y otro, y para que
     * dos procesos no envíen el mismo. En NULL, puede salir ya.
     */
    public function up()
    {
        DB::statement('
            ALTER TABLE avisos
                ADD COLUMN intentos TINYINT UNSIGNED NOT NULL DEFAULT 0,
                ADD COLUMN intentar_desde DATETIME NULL,
                ADD COLUMN enviado_en DATETIME NULL,
                ADD KEY avisos_por_salir (estado, intentar_desde)
        ');
    }

    public function down()
    {
        DB::statement('
            ALTER TABLE avisos
                DROP KEY avisos_por_salir, DROP COLUMN intentos, DROP COLUMN intentar_desde, DROP COLUMN enviado_en
        ');
    }
}
