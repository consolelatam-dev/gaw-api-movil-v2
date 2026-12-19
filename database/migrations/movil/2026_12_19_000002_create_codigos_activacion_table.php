<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateCodigosActivacionTable extends Migration
{
    /** Una fila por persona: un código nuevo reemplaza al anterior. */
    public function up()
    {
        DB::statement('
            CREATE TABLE codigos_activacion (
                user_id INT NOT NULL PRIMARY KEY,
                huella CHAR(64) NOT NULL,
                creado_en DATETIME NOT NULL,
                vence_en DATETIME NOT NULL,
                usado_en DATETIME NULL,
                UNIQUE KEY codigos_activacion_huella (huella),
                CONSTRAINT codigos_activacion_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
            ) ENGINE = InnoDB DEFAULT CHARSET = utf8
        ');
    }

    public function down()
    {
        DB::statement('DROP TABLE codigos_activacion');
    }
}
