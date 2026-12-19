<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateSesionesMovilTable extends Migration
{
    public function up()
    {
        DB::statement('
            CREATE TABLE sesiones_movil (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                huella CHAR(64) NOT NULL,
                creada_en DATETIME NOT NULL,
                vence_en DATETIME NOT NULL,
                UNIQUE KEY sesiones_movil_huella (huella),
                KEY sesiones_movil_usuario (user_id, vence_en),
                CONSTRAINT sesiones_movil_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
            ) ENGINE = InnoDB DEFAULT CHARSET = utf8
        ');
    }

    public function down()
    {
        DB::statement('DROP TABLE sesiones_movil');
    }
}
