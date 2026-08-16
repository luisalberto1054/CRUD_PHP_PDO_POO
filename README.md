# CRUD PHP + PDO + POO

Sistema básico de gestión de estudiantes, cursos e inscripciones.

## Tecnologías
- PHP 8+
- MySQL/MariaDB
- PDO
- Programación Orientada a Objetos
- HTML5/CSS3

## Tablas
1. estudiantes
2. cursos
3. inscripciones

Relaciones:
- estudiantes 1:N inscripciones
- cursos 1:N inscripciones

## Instalación
1. Crear una base de datos MySQL.
2. Ejecutar `database/schema.sql`.
3. Copiar el proyecto a `htdocs` (XAMPP) o al servidor PHP.
4. Configurar `config/Database.php` con usuario, contraseña y nombre de BD.
5. Abrir `http://localhost/CRUD_PHP_PDO_POO/public/`.

El proyecto incluye CRUD completo para estudiantes y cursos, además de registro y eliminación de inscripciones.
