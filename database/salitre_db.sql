-- Base de datos: salitre_db
-- Cotejamiento: utf8mb4_unicode_ci

CREATE DATABASE IF NOT EXISTS salitre_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE salitre_db;

-- Tabla de administradores
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de categorías de la carta
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    orden INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de platos
CREATE TABLE IF NOT EXISTS platos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(6,2) NOT NULL,
    disponible TINYINT(1) DEFAULT 1,
    imagen VARCHAR(255) DEFAULT '',
    FOREIGN KEY (id_categoria) REFERENCES categorias(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de reservas
CREATE TABLE IF NOT EXISTS reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    comensales INT NOT NULL,
    observaciones TEXT,
    estado ENUM('pendiente','confirmada','cancelada') DEFAULT 'pendiente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Datos iniciales: usuario administrador
-- Contraseña: salitre2026
-- Contraseña: salitre2026
INSERT INTO usuarios (nombre, email, password_hash) VALUES
('Administrador', 'admin@salitre.com', '$2y$10$EGiV0SXO9QIxmvfTe8g8YO/OWky1kMF6U8C0Ls2rM0mXjxlOR.kVi');

-- Categorías
INSERT INTO categorias (nombre, orden) VALUES
('Arroces de Carne', 1),
('Arroces de Pescado y Marisco', 2),
('Postres', 3),
('Bebidas', 4);

-- Platos de ejemplo
INSERT INTO platos (id_categoria, nombre, descripcion, precio, disponible) VALUES
(1, 'Arroz con Pollo de Corral', 'Arroz meloso con pollo de corral gallego, pimentón de la Vera y verduras de temporada.', 14.50, 1),
(1, 'Arroz con Costilla y Chorizo', 'Arroz caldoso con costilla de cerdo, chorizo artesanal y pimiento rojo asado.', 15.00, 1),
(1, 'Arroz con Rabo de Ternera', 'Arroz meloso con rabo de ternera estofado a fuego lento, sofrito de cebolla y laurel.', 17.50, 1),
(2, 'Arroz con Mejillones de Rías', 'Arroz caldoso con mejillones de las Rías Gallegas, azafrán y perejil fresco.', 16.00, 1),
(2, 'Arroz con Bogavante', 'Arroz meloso con bogavante del litoral gallego, tomate natural y brandy.', 28.00, 1),
(2, 'Arroz con Pulpo y Cachelos', 'Arroz seco con pulpo de roca, cachelos y pimentón dulce de O Barco.', 18.50, 1),
(2, 'Arroz con Almejas', 'Arroz caldoso con almejas de carril, ajo, perejil y vino albariño.', 19.00, 1),
(3, 'Tarta de Santiago', 'Tarta de almendra tradicional gallega con azúcar glasé y cruz de Santiago.', 4.50, 1),
(3, 'Filloas con Nata', 'Filloas gallegas con nata montada y miel de eucalipto.', 4.00, 1),
(3, 'Mousse de Chocolate', 'Mousse artesanal de chocolate negro con ralladura de naranja.', 4.50, 1),
(4, 'Albariño D.O. Rías Baixas', 'Copa de vino blanco albariño de las Rías Baixas.', 3.50, 1),
(4, 'Agua Mineral', 'Botella de agua mineral 50cl.', 1.50, 1),
(4, 'Refrescos', 'Coca-Cola, Fanta, Aquarius (lata 33cl).', 2.00, 1),
(4, 'Café', 'Café solo, cortado o con leche.', 1.50, 1);
