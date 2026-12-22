-- Índices que necesita /mobile/v2. Los aplica el encargado del servidor, en cada colegio.
-- Un índice es como el de un libro: sin él, MySQL lee la tabla entera para encontrar unas filas.

-- Hijos de un encargado (GET /mobile/v2/alumnos y .../notas).
-- Medido en gam_demo el 2026-12-19: sin índice lee las 4714 filas de la tabla; con índice, 26 pasos en total.
-- Probado en local y quitado después, para que la base demo siga igual que producción.
ALTER TABLE user_parents ADD INDEX user_parents_encargado (parent_id);

-- Cursos del alumno con sus unidades (GET /mobile/v2/cursos).
-- Medido en gam_demo el 2026-12-20: sin índice lee las 7013 filas de la tabla y tarda 9.4 ms; con índice, 0.47 ms.
-- Probado en local y quitado después, igual que el anterior.
ALTER TABLE course_units ADD INDEX course_units_curso (teacher_course_id);
