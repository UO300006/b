-- ============================================================================
-- SCRIPT COMPLETO DE INICIALIZACIÓN
-- Sistema de Reservas de Badajoz Desktop
-- ============================================================================
-- INSTRUCCIONES:
-- 1. Abre phpMyAdmin (http://localhost/phpmyadmin)
-- 2. Copia este contenido completo
-- 3. Ve a la pestaña SQL y pega el contenido
-- 4. Haz clic en "Continuar"
-- ============================================================================

-- ============================================================================
-- PASO 1: CREAR BASE DE DATOS Y TABLAS
-- ============================================================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS badajoz_reservas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE badajoz_reservas;

-- Tabla: usuarios
CREATE TABLE IF NOT EXISTS usuarios (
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
CREATE TABLE IF NOT EXISTS tipos_recursos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: recursos_turisticos
CREATE TABLE IF NOT EXISTS recursos_turisticos (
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
CREATE TABLE IF NOT EXISTS reservas (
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
CREATE TABLE IF NOT EXISTS disponibilidad (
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

-- ============================================================================
-- PASO 2: CREAR USUARIO DE BASE DE DATOS
-- ============================================================================
-- NOTA: Si da error "user already exists", es normal. El usuario ya fue creado.

CREATE USER IF NOT EXISTS 'DBUSER2026'@'localhost' IDENTIFIED BY 'DBPWD2026';
GRANT ALL PRIVILEGES ON badajoz_reservas.* TO 'DBUSER2026'@'localhost';
FLUSH PRIVILEGES;

-- ============================================================================
-- PASO 3: INSERTAR DATOS INICIALES
-- ============================================================================

-- Insertar tipos de recursos
INSERT INTO tipos_recursos (id, nombre) VALUES 
(1, 'Museo'),
(2, 'Ruta Senderista'),
(3, 'Restaurante'),
(4, 'Hotel'),
(5, 'Monumento'),
(6, 'Parque Natural');

-- Insertar recursos turísticos de Badajoz
INSERT INTO recursos_turisticos 
(id, nombre, tipo_id, descripcion, precio, fecha_inicio, fecha_fin, hora_inicio, hora_fin, ocupacion_maxima) 
VALUES 

(1, 'Museo de Badajoz', 1, 
'Museo de arte y arqueología con colecciones de obras maestras españolas. Ubicado en el centro histórico de Badajoz, ofrece una visión completa del arte badajozense.', 
25.00, '2026-06-01', '2026-12-31', '10:00', '19:00', 50),

(2, 'Ruta del Embalse de Alqueva', 2, 
'Espectacular ruta senderista de 12 km alrededor del embalse de Alqueva. Paisajes naturales y vistas panorámicas del lago fronterizo con Portugal.', 
35.00, '2026-06-01', '2026-11-30', '08:00', '18:00', 30),

(3, 'Restaurante Casa Lucio', 3, 
'Gastronomía extremeña tradicional. Especialidad en jamón ibérico y migas extremeñas. Capacidad para grupos de hasta 40 personas.', 
45.00, '2026-06-01', '2026-12-31', '13:00', '23:00', 40),

(4, 'Hotel las Atalayas', 4, 
'Alojamiento de 4 estrellas en pleno centro de Badajoz. Habitaciones confortables con vistas a la Alcazaba. Incluye desayuno buffet.', 
120.00, '2026-06-01', '2026-12-31', '00:00', '24:00', 25),

(5, 'Ruta Monumental de Badajoz', 2, 
'Recorrido guiado por los monumentos más importantes de Badajoz: Alcazaba, Catedral y murallas medievales. Duración aproximada 3 horas.', 
20.00, '2026-06-01', '2026-11-30', '09:00', '17:00', 35),

(6, 'Parque Natural de La Serena', 6, 
'Espacio natural protegido con una extensión de 432.000 hectáreas. Fauna variada y flora típica de la región. Ideal para senderismo y observación de aves.', 
30.00, '2026-06-15', '2026-11-30', '07:00', '20:00', 60);

-- ============================================================================
-- VERIFICACIÓN
-- ============================================================================
-- Ejecuta estas consultas para verificar que todo se creó correctamente

SELECT 'Tablas creadas:' as info;
SHOW TABLES;

SELECT '---' as separator;
SELECT 'Tipos de recursos:' as info;
SELECT * FROM tipos_recursos;

SELECT '---' as separator;
SELECT 'Recursos turísticos:' as info;
SELECT * FROM recursos_turisticos;

SELECT '---' as separator;
SELECT 'Usuarios actuales:' as info;
SELECT id, nombre, apellidos, email FROM usuarios;

SELECT '---' as separator;
SELECT '✓ INICIALIZACIÓN COMPLETADA' as estado;

-- ============================================================================
-- FIN DEL SCRIPT
-- ============================================================================
