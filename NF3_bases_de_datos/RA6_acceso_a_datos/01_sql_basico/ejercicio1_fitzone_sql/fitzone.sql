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
-- e) Luis cumple años: su edad pasa a 27
update socios
set edad = 27
where nick = "luis26";
-- f) borrar el pedido de luis26
delete from pedidos
where usuario = "luis26";
-- g) comprobar que solo quedan los 2 pedidos de Ana
select *
from pedidos;

-- EXPERIMENTOS!!!!!!
-- (probados en una copia de la base de datos, para no cambiar los datos de fitzone)

-- a) Insertar otro socio con el nick 'ana18'
-- INSERT INTO socios (nombre, edad, nick, password) VALUES ('Eva', 30, 'ana18', '1234');
-- Respuesta: ERROR #1062 - Duplicate entry 'ana18' for key 'nick'
-- No se guarda nada: la columna nick es UNIQUE y ese valor ya existe.

-- b) Insertar un socio con la edad 'hola'
-- INSERT INTO socios (nombre, edad, nick, password) VALUES ('Eva', 'hola', 'eva30', '1234');
-- Respuesta: NO da error, solo un aviso (Incorrect integer value: 'hola').
-- El socio se guarda con edad 0: XAMPP viene en modo "no estricto" y convierte el dato.

-- c) Insertar un socio con un nick de más de 10 caracteres
-- INSERT INTO socios (nombre, edad, nick, password) VALUES ('Raul', 22, 'nickdemasiadolargo', '1234');
-- Respuesta: NO da error, solo un aviso (Data truncated for column 'nick').
-- Se guarda cortado a 10 letras: 'nickdemasi'. Raul no podría entrar con el nick que escribió.

-- d) Borrar a Marta (id 4) e insertar un socio nuevo. ¿Qué id le toca?
-- DELETE FROM socios WHERE nick = 'marta40';
-- INSERT INTO socios (nombre, edad, nick, password) VALUES ('Sara', 35, 'sara35', '1234');
-- Respuesta: NO le toca el 4. AUTO_INCREMENT nunca reutiliza un id borrado.
-- En la prueba le tocó el 8: el 5 lo gastó el INSERT que falló en a), y el 6 y el 7 los de b) y c).


-- PREGUNTAS!!!!!!

-- 1) ¿Para qué sirve la clave primaria? ¿Por qué el id no lo escribimos nosotros?
-- Respuesta: identifica cada fila de forma única (no se repite y no puede ser NULL).
-- El id lo pone la base de datos con AUTO_INCREMENT, así nunca se repite aunque
-- se registren dos socios a la vez.

-- 2) ¿Por qué el nick es UNIQUE y el nombre no?
-- Respuesta: puede haber dos socios que se llamen Luis, pero el nick sirve para entrar
-- en la web: si se repitiera, no sabríamos cuál de los dos es.

-- 3) ¿Qué pasaría con DELETE FROM pedidos; sin WHERE?
-- Respuesta: se borran TODOS los pedidos, sin avisar. La tabla sigue existiendo, pero vacía.
-- (Para borrar la tabla entera sería DROP TABLE pedidos;)

-- 4) Si la base de datos "arregla" los datos incorrectos sin dar error, ¿quién los comprueba?
-- Respuesta: PHP, en el servidor, ANTES del INSERT (que la edad sea un número, que el nick
-- no pase de 10 caracteres...). Las restricciones de la tabla son la última barrera.
