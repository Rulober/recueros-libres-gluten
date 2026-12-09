-- ============================================================
-- Recuero´s libres de gluten · Estructura y datos de ejemplo
-- MySQL 8 / MariaDB 10.4+
--
-- Importar sobre una base de datos vacía (por ejemplo, recueros_gluten_free).
-- Usuarios de demostración:
--   admin@recueros.test   / Admin1234   (administrador)
--   cliente@recueros.test / Cliente1234 (cliente)
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS detalle_pedido;
DROP TABLE IF EXISTS pedidos;
DROP TABLE IF EXISTS productos;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Usuarios (contraseñas guardadas con password_hash)
-- ------------------------------------------------------------
CREATE TABLE usuarios (
    id_usuario     INT AUTO_INCREMENT PRIMARY KEY,
    nombre         VARCHAR(100) NOT NULL,
    apellidos      VARCHAR(150) NOT NULL,
    email          VARCHAR(150) NOT NULL UNIQUE,
    telefono       VARCHAR(20) DEFAULT NULL,
    password       VARCHAR(255) NOT NULL,
    rol            ENUM('cliente', 'admin') NOT NULL DEFAULT 'cliente',
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Catálogo
-- ------------------------------------------------------------
CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre       VARCHAR(100) NOT NULL,
    descripcion  TEXT DEFAULT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE productos (
    id_producto    INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria   INT DEFAULT NULL,
    nombre         VARCHAR(120) NOT NULL,
    descripcion    TEXT NOT NULL,
    precio         DECIMAL(10, 2) NOT NULL CHECK (precio > 0),
    imagen         VARCHAR(255) DEFAULT NULL,
    disponible     TINYINT(1) NOT NULL DEFAULT 1,
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_productos_categoria FOREIGN KEY (id_categoria)
        REFERENCES categorias (id_categoria) ON DELETE SET NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Pedidos. detalle_pedido guarda nombre y precio del momento de la compra,
-- de modo que el histórico no cambia si después se edita el producto.
-- ------------------------------------------------------------
CREATE TABLE pedidos (
    id_pedido     INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario    INT DEFAULT NULL,
    fecha_pedido  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado        ENUM('pendiente', 'preparado', 'entregado', 'cancelado') NOT NULL DEFAULT 'pendiente',
    total         DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    observaciones TEXT DEFAULT NULL,
    INDEX idx_pedidos_fecha (fecha_pedido),
    CONSTRAINT fk_pedidos_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuarios (id_usuario) ON DELETE SET NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE detalle_pedido (
    id_detalle      INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido       INT NOT NULL,
    id_producto     INT NOT NULL,
    nombre_producto VARCHAR(120) NOT NULL,
    cantidad        INT NOT NULL CHECK (cantidad > 0),
    precio_unitario DECIMAL(10, 2) NOT NULL,
    subtotal        DECIMAL(10, 2) NOT NULL,
    CONSTRAINT fk_detalle_pedido FOREIGN KEY (id_pedido)
        REFERENCES pedidos (id_pedido) ON DELETE CASCADE,
    CONSTRAINT fk_detalle_producto FOREIGN KEY (id_producto)
        REFERENCES productos (id_producto)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Datos de ejemplo
-- ------------------------------------------------------------
INSERT INTO usuarios (id_usuario, nombre, apellidos, email, telefono, password, rol) VALUES
(1, 'Admin', 'Demo', 'admin@recueros.test', NULL, '$2y$10$zDF3jjGSMa8ON9AsXLSbvOh.gfKEK8pDNAFrS.r4lZ/PVD5f5MyPu', 'admin'),
(2, 'Cliente', 'Demo', 'cliente@recueros.test', '600000000', '$2y$10$iMM5WkVwkF7rTR4k/rkCN.oe782FEp/6R/9GFX1aRnN1lZz6uc7We', 'cliente');

INSERT INTO categorias (id_categoria, nombre, descripcion) VALUES
(1, 'Panes artesanales', 'Piezas principales de pan sin gluten elaboradas con estilo artesanal.'),
(2, 'Formatos individuales', 'Productos de menor tamaño pensados para desayunos, meriendas o raciones individuales.'),
(3, 'Especialidades', 'Productos diferenciados por ingredientes, formato o uso específico.');

INSERT INTO productos (id_producto, id_categoria, nombre, descripcion, precio, imagen, disponible) VALUES
(1, 2, 'Recuerito', 'Pan individual sin gluten, pensado para desayunos, meriendas o acompañamientos diarios.', 1.80, 'recuerito.svg', 1),
(2, 1, 'Recuerazo', 'Pieza grande de pan artesanal sin gluten, con corteza firme y miga consistente.', 3.95, 'recuerazo.svg', 1),
(3, 2, 'La Recuerita', 'Barra fina y ligera sin gluten, adecuada para comidas diarias y bocadillos pequeños.', 2.40, 'la-recuerita.svg', 1),
(4, 1, 'Recuero Integral', 'Pan sin gluten de estilo rústico, con mayor presencia de fibra y sabor intenso.', 3.60, 'recuero-integral.svg', 1),
(5, 3, 'Recuero Semillas', 'Pieza sin gluten elaborada con mezcla de semillas para un acabado más aromático.', 3.80, 'recuero-semillas.svg', 1),
(6, 1, 'Recuero de Pueblo', 'Pan tradicional sin gluten de formato familiar, inspirado en elaboraciones de panadería clásica.', 4.20, 'recuero-pueblo.svg', 1),
(7, 3, 'Recuero Burger', 'Panecillo sin gluten para hamburguesas, tierno, resistente y preparado para rellenos.', 2.20, 'recuero-burger.svg', 1),
(8, 3, 'Recuero Dulce', 'Formato suave sin gluten para meriendas, tostadas dulces o desayunos especiales.', 2.75, 'recuero-dulce.svg', 1);

INSERT INTO pedidos (id_pedido, id_usuario, fecha_pedido, estado, total) VALUES
(1, 2, '2026-06-03 19:13:49', 'entregado', 20.70),
(2, 2, '2026-06-10 13:22:18', 'preparado', 26.00),
(3, 2, '2026-06-10 18:16:30', 'pendiente', 15.60);

INSERT INTO detalle_pedido (id_pedido, id_producto, nombre_producto, cantidad, precio_unitario, subtotal) VALUES
(1, 8, 'Recuero Dulce', 2, 2.75, 5.50),
(1, 5, 'Recuero Semillas', 4, 3.80, 15.20),
(2, 3, 'La Recuerita', 2, 2.40, 4.80),
(2, 6, 'Recuero de Pueblo', 4, 4.20, 16.80),
(2, 7, 'Recuero Burger', 2, 2.20, 4.40),
(3, 3, 'La Recuerita', 3, 2.40, 7.20),
(3, 6, 'Recuero de Pueblo', 2, 4.20, 8.40);
