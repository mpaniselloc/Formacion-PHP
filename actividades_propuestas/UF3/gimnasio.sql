-- Base de datos para las actividades de UF3. Importar en phpMyAdmin (pestaña Importar).
CREATE DATABASE IF NOT EXISTS gimnasio CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE gimnasio;

DROP TABLE IF EXISTS socios;
CREATE TABLE socios (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60)  NOT NULL,
    email  VARCHAR(100) NOT NULL,
    plan   VARCHAR(20)  NOT NULL,
    cuota  DECIMAL(6,2) NOT NULL
);

INSERT INTO socios (nombre, email, plan, cuota) VALUES
('Ana López',    'ana@fitzone.es',    'premium', 45.00),
('Pepe Ruiz',    'pepe@fitzone.es',   'básico',  30.00),
('Lucía Martín', 'lucia@fitzone.es',  'premium', 45.00),
('Carlos Gil',   'carlos@fitzone.es', 'total',   60.00),
('Marta Sanz',   'marta@fitzone.es',  'básico',  30.00),
('Javier Ortiz', 'javier@fitzone.es', 'total',   60.00);
