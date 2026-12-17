CREATE DATABASE IF NOT EXISTS hotelDB DEFAULT CHARACTER SET utf8mb4;
USE hotelDB;

CREATE TABLE `Hoteles` (
  `cod_hotel` varchar(10) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `ciudad` varchar(50) NOT NULL,
  `categoria` int(11) NOT NULL, -- 3: 3 Estrellas, 4: 4 Estrellas, 5: 5 Estrellas Gran Lujo
  `precio_noche` float NOT NULL,
  `habitaciones_libres` int(11) NOT NULL,
  PRIMARY KEY (`cod_hotel`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `Hoteles` (`cod_hotel`, `nombre`, `ciudad`, `categoria`, `precio_noche`, `habitaciones_libres`) VALUES
-- Hoteles en Madrid (Para probar ordenación por precio y últimas habitaciones)
('HTL-001', 'Hotel Gran Vía', 'Madrid', 4, 140.0, 12),
('HTL-002', 'Palace Royal', 'Madrid', 5, 320.0, 2), -- "Últimas habitaciones"
('HTL-003', 'Hostal Sol', 'Madrid', 3, 75.0, 20),

-- Hoteles en Barcelona
('HTL-004', 'Ramblas Comfort', 'Barcelona', 3, 95.0, 8),
('HTL-005', 'Sea View Hotel', 'Barcelona', 5, 280.0, 15),

-- Hoteles en Valencia (Caso: Ciudad existe pero sin disponibilidad)
('HTL-006', 'Turia Suites', 'Valencia', 4, 110.0, 0),
('HTL-007', 'Mediterra Inn', 'Valencia', 3, 65.0, 0),

-- Hoteles en Bilbao
('HTL-008', 'Nervión Boutique', 'Bilbao', 4, 130.0, 4); -- "Últimas habitaciones"