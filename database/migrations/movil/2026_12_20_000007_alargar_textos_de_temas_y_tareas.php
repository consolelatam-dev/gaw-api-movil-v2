<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * B-21b: títulos de hasta 128 caracteres y descripciones e instrucciones de hasta 2000.
 * La descripción pasa a TEXT: no ocupa lugar en la fila y se puede agrandar sin migrar otra vez.
 * Se repite la COLLATE de la tabla: MODIFY sin ella podría cambiarla.
 */
class AlargarTextosDeTemasYTareas extends Migration
{
    public function up()
    {
        DB::statement('
            ALTER TABLE tasks
                MODIFY title VARCHAR(128) COLLATE utf8_unicode_ci NOT NULL,
                MODIFY description TEXT COLLATE utf8_unicode_ci NULL
        ');
        DB::statement('ALTER TABLE topics MODIFY description TEXT COLLATE utf8_unicode_ci NULL');
    }

    /** Regla 7: no se deshace si algún texto ya no cabe en el tamaño viejo, porque se cortaría. */
    public function down()
    {
        $largos = DB::table('tasks')->whereRaw('CHAR_LENGTH(title) > 64 OR CHAR_LENGTH(description) > 255')->count()
            + DB::table('topics')->whereRaw('CHAR_LENGTH(description) > 255')->count();
        if ($largos > 0) {
            throw new RuntimeException("Hay $largos temas o tareas con textos largos: deshacer la migración los cortaría.");
        }
        DB::statement('
            ALTER TABLE tasks
                MODIFY title VARCHAR(64) COLLATE utf8_unicode_ci NOT NULL,
                MODIFY description VARCHAR(255) COLLATE utf8_unicode_ci NULL
        ');
        DB::statement('ALTER TABLE topics MODIFY description VARCHAR(255) COLLATE utf8_unicode_ci NULL');
    }
}
