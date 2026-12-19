<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateCodigosGeneradosTable extends Migration
{
    /** Historial: codigos_activacion solo guarda el último código de cada persona. */
    public function up()
    {
        DB::statement('
            CREATE TABLE codigos_generados (
                id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                generado_por INT NULL,
                generado_en DATETIME NOT NULL,
                KEY codigos_generados_user (user_id, generado_en),
                CONSTRAINT codigos_generados_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
                CONSTRAINT codigos_generados_autor_fk FOREIGN KEY (generado_por) REFERENCES users (id) ON DELETE SET NULL
            ) ENGINE = InnoDB DEFAULT CHARSET = utf8
        ');
    }

    public function down()
    {
        DB::statement('DROP TABLE codigos_generados');
    }
}
