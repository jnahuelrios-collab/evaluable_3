-- BurgerZone v1.0.0 · esquema y datos ficticios de laboratorio
-- IMPORTANTE: utiliza una BD de pruebas; este script recrea las tablas indicadas.
CREATE DATABASE IF NOT EXISTS burgerzone_e3 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE burgerzone_e3;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS usuarios (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(90) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 clave_hash VARCHAR(255) NOT NULL,
 rol ENUM('cliente','admin') NOT NULL DEFAULT 'cliente'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS productos (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(100) NOT NULL,
 categoria ENUM('Hamburguesas','Complementos','Bebidas') NOT NULL,
 descripcion VARCHAR(255) NOT NULL,
 precio DECIMAL(8,2) NOT NULL,
 icono VARCHAR(12) NOT NULL DEFAULT '🍔',
 activo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pedidos (
 id INT AUTO_INCREMENT PRIMARY KEY,
 usuario_id INT NOT NULL,
 fecha TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 estado ENUM('pendiente','preparacion','listo','entregado') NOT NULL DEFAULT 'pendiente',
 total DECIMAL(10,2) NOT NULL,
 CONSTRAINT fk_pedidos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detalle_pedido (
 id INT AUTO_INCREMENT PRIMARY KEY,
 pedido_id INT NOT NULL,
 producto_id INT NOT NULL,
 cantidad INT NOT NULL,
 precio_unitario DECIMAL(8,2) NOT NULL,
 CONSTRAINT fk_detalle_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
 CONSTRAINT fk_detalle_producto FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB;

-- INSERT IGNORE permite volver a importar el esquema sin duplicar usuarios.
INSERT IGNORE INTO usuarios (id,nombre,email,clave_hash,rol) VALUES
 (1,'Cliente de prueba','cliente@burgerzone.test','$2y$12$fWAwnBXfAet1P66AIjG1UeB74uoApG0kFyhVurJkhMtyVTvIxq1gG','cliente'),
 (2,'Administrador de prueba','admin@burgerzone.test','$2y$12$fWAwnBXfAet1P66AIjG1UeB74uoApG0kFyhVurJkhMtyVTvIxq1gG','admin');

INSERT INTO productos (id,nombre,categoria,descripcion,precio,icono,activo) VALUES
 (1,'Classic Zone','Hamburguesas','Ternera, cheddar, lechuga y salsa BurgerZone.',8.90,'🍔',1),
 (2,'Double Smash','Hamburguesas','Doble carne, doble queso y cebolla caramelizada.',11.50,'🍔',1),
 (3,'Crispy Chicken','Hamburguesas','Pollo crujiente, col fresca y mayonesa suave.',9.50,'🍗',1),
 (4,'Veggie Power','Hamburguesas','Burger vegetal, tomate, rúcula y salsa especial.',9.20,'🥬',1),
 (5,'Patatas Zone','Complementos','Patatas doradas con un toque de sal marina.',3.60,'🍟',1),
 (6,'Aros Crunch','Complementos','Aros de cebolla rebozados y crujientes.',4.40,'🧅',1),
 (7,'Cola Fresh','Bebidas','Refresco bien frío para acompañar tu menú.',2.40,'🥤',1),
 (8,'Limonada','Bebidas','Limonada refrescante con un toque cítrico.',2.90,'🍋',1),
 (9,'Batido Vainilla','Bebidas','Batido cremoso de vainilla.',4.20,'🥛',1)
ON DUPLICATE KEY UPDATE nombre=VALUES(nombre),categoria=VALUES(categoria),descripcion=VALUES(descripcion),precio=VALUES(precio),icono=VALUES(icono),activo=VALUES(activo);
