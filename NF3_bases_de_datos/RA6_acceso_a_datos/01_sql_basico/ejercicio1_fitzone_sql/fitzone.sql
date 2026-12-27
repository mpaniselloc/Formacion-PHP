CREATE DATABASE fitzone CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE fitzone;
CREATE TABLE socios (
  id int AUTO_INCREMENT PRIMARY KEY,
  nombre varchar(100) NOT NULL,
  edad int NOT NULL,
  nick varchar (10) NOT NULL UNIQUE,
  password varchar(255) NOT NULL
);
CREATE TABLE pedidos (
  id int AUTO_INCREMENT PRIMARY KEY,
  producto varchar (255) NOT NULL,
  codigo varchar (13) NOT NULL,
  fecha date NOT NULL,
  usuario varchar (10) NOT NULL
);
INSERT INTO socios (nombre, edad, nick, password)
VALUES ('Ana', 18, 'ana18', 1234),
  ('Pepe', 65, 'pepe65', 'pepe65'),
  ('Luis', 26, 'luis26', 'luis26'),
  ('Marta', 40, 'marta40', 123456);
INSERT INTO pedidos (producto, codigo, fecha, usuario)
VALUES (
    'Proteína whey vainilla 1 kg',
    'FZ0001',
    '2026-12-01',
    'ana18'
  ),
  (
    'Guantes de entrenamiento',
    'FZ0004',
    '2026-12-05',
    'ana18'
  ),
  (
    'Comba de velocidad',
    'FZ0009',
    '2026-12-10',
    'luis26'
  );
-- a) todos los socios
SELECT *
from socios;
-- b) nombre y edad de los socios menores de 40, del más joven al más mayor
SELECT nombre,
  edad
from socios
where edad < 40
order by edad asc;
-- c) los pedidos de ana18
SELECT *
from pedidos
where usuario = "ana18";
-- d) cuántos socios hay
SELECT count(*)
from socios;