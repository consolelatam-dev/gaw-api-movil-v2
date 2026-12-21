<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddLeidoToAvisosTable extends Migration
{
    /**
     * leido_en: cuándo la persona abrió la bandeja con ese aviso. Solo lo usa la app para el número de la campana:
     * el colegio nunca lo ve (regla 9 de la etapa 5).
     */
    public function up()
    {
        DB::statement('ALTER TABLE avisos ADD COLUMN leido_en DATETIME NULL');
    }

    public function down()
    {
        DB::statement('ALTER TABLE avisos DROP COLUMN leido_en');
    }
}
