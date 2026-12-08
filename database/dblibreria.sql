-- BookManager: esquema y datos de ejemplo (dblibreria)
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS dblibreria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dblibreria;

DROP TABLE IF EXISTS titulos;
DROP TABLE IF EXISTS tiendas;
DROP TABLE IF EXISTS publicadores;

CREATE TABLE publicadores (
  id_pub INT AUTO_INCREMENT PRIMARY KEY,
  nombre_pub VARCHAR(60) NOT NULL,
  ciudad VARCHAR(40) NULL,
  estado VARCHAR(40) NULL,
  pais VARCHAR(30) NULL
) ENGINE=InnoDB;

CREATE TABLE tiendas (
  id_tienda INT AUTO_INCREMENT PRIMARY KEY,
  nombre_tienda VARCHAR(60) NOT NULL,
  dir_tienda VARCHAR(80) NULL,
  ciudad VARCHAR(40) NULL,
  estado VARCHAR(40) NULL,
  zip VARCHAR(10) NULL
) ENGINE=InnoDB;

CREATE TABLE titulos (
  id_titulo INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(100) NOT NULL,
  tipo VARCHAR(30) NOT NULL DEFAULT 'indefinido',
  id_pub INT NULL,
  precio DECIMAL(10,2) NULL,
  avance DECIMAL(10,2) NULL,
  regalias INT NULL,
  ventas_ytd INT NULL,
  notas VARCHAR(200) NULL,
  fecha_pub DATE NULL,
  CONSTRAINT fk_titulos_pub FOREIGN KEY (id_pub) REFERENCES publicadores(id_pub)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO publicadores (nombre_pub, ciudad, estado, pais) VALUES
('Editorial Planeta', 'Barcelona', 'Cataluña', 'España'),
('Penguin Random House', 'Nueva York', 'NY', 'Estados Unidos'),
('Alfaguara', 'Madrid', 'Madrid', 'España'),
('Editora Corripio', 'Santo Domingo', 'Distrito Nacional', 'República Dominicana'),
('Anagrama', 'Barcelona', 'Cataluña', 'España');

INSERT INTO tiendas (nombre_tienda, dir_tienda, ciudad, estado, zip) VALUES
('Librería Cuesta', 'Av. Mella 101', 'Santo Domingo', 'Distrito Nacional', '10101'),
('Librería Universal', 'Calle El Conde 56', 'Santo Domingo', 'Distrito Nacional', '10102'),
('Papelería y Libros Macorís', 'Calle Sánchez 22', 'San Pedro de Macorís', 'San Pedro de Macorís', '21000'),
('Librería El Faro', 'Av. Independencia 14', 'Santiago', 'Santiago', '51000');

INSERT INTO titulos (titulo, tipo, id_pub, precio, avance, regalias, ventas_ytd, notas, fecha_pub) VALUES
('Cien años de soledad', 'novela', 3, 24.99, 5000.00, 10, 4095, 'Clásico del realismo mágico.', '1967-06-05'),
('El amor en los tiempos del cólera', 'novela', 3, 21.50, 4000.00, 10, 3200, 'Novela de amor y tiempo.', '1985-12-01'),
('Sapiens: De animales a dioses', 'historia', 2, 29.90, 8000.00, 12, 5800, 'Breve historia de la humanidad.', '2014-09-04'),
('Clean Code', 'tecnología', 2, 39.95, 6000.00, 14, 2100, 'Manual de código limpio.', '2008-08-01'),
('La sombra del viento', 'novela', 1, 19.95, 3500.00, 10, 2750, 'Misterio en Barcelona.', '2001-04-12'),
('Pensamiento dominicano', 'ensayo', 4, 15.00, 1000.00, 8, 640, 'Ensayos sobre cultura dominicana.', '1999-02-20'),
('Los detectives salvajes', 'novela', 5, 27.00, 4500.00, 10, 1900, 'Obra mayor de Bolaño.', '1998-11-10');
