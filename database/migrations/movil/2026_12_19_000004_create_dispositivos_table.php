<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateDispositivosTable extends Migration
{
    /**
     * La dirección distingue mayúsculas (ascii_bin): dos que solo cambian en eso son teléfonos distintos.
     * sesion_huella no apunta a sesiones_movil: si la sesión vence y se borra, el teléfono sigue recibiendo avisos.
     */
    public function up()
    {
        DB::statement('
            CREATE TABLE dispositivos (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                direccion VARCHAR(512) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                sesion_huella CHAR(64) NOT NULL,
                visto_en DATETIME NOT NULL,
                UNIQUE KEY dispositivos_direccion (direccion),
                KEY dispositivos_usuario (user_id),
                KEY dispositivos_sesion (sesion_huella),
                CONSTRAINT dispositivos_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
            ) ENGINE = InnoDB DEFAULT CHARSET = utf8
        ');
    }

    public function down()
    {
        DB::statement('DROP TABLE dispositivos');
    }
}
