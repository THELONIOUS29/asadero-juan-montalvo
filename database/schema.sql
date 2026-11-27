-- Base de datos: asadero_juanmontalvo (MySQL / MariaDB)
CREATE DATABASE IF NOT EXISTS asadero_juanmontalvo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE asadero_juanmontalvo;


CREATE TABLE platos (
    id_plato INT AUTO_INCREMENT PRIMARY KEY,
    nombre_plato VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    precio_base DECIMAL(10,2) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    foto_plato LONGBLOB
);

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(100) NOT NULL,
    correo_usuario VARCHAR(100) NOT NULL UNIQUE,
    password_usuario VARCHAR(255) NOT NULL,
    telefono_usuario VARCHAR(20),
    direccion_usuario VARCHAR(150),
    rol ENUM('admin', 'cliente') DEFAULT 'cliente',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Estados de pedido (catálogo)
CREATE TABLE pedido_estados (
  id_estado INT AUTO_INCREMENT PRIMARY KEY,
  nombre_estado VARCHAR(30) NOT NULL UNIQUE
);

INSERT INTO pedido_estados (nombre_estado) VALUES
('Pendiente'), ('Preparando'), ('Listo'), ('Entregado'), ('Cancelado');

-- Cabecera del pedido
CREATE TABLE pedidos (
  id_pedido INT AUTO_INCREMENT PRIMARY KEY,
  id_usuario INT NOT NULL,
  fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  estado_id INT NOT NULL DEFAULT 1, -- 1=Pendiente
  total DECIMAL(10,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
  FOREIGN KEY (estado_id) REFERENCES pedido_estados(id_estado)
);

-- Detalle del pedido (items)
CREATE TABLE pedido_items (
  id_item INT AUTO_INCREMENT PRIMARY KEY,
  id_pedido INT NOT NULL,
  id_plato INT NOT NULL,
  cantidad INT NOT NULL,
  precio_unit DECIMAL(10,2) NOT NULL,
  subtotal DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido),
  FOREIGN KEY (id_plato) REFERENCES platos(id_plato)
);