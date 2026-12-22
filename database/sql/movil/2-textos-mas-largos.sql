-- Lo único que cambia en tablas que ya existen: tres columnas admiten textos más largos.
-- No borra ni corta nada. Se puede correr otra vez.
-- Mientras corre, guardar en tasks y topics espera: hacerlo fuera del horario de clases.
-- Se repite la COLLATE (cómo se ordenan las letras) de la tabla: sin ella, MODIFY podría cambiarla.

-- El modo con el que gaw ya trabaja (config/database.php). Sin esto, si alguna tarea vieja tiene una fecha en cero,
-- MySQL se niega a cambiar la tabla: "Incorrect datetime value". Solo vale mientras corre este archivo.
SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION';

-- Título de la tarea: de 64 a 128 caracteres. Instrucciones: de 255 a TEXT (gaw acepta hasta 2000).
ALTER TABLE tasks
    MODIFY title VARCHAR(128) COLLATE utf8_unicode_ci NOT NULL,
    MODIFY description TEXT COLLATE utf8_unicode_ci NULL;

-- Descripción del tema: de 255 a TEXT (gaw acepta hasta 2000).
ALTER TABLE topics
    MODIFY description TEXT COLLATE utf8_unicode_ci NULL;
