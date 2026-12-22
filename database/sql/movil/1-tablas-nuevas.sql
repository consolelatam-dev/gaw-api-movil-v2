-- Las 6 tablas nuevas de /mobile/v2. No toca ninguna tabla que ya exista.
-- Todas apuntan a users, salvo la última: al borrar una persona se borra lo suyo.
-- Se puede correr otra vez: la que ya existe se deja como está. Que esté bien lo revisa comprobar.php.

-- Quién tiene la app abierta. Se guarda la huella de la llave, nunca la llave.
CREATE TABLE IF NOT EXISTS sesiones_movil (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    huella CHAR(64) NOT NULL,
    creada_en DATETIME NOT NULL,
    vence_en DATETIME NOT NULL,
    UNIQUE KEY sesiones_movil_huella (huella),
    KEY sesiones_movil_usuario (user_id, vence_en),
    CONSTRAINT sesiones_movil_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8;

-- El código vigente para activar la cuenta. Una fila por persona: uno nuevo reemplaza al anterior.
CREATE TABLE IF NOT EXISTS codigos_activacion (
    user_id INT NOT NULL PRIMARY KEY,
    huella CHAR(64) NOT NULL,
    creado_en DATETIME NOT NULL,
    vence_en DATETIME NOT NULL,
    usado_en DATETIME NULL,
    UNIQUE KEY codigos_activacion_huella (huella),
    CONSTRAINT codigos_activacion_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8;

-- Historial de quién generó códigos y cuándo. Si se borra a quien lo generó, la fila queda sin autor.
CREATE TABLE IF NOT EXISTS codigos_generados (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    generado_por INT NULL,
    generado_en DATETIME NOT NULL,
    KEY codigos_generados_user (user_id, generado_en),
    CONSTRAINT codigos_generados_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT codigos_generados_autor_fk FOREIGN KEY (generado_por) REFERENCES users (id) ON DELETE SET NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8;

-- Los teléfonos que reciben avisos. La dirección distingue mayúsculas (ascii_bin): dos que solo cambian en eso
-- son teléfonos distintos. sesion_huella no apunta a sesiones_movil: si la sesión vence, el teléfono sigue recibiendo.
CREATE TABLE IF NOT EXISTS dispositivos (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    direccion VARCHAR(512) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    sesion_huella CHAR(64) NOT NULL,
    visto_en DATETIME NOT NULL,
    UNIQUE KEY dispositivos_direccion (direccion),
    KEY dispositivos_usuario (user_id),
    KEY dispositivos_sesion (sesion_huella),
    CONSTRAINT dispositivos_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8;

-- Los avisos de pago: la cola de los que esperan y el historial de los que terminaron.
-- intentar_desde: antes de esa hora nadie toma el aviso; en NULL, puede salir ya.
-- leido_en: cuándo la persona lo vio en la app. El colegio nunca lo ve.
CREATE TABLE IF NOT EXISTS avisos (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tipo VARCHAR(30) NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'en_espera',
    pedido_por INT NULL,
    pedido_en DATETIME NOT NULL,
    intentos TINYINT UNSIGNED NOT NULL DEFAULT 0,
    intentar_desde DATETIME NULL,
    enviado_en DATETIME NULL,
    leido_en DATETIME NULL,
    KEY avisos_persona (user_id, tipo),
    KEY avisos_por_salir (estado, intentar_desde),
    CONSTRAINT avisos_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT avisos_autor_fk FOREIGN KEY (pedido_por) REFERENCES users (id) ON DELETE SET NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8;

-- Cuándo terminó bien por última vez el envío automático. Siempre una sola fila, la 1.
-- Con ella Cobranza sabe si los avisos dejaron de salir.
CREATE TABLE IF NOT EXISTS avisos_ultima_corrida (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    termino_en DATETIME NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8;
