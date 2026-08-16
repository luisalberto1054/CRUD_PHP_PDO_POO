CREATE DATABASE IF NOT EXISTS crud_academico
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crud_academico;

DROP TABLE IF EXISTS inscripciones;
DROP TABLE IF EXISTS estudiantes;
DROP TABLE IF EXISTS cursos;

CREATE TABLE estudiantes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE cursos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    descripcion VARCHAR(255),
    creditos TINYINT UNSIGNED NOT NULL DEFAULT 1
);

CREATE TABLE inscripciones (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT UNSIGNED NOT NULL,
    curso_id INT UNSIGNED NOT NULL,
    fecha_inscripcion DATE NOT NULL,
    CONSTRAINT fk_inscripcion_estudiante
        FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_inscripcion_curso
        FOREIGN KEY (curso_id) REFERENCES cursos(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT uq_estudiante_curso UNIQUE (estudiante_id, curso_id)
);

INSERT INTO estudiantes (nombres, apellidos, email) VALUES
('Ana', 'Pérez', 'ana@example.com'),
('Carlos', 'Gómez', 'carlos@example.com');

INSERT INTO cursos (nombre, descripcion, creditos) VALUES
('Programación PHP', 'Desarrollo web con PHP y PDO', 4),
('Bases de Datos', 'Diseño y administración de bases de datos', 3);
