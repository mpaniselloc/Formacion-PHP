# RA6 · Acceso a datos, seguridad e integridad

> Contesta en la libreta antes de mirar el [solucionario](../solucionario/RA6.md).

## A · Tipo test

**1.** ¿Qué instrucción SQL añade una fila?

- a) `UPDATE`
- b) `CREATE`
- c) `ADD ROW`
- d) `INSERT INTO`

**2.** ¿Qué significa CRUD?

- a) Connect, Run, Use, Disconnect
- b) Create, Return, Undo, Delete
- c) Create, Read, Update, Delete
- d) Copy, Read, Upload, Download

**3.** ¿Qué pasa si ejecutas `DELETE FROM pedidos;`?

- a) Se borra la tabla entera, con su estructura
- b) Se borra la primera fila
- c) Da error porque falta el `WHERE`
- d) Se borran todas las filas de la tabla

**4.** ¿Qué garantiza `PRIMARY KEY`?

- a) Que cada fila se identifica de forma única y sin nulos
- b) Que la tabla está cifrada
- c) Que se ordena por esa columna
- d) Que la columna es un número

**5.** ¿Qué restricción evita que dos socios tengan el mismo nick?

- a) `NOT NULL`
- b) `DEFAULT`
- c) `UNIQUE`
- d) `CHECK`

**6.** ¿Para qué sirve una `FOREIGN KEY`?

- a) Para cifrar una columna
- b) Para que un valor tenga que existir en otra tabla
- c) Para conectarse desde fuera
- d) Para traducir los datos

**7.** ¿Qué es PDO?

- a) Un tipo de consulta SQL
- b) Un gestor de bases de datos
- c) Un formato de archivo
- d) Una forma de acceder a bases de datos desde PHP, válida para varios gestores

**8.** ¿Cuál es la mejor defensa contra la inyección SQL?

- a) `htmlspecialchars()`
- b) Usar POST en vez de GET
- c) El atributo `required`
- d) Las consultas preparadas con parámetros

**9.** ¿Qué devuelve `$stmt->fetch(PDO::FETCH_ASSOC)` si no hay resultados?

- a) `null`
- b) `[]`
- c) Un error
- d) `false`

**10.** ¿Qué hace `ROLLBACK`?

- a) Deshace los cambios de la transacción
- b) Confirma los cambios
- c) Repite la última consulta
- d) Borra la base de datos

**11.** ¿Qué consulta devuelve los socios del más joven al más mayor?

- a) `SELECT * FROM socios ORDER BY edad DESC;`
- b) `SELECT * FROM socios ORDER BY edad ASC;`
- c) `SELECT * FROM socios WHERE edad;`
- d) `SORT socios BY edad;`

**12.** ¿Dónde se deben guardar las credenciales de la base de datos?

- a) En un archivo de configuración en el servidor, fuera de la parte pública y del repositorio
- b) En una cookie
- c) En JavaScript
- d) En un comentario HTML

**13.** ¿Qué juego de caracteres se recomienda en la conexión?

- a) `utf8mb4`
- b) `ascii`
- c) `latin1`
- d) `json`

**14.** ¿Qué es el principio de mínimos privilegios?

- a) Que haya pocos usuarios
- b) Que el usuario de la base de datos tenga solo los permisos que necesita
- c) Que las contraseñas sean cortas
- d) Que solo el administrador use la web

## B · Preguntas cortas

**15.** ¿Qué diferencia hay entre `query()`, `prepare()` y `execute()` en PDO?

**16.** ¿Qué es la inyección SQL?

**17.** ¿Qué diferencia hay entre `fetch()` y `fetchAll()`?

**18.** ¿Qué es una transacción y cuándo se usa?

**19.** ¿Qué hacen `NOT NULL`, `DEFAULT` y `CHECK`?

**20.** Si ya validas en PHP, ¿para qué quieres restricciones en la base de datos?

**21.** ¿Qué lleva la cadena de conexión (DSN) de PDO?

**22.** ¿Por qué se captura `PDOException`? ¿Qué se le enseña al usuario?

**23.** ¿Cómo se relacionan dos tablas «un socio tiene muchos pedidos»?

**24.** No se puede usar un marcador para el nombre de una columna en `ORDER BY`. ¿Cómo lo haces seguro?

## C · Leer y corregir código

**25.** Tabla `socios`: Ana 18, Pepe 65, Luis 26, Marta 40. ¿Qué devuelve?

```sql
SELECT nombre FROM socios
WHERE edad >= 26 AND edad < 65
ORDER BY edad DESC;
```

**26.** Escribe el SQL para: a) añadir a Eva, 30 años, nick `eva30`; b) cambiar la edad de `luis26` a 27; c) borrar los pedidos de `luis26`; d) contar los socios.

**27.** En el campo usuario alguien escribe `' OR '1'='1`. ¿Qué consulta se ejecuta?

```php
<?php
$nick = "' OR '1'='1";     // lo que ha escrito el usuario
echo "SELECT * FROM socios WHERE nick = '$nick'";
```

**28.** ¿Qué se muestra? (Usa una base de datos en memoria.)

```php
<?php
$db = new PDO("sqlite::memory:");
$db->exec("CREATE TABLE socios (id INTEGER PRIMARY KEY, nick TEXT)");
$stmt = $db->prepare("INSERT INTO socios (nick) VALUES (:nick)");
foreach (["ana18", "o'brien"] as $nick) {
    $stmt->execute(["nick" => $nick]);
}
$stmt = $db->prepare("SELECT id, nick FROM socios WHERE nick = :nick");
$stmt->execute(["nick" => "o'brien"]);
print_r($stmt->fetch(PDO::FETCH_ASSOC));
$stmt->execute(["nick" => "nadie"]);
var_dump($stmt->fetch(PDO::FETCH_ASSOC));
```

**29.** ¿Qué se muestra? ¿Qué ha pasado con la reserva?

```php
<?php
$db = new PDO("sqlite::memory:");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec("CREATE TABLE reservas (socio TEXT NOT NULL)");
try {
    $db->beginTransaction();
    $db->exec("INSERT INTO reservas VALUES ('ana18')");
    $db->exec("INSERT INTO reservas VALUES (NULL)");
    $db->commit();
} catch (PDOException $e) {
    $db->rollBack();
    echo "Deshecho. ";
}
echo $db->query("SELECT COUNT(*) FROM reservas")->fetchColumn();
```

**30.** ¿Qué fallo tiene este login?

```php
$stmt = $db->prepare("SELECT * FROM socios WHERE nick = :n AND password = :p");
$stmt->execute(["n" => $nick, "p" => password_hash($clave, PASSWORD_DEFAULT)]);
$socio = $stmt->fetch();
```

**31.** Hay dos tablas: `socios(id, nombre)` y `pedidos(id, producto, socio_id)`. Escribe la consulta que muestra cada producto con el nombre de quien lo pidió.

**32.** Encuentra los errores de esta tabla:

```sql
CREATE TABLE socios (
  id INT AUTO_INCREMENT,
  nombre VARCHAR(50) NOT NULL,
  nick VARCHAR(10) UNIQUE,
  password VARCHAR(20),
);
```

## D · Preguntas tipo examen (5 puntos)

**33.** El modelo de FitZone tiene este método (`$db` es una conexión PDO válida):

```php
function buscarPorNick(PDO $db, string $nick): array|false {
    $stmt = $db->prepare("SELECT id, nombre FROM socios WHERE nick = :nick");
    $stmt->execute(["nick" => $nick]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
```

- a) ¿Cómo se relacionan `:nick` y `execute()`?
- b) ¿Qué pasa si `$nick` contiene comillas?
- c) ¿Qué devuelve si lo encuentra y si no?

**34.** Para comprar un producto se hacen dos operaciones: insertar el pedido y restar 1 al stock. La primera funciona y la segunda falla.

- a) ¿Qué problema queda?
- b) Escribe el código con una transacción PDO.
- c) ¿Cómo evitas vender sin stock si dos personas compran a la vez?

**35.** Diseña las tablas para un gimnasio con clases y socios, donde un socio puede apuntarse a muchas clases y una clase tiene muchos socios.

- a) ¿Cuántas tablas necesitas y por qué?
- b) ¿Qué claves y restricciones pondrías?
- c) ¿Cómo evitas que un socio se apunte dos veces a la misma clase?

**36.** Revisa la seguridad de este código y propón mejoras:

```php
$db = new PDO("mysql:host=localhost;dbname=fitzone", "root", "");
$id = $_GET["id"];
$db->exec("DELETE FROM socios WHERE id = $id");
echo "Borrado";
```

**37.** El modelo de una biblioteca tiene este método:

```php
function librosDe(PDO $db, string $autor): array {
    $stmt = $db->prepare("SELECT id, titulo FROM libros WHERE autor = :autor ORDER BY titulo");
    $stmt->execute(["autor" => $autor]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
```

- a) Explica qué hacen `prepare()`, `:autor` y `execute()`.
- b) ¿Qué devuelve si hay dos libros? ¿Y si no hay ninguno?
- c) ¿Qué pasa si `$autor` es `O'Donnell`?

**38.** Se borra un socio que tiene pedidos, y las tablas están unidas por una `FOREIGN KEY`.

- a) ¿Qué ocurre por defecto?
- b) ¿Qué cambia con `ON DELETE CASCADE`?
- c) ¿Qué opción elegirías para pedidos ya facturados?

**39.** Se ejecuta este código, que simula el pago de una cuota:

```php
<?php
$db = new PDO("sqlite::memory:");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec("CREATE TABLE cuentas (nombre TEXT, saldo INTEGER CHECK (saldo >= 0))");
$db->exec("INSERT INTO cuentas VALUES ('Ana', 20), ('Gimnasio', 0)");
try {
    $db->beginTransaction();
    $db->exec("UPDATE cuentas SET saldo = saldo + 30 WHERE nombre = 'Gimnasio'");
    $db->exec("UPDATE cuentas SET saldo = saldo - 30 WHERE nombre = 'Ana'");
    $db->commit();
    echo "Pagado. ";
} catch (PDOException $e) {
    $db->rollBack();
    echo "Cancelado. ";
}
foreach ($db->query("SELECT nombre, saldo FROM cuentas") as $c) {
    echo "$c[nombre]: $c[saldo]. ";
}
```

- a) ¿Qué instrucción falla y por qué?
- b) ¿Qué se muestra?
- c) ¿Qué habría quedado sin la transacción?

**40.** Un formulario permite buscar por nick y el código concatena el valor:

```php
$sql = "SELECT nombre, edad FROM socios WHERE nick = '" . $_GET["nick"] . "'";
$filas = $db->query($sql)->fetchAll();
```

- a) Escribe un valor de `nick` que devuelva todos los socios y la consulta que resulta.
- b) Corrige el código.
- c) ¿Serviría usar `htmlspecialchars()` o cambiar a POST?

**41.** Tienes `socios(id, nombre)` y `pedidos(id, producto, socio_id)`. Ana tiene 2 pedidos, Luis 1 y Marta ninguno.

- a) ¿Qué devuelve `SELECT s.nombre, p.producto FROM socios s JOIN pedidos p ON p.socio_id = s.id`? ¿Sale Marta?
- b) ¿Cómo harías que saliera?
- c) Escribe la consulta que cuenta los pedidos de cada socio.

**42.** Este es el archivo de conexión de una aplicación:

```php
try {
    $db = new PDO("mysql:host=localhost;dbname=fitzone;charset=utf8mb4", "root", "1234");
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
```

- a) ¿Qué indica cada parte del primer argumento?
- b) ¿Qué problemas de seguridad ves?
- c) Reescríbelo leyendo un `config.ini`.

**43.** Dos personas se registran a la vez con el nick `ana18`. El código hace primero un `SELECT` para ver si existe y después un `INSERT`.

- a) ¿Cómo es posible que se cree dos veces?
- b) ¿Qué restricción lo evita?
- c) ¿Qué debe hacer PHP cuando salta esa restricción?

**44.** Se quiere actualizar la edad de un socio y se ejecuta:

```php
<?php
$db = new PDO("sqlite::memory:");
$db->exec("CREATE TABLE socios (nick TEXT, edad INTEGER)");
$db->exec("INSERT INTO socios VALUES ('ana18', 18), ('luis26', 26)");
$stmt = $db->prepare("UPDATE socios SET edad = :edad WHERE nick = :nick");
$stmt->execute(["edad" => 27, "nick" => "luis26"]);
echo $stmt->rowCount() . " ";
$stmt->execute(["edad" => 40, "nick" => "eva30"]);
echo $stmt->rowCount() . " ";
echo $db->query("SELECT SUM(edad) FROM socios")->fetchColumn();
```

- a) ¿Qué devuelve `rowCount()`?
- b) ¿Qué se muestra?
- c) ¿Qué pasaría sin el `WHERE`?

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** El modelo de una aplicación dispone de este método. `$db` contiene una conexión PDO válida:

```php
function buscarPorCiudad(PDO $db, string $ciudad): array {
    $sql = "SELECT id, nombre FROM clientes WHERE ciudad = :ciudad";
    $stmt = $db->prepare($sql);
    $stmt->execute(["ciudad" => $ciudad]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
```

- a) Explica cómo se relacionan `:ciudad` y el valor que se pasa a `execute()`.
- b) Razona por qué unas comillas en `$ciudad` no deberían modificar la consulta.
- c) Indica qué devuelve si encuentra dos clientes y si no encuentra ninguno.

**46.** **(Simulacro 1 · Pregunta 2)** Para prestar un libro, una aplicación hace dos operaciones en MariaDB con tablas transaccionales: insertar el préstamo y marcar el ejemplar como no disponible. La primera se realiza y la segunda falla.

- a) Explica qué inconsistencia quedaría si cada operación se confirmara por separado.
- b) Describe cómo usarías una transacción.
- c) ¿Qué condición comprobarías antes de marcar el ejemplar?

**47.** **(Simulacro 2 · Pregunta 1)** El modelo dispone de este método (`$db` es una conexión PDO válida):

```php
function buscarUsuario(PDO $db, string $email): array|false {
    $stmt = $db->prepare("SELECT id, email, clave FROM usuarios WHERE email = :email");
    $stmt->execute(["email" => $email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
```

- a) Explica la función de `prepare()`, del marcador y de `execute()`.
- b) Un usuario escribe `x' OR '1'='1` en el email. Razona qué ocurre.
- c) Indica qué devuelve si el usuario existe y si no, y cómo se comprobaría después la contraseña.

**48.** **(Simulacro 2 · Pregunta 2)** Para transferir puntos entre dos clientes, una aplicación resta 50 puntos a uno y se los suma al otro. La resta se realiza y la suma falla.

- a) Explica qué inconsistencia quedaría sin una transacción.
- b) Describe con PDO cómo confirmarías o desharías las dos operaciones.
- c) ¿Qué condición debe comprobarse antes de restar?

**49.** **(Simulacro 3 · Pregunta 1)** El modelo dispone de este método (`$db` es una conexión PDO válida):

```php
function cambiarPrecio(PDO $db, int $id, float $precio): int {
    $stmt = $db->prepare("UPDATE productos SET precio = :precio WHERE id = :id");
    $stmt->execute(["precio" => $precio, "id" => $id]);
    return $stmt->rowCount();
}
```

- a) Explica cómo se relacionan los dos marcadores con los valores. ¿Importa su orden en el array?
- b) Razona qué protege la consulta preparada y qué **no** comprueba.
- c) Indica qué devuelve si cambia el precio de un producto y si el id no existe. ¿Qué pasaría sin el `WHERE`?

**50.** **(Simulacro 3 · Pregunta 2)** Al registrar una factura se inserta una fila en `facturas` y después una fila en `lineas` por cada producto. En la tercera línea se produce un error.

- a) Explica qué quedaría en la base de datos si se confirmara cada operación por separado.
- b) Describe cómo utilizarías una transacción.
- c) ¿Qué restricciones de la base de datos ayudarían a mantener la integridad?

**51.** **(Simulacro 4 · Pregunta 1)** El modelo dispone de este método, que devuelve los productos más baratos que un precio:

```php
<?php
function baratos(PDO $db, float $max): array {
    $stmt = $db->prepare("SELECT nombre, precio FROM productos WHERE precio <= :max ORDER BY precio DESC");
    $stmt->execute(["max" => $max]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
$db = new PDO("sqlite::memory:");
$db->exec("CREATE TABLE productos (nombre TEXT, precio REAL)");
$db->exec("INSERT INTO productos VALUES ('Goma', 10), ('Remo', 200), ('Banco', 90)");
foreach (baratos($db, 100) as $p) {
    echo $p["nombre"] . " ";
}
echo count(baratos($db, 5));
```

- a) Explica la relación entre `:max` y `execute()`.
- b) Indica qué se muestra y en qué orden.
- c) ¿Qué devuelve `baratos($db, 5)`? ¿Hay que comprobar si es `false` antes del `foreach`?

**52.** **(Simulacro 4 · Pregunta 2)** Para anular un pedido, una aplicación cambia su estado a «anulado» y devuelve las unidades al stock. La primera operación se realiza y la segunda falla.

- a) Explica qué inconsistencia podría quedar.
- b) Describe cómo utilizarías una transacción.
- c) ¿Qué comprobarías para que un pedido no se pueda anular dos veces?
