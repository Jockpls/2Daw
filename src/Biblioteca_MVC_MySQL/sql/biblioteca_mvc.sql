-- Biblioteca MVC: ejecutar en MySQL con permisos de creación e inserción.
-- No borra bases de datos ni tablas. Si se repite, conserva los libros existentes.
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS dwes_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dwes_db;

CREATE TABLE IF NOT EXISTS libros (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    disponible TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ON DUPLICATE KEY deja intactos los registros que ya tengan estos identificadores.
INSERT INTO libros (id, titulo, autor, descripcion, disponible) VALUES
(1, 'PHP paso a paso', 'Ana Torres',
 'Una introducción a PHP con ejemplos de formularios.', 1),
(2, 'Diseña tu primera web', 'Luis Vega',
 'HTML y CSS para empezar a crear páginas web.', 0),
(3, 'Objetos y clases en PHP', 'Eva Martín',
 'Clases, herencia e interfaces con ejemplos sencillos.', 1),
(4, 'Datos & consultas', 'Pablo Ruiz',
 'Primeros pasos con bases de datos y consultas SQL.', 1)
ON DUPLICATE KEY UPDATE id = libros.id;
