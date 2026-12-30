-- Las 4 tablas del chat nuevo. No toca ninguna tabla que ya exista, tampoco messages, la del chat viejo.
-- Se puede correr otra vez: la que ya existe se deja como está.

-- Una conversación: un alumno y un docente, en una clase. Si la clase cambia de docente, el nuevo tiene otra.
CREATE TABLE IF NOT EXISTS chat_conversaciones (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    docente_curso_id INT NOT NULL,
    alumno_id INT NOT NULL,
    docente_id INT NOT NULL,
    creada_en DATETIME NOT NULL,
    UNIQUE KEY chat_conversaciones_unica (docente_curso_id, alumno_id, docente_id),
    CONSTRAINT chat_conversaciones_clase_fk FOREIGN KEY (docente_curso_id) REFERENCES docente_cursos (id) ON DELETE CASCADE,
    CONSTRAINT chat_conversaciones_alumno_fk FOREIGN KEY (alumno_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT chat_conversaciones_docente_fk FOREIGN KEY (docente_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8;

-- Los mensajes. No se editan ni se borran, por eso no hay fecha de cambio ni de borrado.
-- numero_unico lo pone la app: si reenvía el mismo mensaje, la base no lo acepta dos veces.
CREATE TABLE IF NOT EXISTS chat_mensajes (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    conversacion_id INT UNSIGNED NOT NULL,
    autor_id INT NOT NULL,
    texto VARCHAR(1000) NOT NULL,
    numero_unico CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    enviado_en DATETIME NOT NULL,
    UNIQUE KEY chat_mensajes_numero (autor_id, numero_unico),
    KEY chat_mensajes_conversacion (conversacion_id, id),
    CONSTRAINT chat_mensajes_conversacion_fk FOREIGN KEY (conversacion_id) REFERENCES chat_conversaciones (id) ON DELETE CASCADE,
    CONSTRAINT chat_mensajes_autor_fk FOREIGN KEY (autor_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8;

-- Cómo va cada persona en cada conversación. Siempre dos filas por conversación.
-- ultimo_id y sin_leer son un resumen, para mostrar la lista sin contar mensajes. Cambian junto con el mensaje.
-- avisar_desde: a partir de esa hora sale la notificación; en NULL, no hay nada por avisar.
CREATE TABLE IF NOT EXISTS chat_participantes (
    conversacion_id INT UNSIGNED NOT NULL,
    user_id INT NOT NULL,
    ultimo_id INT UNSIGNED NOT NULL DEFAULT 0,
    leido_hasta INT UNSIGNED NOT NULL DEFAULT 0,
    sin_leer INT UNSIGNED NOT NULL DEFAULT 0,
    avisar_desde DATETIME NULL,
    avisar_intentos TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (conversacion_id, user_id),
    KEY chat_participantes_lista (user_id, ultimo_id),
    KEY chat_participantes_por_avisar (avisar_desde),
    CONSTRAINT chat_participantes_conversacion_fk FOREIGN KEY (conversacion_id) REFERENCES chat_conversaciones (id) ON DELETE CASCADE,
    CONSTRAINT chat_participantes_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8;

-- Quién revisó una conversación ajena, cuándo y por qué. Si se borra al administrador, la fila queda sin autor.
CREATE TABLE IF NOT EXISTS chat_revisiones (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    conversacion_id INT UNSIGNED NOT NULL,
    revisada_por INT NULL,
    motivo VARCHAR(255) NOT NULL,
    revisada_en DATETIME NOT NULL,
    KEY chat_revisiones_conversacion (conversacion_id, revisada_en),
    CONSTRAINT chat_revisiones_conversacion_fk FOREIGN KEY (conversacion_id) REFERENCES chat_conversaciones (id) ON DELETE CASCADE,
    CONSTRAINT chat_revisiones_autor_fk FOREIGN KEY (revisada_por) REFERENCES users (id) ON DELETE SET NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8;
