CREATE DATABASE IF NOT EXISTS salinas_db;
USE salinas_db;

-- ── TABLA: roles ─────────────────────────
CREATE TABLE roles (
id_rol INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(50) NOT NULL
);

-- ── TABLA: usuarios ──────────────────────
CREATE TABLE usuarios (
id_usuario INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(80) NOT NULL,
apellido VARCHAR(80) NOT NULL,
correo VARCHAR(150) NOT NULL,
telefono VARCHAR(20),
ciudad VARCHAR(100),
codigo_postal VARCHAR(10),
direccion VARCHAR(255),
password VARCHAR(255) NOT NULL,
id_rol INT NOT NULL,
fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (id_rol) REFERENCES roles(id_rol)
);

-- ── TABLA: productos ─────────────────────
CREATE TABLE productos (
id_producto INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(150) NOT NULL,
precio DECIMAL(10,2) NOT NULL,
precio_antes DECIMAL(10,2),
categoria VARCHAR(50),
stock_actual INT,
stock_minimo INT,
imagen VARCHAR(500),
descripcion TEXT,
descuento VARCHAR(10),
fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ── TABLA: pedidos ───────────────────────
CREATE TABLE pedidos (
id_pedido INT AUTO_INCREMENT PRIMARY KEY,
id_usuario INT NOT NULL,
total DECIMAL(10,2) NOT NULL,
estado VARCHAR(50),
fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

-- ── TABLA: pedido_detalle ────────────────
CREATE TABLE pedido_detalle (
id_detalle INT AUTO_INCREMENT PRIMARY KEY,
id_pedido INT NOT NULL,
id_producto INT,
nombre_producto VARCHAR(150) NOT NULL,
talla VARCHAR(5),
cantidad INT NOT NULL,
precio_unitario DECIMAL(10,2) NOT NULL,
FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido),
FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);

-- ── TABLA: favoritos ─────────────────────
CREATE TABLE favoritos (
id_favorito INT AUTO_INCREMENT PRIMARY KEY,
id_usuario INT NOT NULL,
id_producto INT NOT NULL,
fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
UNIQUE KEY unico_fav (id_usuario, id_producto),
FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);

-- ── DATOS ───────────────────────────────

INSERT INTO roles (nombre) VALUES ('cliente'), ('admin');

INSERT INTO usuarios (nombre, apellido, correo, telefono, ciudad, codigo_postal, direccion, password, id_rol) VALUES
('Carlos','Garcia','[carlos@demo.com](mailto:carlos@demo.com)','3001112222','Bogota','110111','Cra 7','$hash',1),
('Ana','Martinez','[ana@demo.com](mailto:ana@demo.com)','3103334444','Medellin','050001','Calle 10','$hash',1);

INSERT INTO productos (nombre, precio, categoria, stock_actual) VALUES
('Buzo Negro',85,'buzos',10),
('Camisa Blanca',90,'camisas',15);

INSERT INTO pedidos (id_usuario, total, estado) VALUES
(1,100,'pendiente'),
(2,200,'entregado');
