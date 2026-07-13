-- Base de datos: sistema de registro de solicitudes de soporte técnico
-- Caso 20

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS soporte_tecnico CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE soporte_tecnico;

-- Tabla de técnicos
CREATE TABLE IF NOT EXISTS tecnicos (
    id_tecnico INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100) DEFAULT NULL
);

-- Tabla de categorías de falla
CREATE TABLE IF NOT EXISTS categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

-- Tabla principal de solicitudes
CREATE TABLE IF NOT EXISTS solicitudes (
    id_solicitud INT AUTO_INCREMENT PRIMARY KEY,
    solicitante VARCHAR(120) NOT NULL,
    departamento VARCHAR(100) DEFAULT NULL,
    canal_origen ENUM('Llamada','Mensaje','Correo') NOT NULL,
    id_categoria INT DEFAULT NULL,
    prioridad ENUM('Alta','Media','Baja') NOT NULL DEFAULT 'Media',
    descripcion TEXT NOT NULL,
    estado ENUM('Pendiente','En proceso','Resuelto') NOT NULL DEFAULT 'Pendiente',
    id_tecnico INT DEFAULT NULL,
    fecha_registro DATE NOT NULL,
    fecha_resolucion DATE DEFAULT NULL,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria),
    FOREIGN KEY (id_tecnico) REFERENCES tecnicos(id_tecnico)
);

-- Datos iniciales: técnicos
INSERT INTO tecnicos (nombre, especialidad) VALUES
('Marco Tzul', 'Software'),
('Ana Xitumul', 'Redes'),
('Byron Coy', 'Hardware'),
('Lucía Pérez', 'Soporte general');

-- Datos iniciales: categorías
INSERT INTO categorias (nombre) VALUES
('Hardware'),
('Software'),
('Red / Internet'),
('Cuentas y accesos'),
('Otro');

-- Datos de ejemplo: solicitudes
INSERT INTO solicitudes (solicitante, departamento, canal_origen, id_categoria, prioridad, descripcion, estado, id_tecnico, fecha_registro, fecha_resolucion) VALUES
('Carla Ramírez', 'Contabilidad', 'Correo', 2, 'Media', 'El sistema de facturación se cierra solo al generar reportes.', 'En proceso', 1, '2026-07-08', NULL),
('José Morales', 'Dirección', 'Llamada', 1, 'Alta', 'La laptop no enciende, posible falla de fuente de poder.', 'Pendiente', NULL, '2026-07-10', NULL),
('Laboratorio de Computación 2', 'Docencia', 'Mensaje', 3, 'Alta', 'No hay conexión a internet en 6 de las 20 máquinas.', 'Pendiente', NULL, '2026-07-11', NULL),
('Rosa Ical', 'Secretaría', 'Correo', 4, 'Baja', 'Solicita restablecer contraseña del correo institucional.', 'Resuelto', 2, '2026-07-05', '2026-07-05'),
('Pedro Xol', 'Contabilidad', 'Mensaje', 2, 'Media', 'Excel no abre archivos compartidos desde la red.', 'Resuelto', 3, '2026-07-03', '2026-07-04');
