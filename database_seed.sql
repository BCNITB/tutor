USE pythonTutor;

-- Insertar usuarios
INSERT INTO usuarios (nombre_usuario, genero, correo_electronico, nombre_completo, password, rol) VALUES
('gaspode', 'masculino', 'gaspode@example.com', 'Gaspode the Wonder Dog', '$2y$10$7PYUKjUp4LA3qFAFnYsyjOBzOq0ZIxHQEdvqYczEOrVuC36YVqG7S', 'administrador'),
('juan', 'masculino', 'juan@example.com', 'Juan Perez', '$2y$10$E.U2b/2x2jV5.XJ2.Yn2j.XJ2.Yn2j.XJ2.Yn2j.XJ2.Yn2j.', 'estudiante'),
('maria', 'femenino', 'maria@example.com', 'Maria Rodriguez', '$2y$10$E.U2b/2x2jV5.XJ2.Yn2j.XJ2.Yn2j.XJ2.Yn2j.XJ2.Yn2j.', 'estudiante');

-- Insertar cursos
INSERT INTO cursos (titulo, descripcion) VALUES
('Python Básico', 'Aprende los conceptos básicos de Python'),
('Python Intermedio', 'Profundiza en tus conocimientos de Python'),
('Python Avanzado', 'Conviértete en un experto en Python');

-- Insertar lecciones
INSERT INTO lecciones (curso_id, titulo, contenido, orden) VALUES
(1, 'Introducción a Python', '<h1>Introducción a Python</h1><p>Python es un lenguaje de programación de alto nivel, interpretado, interactivo y orientado a objetos.</p>', 1),
(1, 'Variables y tipos de datos', '<h1>Variables y tipos de datos</h1><p>En Python, las variables se crean cuando se les asigna un valor.</p>', 2),
(1, 'Operadores', '<h1>Operadores</h1><p>Python tiene diferentes tipos de operadores: aritméticos, de asignación, de comparación, lógicos, etc.</p>', 3),
(1, 'Variables Game', 'python/beginer/variables_game.html', 4),
(2, 'Funciones', '<h1>Funciones</h1><p>Una función es un bloque de código que solo se ejecuta cuando se le llama.</p>', 1),
(2, 'Clases y objetos', '<h1>Clases y objetos</h1><p>Python es un lenguaje orientado a objetos.</p>', 2),
(3, 'Decoradores', '<h1>Decoradores</h1><p>Un decorador es una función que toma otra función y extiende el comportamiento de esta última sin modificarla explícitamente.</p>', 1);