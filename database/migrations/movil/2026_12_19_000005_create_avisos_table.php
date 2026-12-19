<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAvisosTable extends Migration
{
    /**
     * Es la cola y el historial a la vez: el clic guarda la fila "en_espera" y otro proceso la envía después.
     * La fila es de una persona, no de un teléfono: a cuáles mandarlo se busca al momento de enviar.
     */
    public function up()
    {
        DB::statement("
            CREATE TABLE avisos (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                tipo VARCHAR(30) NOT NULL,
                estado VARCHAR(20) NOT NULL DEFAULT 'en_espera',
                pedido_por INT NULL,
                pedido_en DATETIME NOT NULL,
                KEY avisos_persona (user_id, tipo),
                CONSTRAINT avisos_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
                CONSTRAINT avisos_autor_fk FOREIGN KEY (pedido_por) REFERENCES users (id) ON DELETE SET NULL
            ) ENGINE = InnoDB DEFAULT CHARSET = utf8
        ");
    }

    public function down()
    {
        DB::statement('DROP TABLE avisos');
    }
}
