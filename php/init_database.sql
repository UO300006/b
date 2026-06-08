-- Script SQL para crear la base de datos de reservas de Badajoz
-- Usuario: DBUSER2026
-- Contraseña: DBPWD2026

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS badajoz_reservas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE badajoz_reservas;

-- Tabla: usuarios
-- Almacena información de los usuarios registrados en el sistema
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    direccion VARCHAR(255),
    fecha_registro DATETIME NOT NULL,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: tipos_recursos
-- Catálogo de tipos de recursos turísticos disponibles
CREATE TABLE tipos_recursos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: recursos_turisticos
-- Listado de recursos turísticos disponibles para reserva
CREATE TABLE recursos_turisticos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(150) NOT NULL,
    tipo_id INT NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    ocupacion_maxima INT NOT NULL,
    FOREIGN KEY (tipo_id) REFERENCES tipos_recursos(id),
    INDEX idx_tipo (tipo_id),
    INDEX idx_fechas (fecha_inicio, fecha_fin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: reservas
-- Registro de todas las reservas realizadas
CREATE TABLE reservas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT NOT NULL,
    recurso_id INT NOT NULL,
    fecha_reserva DATE NOT NULL,
    cantidad_personas INT NOT NULL,
    precio_total DECIMAL(10, 2) NOT NULL,
    estado ENUM('pendiente', 'confirmada', 'cancelada') DEFAULT 'pendiente',
    fecha_confirmacion DATETIME,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (recurso_id) REFERENCES recursos_turisticos(id),
    INDEX idx_usuario (usuario_id),
    INDEX idx_recurso (recurso_id),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: disponibilidad
-- Registro de plazas disponibles por recurso y fecha
CREATE TABLE disponibilidad (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recurso_id INT NOT NULL,
    fecha DATE NOT NULL,
    plazas_disponibles INT NOT NULL,
    FOREIGN KEY (recurso_id) REFERENCES recursos_turisticos(id) ON DELETE CASCADE,
    UNIQUE KEY uk_recurso_fecha (recurso_id, fecha),
    INDEX idx_fecha (fecha)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Crear índices adicionales para optimización
CREATE INDEX idx_reservas_usuario_estado ON reservas(usuario_id, estado);
CREATE INDEX idx_disponibilidad_recurso ON disponibilidad(recurso_id);
