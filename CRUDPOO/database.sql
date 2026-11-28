CREATE DATABASE IF NOT EXISTS almacen_empresax CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE almacen_empresax;

CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    rol ENUM('Jefe de Almacen', 'Operario') NOT NULL
) ENGINE=InnoDB;

CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    id_categoria INT NOT NULL,
    ubicacion VARCHAR(50) NOT NULL,
    stock_actual INT DEFAULT 0,
    stock_minimo INT DEFAULT 5,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE movimiento_entrada (
    id_entrada INT AUTO_INCREMENT PRIMARY KEY,
    id_producto INT NOT NULL,
    num_guia VARCHAR(50) NOT NULL,
    cantidad INT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_usuario INT NOT NULL,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB;

CREATE TABLE movimiento_salida (
    id_salida INT AUTO_INCREMENT PRIMARY KEY,
    id_producto INT NOT NULL,
    destino VARCHAR(100) NOT NULL,
    cantidad INT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_usuario INT NOT NULL,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB;

INSERT INTO categorias (nombre) VALUES ('Electrodomésticos'), ('Gasodomésticos'), ('Accesorios Sanitarios');
INSERT INTO usuarios (nombre, usuario, clave, rol) VALUES 
('Juan Pérez', 'jefe', '12345', 'Jefe de Almacen'),
('Carlos Lopez', 'operario', '12345', 'Operario');
INSERT INTO productos (codigo, nombre, id_categoria, ubicacion, stock_actual, stock_minimo) VALUES
('PRO-01', 'Cocina de Pie 4 Hornillas', 2, 'Pasillo 1 - Estante A', 50, 15),
('PRO-02', 'Terma a Gas 10L', 2, 'Pasillo 1 - Estante B', 2, 5),
('PRO-03', 'Grifo Monocomando', 3, 'Pasillo 2 - Estante A', 120, 15);


