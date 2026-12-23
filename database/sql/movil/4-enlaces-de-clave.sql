-- La tabla de los enlaces para elegir una contraseña nueva desde la web. No toca ninguna tabla que ya exista.
-- Una fila por persona: pedir otro enlace reemplaza al anterior. Al borrar a la persona se borra su fila.
-- huella: el resumen del enlace, nunca el enlace. Quien lea esta tabla no puede usarlo.
-- usado_en: vacío mientras el enlace no se usó.
-- Se puede correr otra vez: si la tabla ya existe, se deja como está.
CREATE TABLE IF NOT EXISTS enlaces_de_clave (
    user_id INT NOT NULL PRIMARY KEY,
    huella CHAR(64) NOT NULL,
    creado_en DATETIME NOT NULL,
    vence_en DATETIME NOT NULL,
    usado_en DATETIME NULL,
    UNIQUE KEY enlaces_de_clave_huella (huella),
    CONSTRAINT enlaces_de_clave_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8;
