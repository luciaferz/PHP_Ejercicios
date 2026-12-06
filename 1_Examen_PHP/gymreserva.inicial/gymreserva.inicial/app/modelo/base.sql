CREATE DATABASE IF NOT EXISTS streamjava CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE streamjava;

-- Tabla de Usuarios (Socios de la plataforma)
CREATE TABLE Usuario (
    id_usuario INT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    tipo_plan VARCHAR(20) NOT NULL, -- 'PLAN_BASICO' o 'PLAN_PREMIUM'
    reproduccion_socio INT DEFAULT 0 -- Campo renombrado
);

-- Tabla de Contenido (Películas/Series)
CREATE TABLE Contenido (
    id_contenido INT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    categoria VARCHAR(50) NOT NULL, -- 'Película' o 'Serie'
    reproduccion_contenido INT DEFAULT 0 -- Nueva columna añadida
);

-- --- DATOS DE PRUEBA AMPLIADOS ---

INSERT INTO Usuario (id_usuario, nombre, tipo_plan, reproduccion_socio) VALUES
(101, 'Carlos Mendoza', 'PLAN_BASICO', 12),  -- Probará error si pide 4K
(102, 'Ana Gómez', 'PLAN_PREMIUM', 45),     -- Podrá ver cualquier calidad
(103, 'Laura Torres', 'PLAN_BASICO', 0),     -- Usuario nuevo básico
(104, 'Marcos Pérez', 'PLAN_PREMIUM', 112);  -- Usuario premium muy activo

INSERT INTO Contenido (id_contenido, titulo, categoria, reproduccion_contenido) VALUES
(5001, 'Stranger Things', 'Serie', 1250),
(5002, 'Inception', 'Película', 840),
(5003, 'The Mandalorian', 'Serie', 2100),
(5004, 'Breaking Bad', 'Serie', 5430),
(5005, 'Interstellar', 'Película', 1650),
(5006, 'The Crown', 'Serie', 920),
(5007, 'Spider-Man: No Way Home', 'Película', 3110);
