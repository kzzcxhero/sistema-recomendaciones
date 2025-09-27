CREATE DATABASE recomendaciones_php;
USE recomendaciones_php;

-- Tabla de categorías
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

-- Tabla de productos
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    categoria_id INT,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE CASCADE
);

-- Datos iniciales
INSERT INTO categorias (nombre) VALUES 
('Tecnología'),
('Libros'),
('Ropa'),
('Hogar'),
('Videojuegos'),
('Comida');
