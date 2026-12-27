# RA6 · Acceso a datos, seguridad e integridad — Solucionario

> Respuestas de [preguntas/RA6.md](../preguntas/RA6.md), con la misma numeración.

## A · Tipo test

**1.** ¿Qué instrucción SQL añade una fila?

✅ **d)** `INSERT INTO`

`CREATE TABLE` crea la tabla; `INSERT INTO` mete datos en ella.

**2.** ¿Qué significa CRUD?

✅ **c)** Create, Read, Update, Delete

En SQL: `INSERT`, `SELECT`, `UPDATE` y `DELETE`.

**3.** ¿Qué pasa si ejecutas `DELETE FROM pedidos;`?

✅ **d)** Se borran todas las filas de la tabla

No hay error ni confirmación. La tabla sigue existiendo, pero vacía. Para borrar la tabla es `DROP TABLE`.

**4.** ¿Qué garantiza `PRIMARY KEY`?

✅ **a)** Que cada fila se identifica de forma única y sin nulos

Es única y no admite `NULL`. Solo hay una por tabla.

**5.** ¿Qué restricción evita que dos socios tengan el mismo nick?

✅ **c)** `UNIQUE`

Al insertar un nick repetido, MariaDB da el error 1062 (*Duplicate entry*).

**6.** ¿Para qué sirve una `FOREIGN KEY`?

✅ **b)** Para que un valor tenga que existir en otra tabla

Protege las relaciones: no se puede crear un pedido de un socio que no existe.

**7.** ¿Qué es PDO?

✅ **d)** Una forma de acceder a bases de datos desde PHP, válida para varios gestores

También existe MySQLi, que solo sirve para MySQL/MariaDB.

**8.** ¿Cuál es la mejor defensa contra la inyección SQL?

✅ **d)** Las consultas preparadas con parámetros

El valor se trata siempre como un dato y no puede cambiar la consulta. `htmlspecialchars` protege la salida HTML, que es otro problema.

**9.** ¿Qué devuelve `$stmt->fetch(PDO::FETCH_ASSOC)` si no hay resultados?

✅ **d)** `false`

En cambio, `fetchAll()` devuelve un array vacío.

**10.** ¿Qué hace `ROLLBACK`?

✅ **a)** Deshace los cambios de la transacción

`COMMIT` confirma. `ROLLBACK` deja todo como estaba al empezar.

**11.** ¿Qué consulta devuelve los socios del más joven al más mayor?

✅ **b)** `SELECT * FROM socios ORDER BY edad ASC;`

`ASC` es ascendente (y el valor por defecto); `DESC`, descendente.

**12.** ¿Dónde se deben guardar las credenciales de la base de datos?

✅ **a)** En un archivo de configuración en el servidor, fuera de la parte pública y del repositorio

En nuestros proyectos es `config.ini`, que está en `.gitignore`.

**13.** ¿Qué juego de caracteres se recomienda en la conexión?

✅ **a)** `utf8mb4`

Admite todos los caracteres: tildes, eñes y emojis. Así no salen símbolos raros.

**14.** ¿Qué es el principio de mínimos privilegios?

✅ **b)** Que el usuario de la base de datos tenga solo los permisos que necesita

Si la aplicación no crea ni borra tablas, su usuario no necesita `CREATE` ni `DROP`. Así, un ataque hace menos daño.

## B · Preguntas cortas

**15.** ¿Qué diferencia hay entre `query()`, `prepare()` y `execute()` en PDO?

- `query()`: ejecuta directamente una consulta **fija**, sin datos del usuario.
- `prepare()`: prepara la consulta con **marcadores** (`:nick`).
- `execute()`: la ejecuta dando valor a esos marcadores.

**16.** ¿Qué es la inyección SQL?

Un ataque en el que el usuario escribe un texto que **cambia la consulta** porque se ha concatenado dentro del SQL. Puede servir para entrar sin contraseña, ver datos de otros o borrarlos.

**17.** ¿Qué diferencia hay entre `fetch()` y `fetchAll()`?

`fetch()` devuelve **una** fila, o `false` si no hay más. `fetchAll()` devuelve **todas** en un array de arrays, o `[]` si no hay ninguna. Con `fetch()` buscamos un usuario; con `fetchAll()` hacemos un listado.

**18.** ¿Qué es una transacción y cuándo se usa?

Un grupo de operaciones que se hacen **todas o ninguna**. Se usa cuando dependen unas de otras, por ejemplo crear un pedido y descontar el stock.

**19.** ¿Qué hacen `NOT NULL`, `DEFAULT` y `CHECK`?

- `NOT NULL`: la columna no puede quedarse sin valor.
- `DEFAULT`: valor que se pone si no se indica ninguno.
- `CHECK`: condición que debe cumplirse, por ejemplo `CHECK (edad >= 16)`.

**20.** Si ya validas en PHP, ¿para qué quieres restricciones en la base de datos?

Se complementan. Las restricciones son la **última barrera**: protegen si hay un fallo en el código, si otro programa escribe en la base de datos o si dos peticiones llegan a la vez.

**21.** ¿Qué lleva la cadena de conexión (DSN) de PDO?

El gestor, el servidor, la base de datos y el juego de caracteres: `mysql:host=localhost;dbname=fitzone;charset=utf8mb4`. El usuario y la contraseña se pasan aparte.

**22.** ¿Por qué se captura `PDOException`? ¿Qué se le enseña al usuario?

Para controlar un fallo de conexión o de consulta. Al usuario se le muestra un mensaje general («No se puede acceder ahora mismo») y el detalle se guarda en un registro. El error completo puede revelar tablas, rutas o usuarios.

**23.** ¿Cómo se relacionan dos tablas «un socio tiene muchos pedidos»?

La tabla del lado «muchos» (`pedidos`) guarda la clave del otro: una columna `socio_id` que es `FOREIGN KEY` y apunta a `socios(id)`.

**24.** No se puede usar un marcador para el nombre de una columna en `ORDER BY`. ¿Cómo lo haces seguro?

Con una **lista de valores permitidos**: se comprueba con `in_array($orden, ["nombre", "edad"], true)` y, si no está, se usa una columna por defecto. Los marcadores solo valen para **valores**.

## C · Leer y corregir código

**25.** Tabla `socios`: Ana 18, Pepe 65, Luis 26, Marta 40. ¿Qué devuelve?

**Marta** (40) y **Luis** (26), en ese orden. Ana no llega a 26 y Pepe no es menor de 65.

**26.** Escribe el SQL para: a) añadir a Eva, 30 años, nick `eva30`; b) cambiar la edad de `luis26` a 27; c) borrar los pedidos de `luis26`; d) contar los socios.

```sql
INSERT INTO socios (nombre, edad, nick) VALUES ('Eva', 30, 'eva30');
UPDATE socios SET edad = 27 WHERE nick = 'luis26';
DELETE FROM pedidos WHERE usuario = 'luis26';
SELECT COUNT(*) FROM socios;
```

En b) y c), sin `WHERE` cambiarías o borrarías **todas** las filas.

**27.** En el campo usuario alguien escribe `' OR '1'='1`. ¿Qué consulta se ejecuta?

**Se envía al navegador:**

```
SELECT * FROM socios WHERE nick = '' OR '1'='1'
```

`'1'='1'` siempre es verdad, así que devuelve **todos** los socios: es una inyección SQL. Se evita con `prepare("SELECT * FROM socios WHERE nick = :nick")` y `execute(["nick" => $nick])`.

**28.** ¿Qué se muestra? (Usa una base de datos en memoria.)

**Se envía al navegador:**

```
Array ( [id] => 2 [nick] => o'brien ) bool(false)
```

La comilla de `o'brien` no rompe nada, porque viaja como dato. La misma sentencia preparada se puede ejecutar varias veces. Cuando no hay fila, `fetch()` da `false`.

**29.** ¿Qué se muestra? ¿Qué ha pasado con la reserva?

**Se envía al navegador:**

```
Deshecho. 0
```

El segundo `INSERT` falla por el `NOT NULL`, salta la excepción y `rollBack()` deshace también el primero. Quedan 0 filas: todo o nada.

**30.** ¿Qué fallo tiene este login?

Nunca encontrará a nadie, porque `password_hash()` genera un hash **distinto** cada vez. Hay que buscar solo por nick y comprobar después:

```php
$stmt = $db->prepare("SELECT * FROM socios WHERE nick = :n");
$stmt->execute(["n" => $nick]);
$socio = $stmt->fetch(PDO::FETCH_ASSOC);
if ($socio && password_verify($clave, $socio["password"])) { /* correcto */ }
```

**31.** Hay dos tablas: `socios(id, nombre)` y `pedidos(id, producto, socio_id)`. Escribe la consulta que muestra cada producto con el nombre de quien lo pidió.

```sql
SELECT pedidos.producto, socios.nombre
FROM pedidos
JOIN socios ON pedidos.socio_id = socios.id;
```

`JOIN` une cada pedido con el socio cuyo `id` coincide con `socio_id`.

**32.** Encuentra los errores de esta tabla:

- Sobra la **coma** después de la última columna: error de sintaxis.
- `id` es `AUTO_INCREMENT` pero no es clave: falta `PRIMARY KEY`.
- `password VARCHAR(20)` es muy corto para un hash, que ocupa 60 caracteres o más. Se usa `VARCHAR(255)`.
- `nick` y `password` deberían ser `NOT NULL`.

## D · Preguntas tipo examen (5 puntos)

**33.** El modelo de FitZone tiene este método (`$db` es una conexión PDO válida):

- a) `:nick` es un marcador, un hueco en la consulta. `execute()` le da el valor de la clave con el mismo nombre.
- b) Nada raro: el valor se trata como texto que se busca, no como SQL, así que no cambia la consulta.
- c) Un array asociativo, como `["id" => 1, "nombre" => "Ana"]`, o `false` si no existe.

**34.** Para comprar un producto se hacen dos operaciones: insertar el pedido y restar 1 al stock. La primera funciona y la segunda falla.

- a) Hay un pedido, pero el stock no ha bajado. Se podría vender más de lo que hay.
- b) Las dos operaciones dentro de una transacción:

```php
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
try {
    $db->beginTransaction();
    $stmt = $db->prepare("UPDATE productos SET stock = stock - 1 WHERE id = :id AND stock > 0");
    $stmt->execute(["id" => $id]);
    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException("Sin stock");
    }
    $stmt = $db->prepare("INSERT INTO pedidos (producto_id, socio_id) VALUES (:p, :s)");
    $stmt->execute(["p" => $id, "s" => $socio]);
    $db->commit();
} catch (Throwable $e) {
    $db->rollBack();
}
```

- c) Con la condición `stock > 0` en el propio `UPDATE` y comprobando que ha cambiado exactamente **una** fila. Mirar antes con un `SELECT` no basta, porque otro puede comprar en medio.

**35.** Diseña las tablas para un gimnasio con clases y socios, donde un socio puede apuntarse a muchas clases y una clase tiene muchos socios.

- a) Tres: `socios`, `clases` e `inscripciones`. Es una relación de muchos a muchos y necesita una tabla intermedia.
- b) `PRIMARY KEY` en las tres; en `inscripciones`, `socio_id` y `clase_id` como `FOREIGN KEY` y `NOT NULL`. `UNIQUE` en el nick del socio.
- c) Con una restricción sobre las dos columnas juntas: `UNIQUE (socio_id, clase_id)`.

**36.** Revisa la seguridad de este código y propón mejoras:

- **Inyección SQL:** `$id` se concatena. Con `?id=1 OR 1=1` borra todos. Usar `prepare` y `execute`.
- **Sin validar:** comprobar que es un entero positivo con `FILTER_VALIDATE_INT` y responder 400 si no.
- **Sin permisos:** no comprueba la sesión ni el rol.
- **Borra por GET:** bastaría un enlace para borrar. Debe ser POST (con un token CSRF).
- **Usuario `root` sin contraseña y en el código:** usar un usuario con mínimos privilegios y un archivo de configuración.
- **Dice «Borrado» siempre:** comprobar `rowCount()`. También falta `charset=utf8mb4`.

**37.** El modelo de una biblioteca tiene este método:

- a) `prepare()` prepara la estructura de la consulta, `:autor` es el hueco para el dato y `execute()` le da valor.
- b) Un array con dos arrays asociativos (`id` y `titulo`), o un array vacío `[]`.
- c) Funciona: la comilla forma parte del dato y no cambia la consulta. Concatenando, daría un error de sintaxis o permitiría una inyección.

**38.** Se borra un socio que tiene pedidos, y las tablas están unidas por una `FOREIGN KEY`.

- a) La base de datos **impide** el borrado, porque quedarían pedidos de un socio que no existe.
- b) Al borrar el socio se borran también sus pedidos.
- c) No borrarlos: hay que conservar las facturas. Es mejor marcar al socio como inactivo (una columna `activo`) y dejar la restricción por defecto.

**39.** Se ejecuta este código, que simula el pago de una cuota:

**Se envía al navegador:**

```
Cancelado. Ana: 20. Gimnasio: 0.
```

- a) El segundo `UPDATE`: el saldo de Ana sería -10 y el `CHECK` no lo permite.
- b) `Cancelado. Ana: 20. Gimnasio: 0.` `rollBack()` deshace también el ingreso.
- c) El gimnasio tendría 30 y Ana seguiría con 20: habría aparecido dinero de la nada.

**40.** Un formulario permite buscar por nick y el código concatena el valor:

- a) Con `' OR '1'='1` queda `… WHERE nick = '' OR '1'='1'`, que siempre es verdad.
- b) Con una consulta preparada:

```php
$stmt = $db->prepare("SELECT nombre, edad FROM socios WHERE nick = :nick");
$stmt->execute(["nick" => $_GET["nick"] ?? ""]);
$filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
```

- c) No. `htmlspecialchars()` es para mostrar datos en HTML, y con POST se puede enviar el mismo texto.

**41.** Tienes `socios(id, nombre)` y `pedidos(id, producto, socio_id)`. Ana tiene 2 pedidos, Luis 1 y Marta ninguno.

- a) Tres filas: Ana dos veces y Luis una. Marta no sale, porque `JOIN` solo devuelve los que coinciden.
- b) Con `LEFT JOIN`: Marta aparece con `producto` a `NULL`.
- c) Agrupando por socio:

```sql
SELECT s.nombre, COUNT(p.id) AS total
FROM socios s
LEFT JOIN pedidos p ON p.socio_id = s.id
GROUP BY s.id, s.nombre;
```

Con `COUNT(p.id)`, Marta sale con 0.

**42.** Este es el archivo de conexión de una aplicación:

- a) El gestor (`mysql`), el servidor (`host`), la base de datos (`dbname`) y la codificación (`charset`).
- b) La contraseña está escrita en el código (y acabará en el repositorio), usa `root` y muestra el error interno al usuario.
- c) Con las credenciales aparte:

```php
$c = parse_ini_file(__DIR__ . "/../config.ini");
try {
    $db = new PDO("mysql:host={$c['host']};dbname={$c['base']};charset=utf8mb4", $c["usuario"], $c["clave"]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("No se puede acceder ahora mismo");
}
```

`config.ini` va en `.gitignore` y fuera de la carpeta pública.

**43.** Dos personas se registran a la vez con el nick `ana18`. El código hace primero un `SELECT` para ver si existe y después un `INSERT`.

- a) Las dos hacen el `SELECT` antes de que ninguna haya insertado, y las dos ven que está libre.
- b) `UNIQUE` en la columna `nick`: la base de datos rechaza el segundo `INSERT`.
- c) Capturar la `PDOException` (en MariaDB, error 1062) y mostrar «Ese nick ya está en uso», sin enseñar el error técnico.

**44.** Se quiere actualizar la edad de un socio y se ejecuta:

**Se envía al navegador:**

```
1 0 45
```

- a) El número de filas afectadas por la última ejecución.
- b) `1 0 45`: Luis pasa a 27, `eva30` no existe (0 filas, y **no** es un error) y 18 + 27 = 45.
- c) Se cambiaría la edad de **todos** los socios.

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** El modelo de una aplicación dispone de este método. `$db` contiene una conexión PDO válida:

- a) `:ciudad` es un marcador de posición. `prepare()` prepara la estructura de la consulta y `execute()` asocia el valor de `$ciudad` al marcador del mismo nombre. El valor va como parámetro, no se une al texto SQL.
- b) Porque el valor se trata como un **dato**. Las comillas forman parte del texto que se busca (por ejemplo, `L'Hospitalet`) y no pueden cerrar la cadena ni añadir condiciones.
- c) Con dos clientes, un array con dos arrays asociativos. Sin resultados, un array vacío:

```
[["id" => 1, "nombre" => "Ana"], ["id" => 4, "nombre" => "Luis"]]
[]
```

**Idea clave:** una consulta preparada separa la **orden** de los **datos**.

**46.** **(Simulacro 1 · Pregunta 2)** Para prestar un libro, una aplicación hace dos operaciones en MariaDB con tablas transaccionales: insertar el préstamo y marcar el ejemplar como no disponible. La primera se realiza y la segunda falla.

- a) Habría un préstamo registrado de un libro que sigue apareciendo como disponible. Otra persona podría pedirlo, y quedarían dos préstamos del mismo ejemplar.
- b) Agrupando las dos operaciones. Si las dos van bien, se confirman con `COMMIT`; si falla cualquiera, `ROLLBACK` deshace también la primera:

```sql
BEGIN;
INSERT INTO prestamos (ejemplar_id, lector_id) VALUES (12, 5);
UPDATE ejemplares SET disponible = 0 WHERE id = 12 AND disponible = 1;
COMMIT;
-- Si algo falla: ROLLBACK en vez de COMMIT
```

- c) Que el ejemplar siga disponible. La forma segura es incluir `AND disponible = 1` en el `UPDATE` y comprobar que ha cambiado exactamente **una** fila antes de confirmar.

**Idea clave:** en una transacción se hace todo o no se hace nada.

**47.** **(Simulacro 2 · Pregunta 1)** El modelo dispone de este método (`$db` es una conexión PDO válida):

- a) `prepare()` envía la estructura de la consulta, `:email` reserva el lugar del dato y `execute()` proporciona su valor.
- b) Se busca un usuario cuyo email sea literalmente ese texto. No existe, así que no hay resultados. Si se hubiera concatenado, la condición sería siempre verdadera y devolvería un usuario sin saber su contraseña.
- c) Si existe, un array asociativo con `id`, `email` y `clave`; si no, `false`. Después se comprueba así:

```php
$u = buscarUsuario($db, $email);
if ($u && password_verify($clave, $u["clave"])) {
    // acceso correcto
}
```

**Idea clave:** `fetch()` devuelve una fila o `false`; `fetchAll()`, siempre un array.

**48.** **(Simulacro 2 · Pregunta 2)** Para transferir puntos entre dos clientes, una aplicación resta 50 puntos a uno y se los suma al otro. La resta se realiza y la suma falla.

- a) El primer cliente habría perdido 50 puntos que nadie ha recibido: la suma total ya no cuadraría.
- b) Con `beginTransaction()`, `commit()` y `rollBack()`:

```php
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->beginTransaction();
try {
    $resta = $db->prepare("UPDATE clientes SET puntos = puntos - 50 WHERE id = :id AND puntos >= 50");
    $resta->execute(["id" => $origen]);
    $suma = $db->prepare("UPDATE clientes SET puntos = puntos + 50 WHERE id = :id");
    $suma->execute(["id" => $destino]);
    if ($resta->rowCount() !== 1 || $suma->rowCount() !== 1) {
        throw new RuntimeException("No se puede transferir");
    }
    $db->commit();
} catch (Throwable $e) {
    $db->rollBack();
}
```

- c) Que el cliente tenga al menos 50 puntos. Se incluye en el propio `UPDATE` (`puntos >= 50`), para que dos transferencias a la vez no dejen un saldo negativo.

**Idea clave:** que una consulta no dé error no significa que haya cambiado algo: por eso se mira `rowCount()`.

**49.** **(Simulacro 3 · Pregunta 1)** El modelo dispone de este método (`$db` es una conexión PDO válida):

- a) Cada marcador recibe el valor de la clave con su nombre. El orden no importa, porque se relacionan por nombre.
- b) Protege la **estructura** de la consulta frente a una inyección. No comprueba que el dato tenga sentido: un precio de -5 se guardaría. Eso lo debe validar PHP, o un `CHECK` en la tabla.
- c) Devuelve `1` si se ha cambiado y `0` si el id no existe, sin dar error. En MariaDB también da `0` si el precio nuevo es igual al que ya tenía. Sin `WHERE`, se cambiaría el precio de **todos** los productos.

**Idea clave:** consulta preparada y validación se complementan; una no sustituye a la otra.

**50.** **(Simulacro 3 · Pregunta 2)** Al registrar una factura se inserta una fila en `facturas` y después una fila en `lineas` por cada producto. En la tercera línea se produce un error.

- a) Una factura **incompleta**, con dos líneas de las que debería tener. El total no coincidiría con sus productos.
- b) Se inicia la transacción antes de insertar la factura, se insertan todas las líneas dentro y se hace `COMMIT` solo al terminar la última. Si algo falla, `ROLLBACK` elimina también la factura y las dos primeras líneas.
- c) Una `FOREIGN KEY` de `lineas.factura_id` a `facturas.id`, para que no haya líneas sin factura; `NOT NULL` en los campos obligatorios; `CHECK (unidades > 0)`; y `UNIQUE` en el número de factura.

**Idea clave:** la transacción protege la **operación** completa; las restricciones protegen cada **dato**.

**51.** **(Simulacro 4 · Pregunta 1)** El modelo dispone de este método, que devuelve los productos más baratos que un precio:

**Se envía al navegador:**

```
Banco Goma 0
```

- a) `:max` es el marcador del precio máximo y `execute()` le asigna el valor de `$max`.
- b) `Banco Goma 0`. Los dos cuestan 100 o menos y `DESC` los ordena de mayor a menor precio.
- c) Un array vacío, y por eso `count()` da 0. No hace falta comprobar `false`: `foreach` sobre un array vacío simplemente no da ninguna vuelta.

**Idea clave:** «sin resultados» no es un error: es un array vacío.

**52.** **(Simulacro 4 · Pregunta 2)** Para anular un pedido, una aplicación cambia su estado a «anulado» y devuelve las unidades al stock. La primera operación se realiza y la segunda falla.

- a) El pedido aparece como anulado, pero sus unidades no han vuelto al stock. La tienda mostraría menos productos de los que tiene.
- b) Las dos operaciones dentro de la misma transacción: `BEGIN`, cambiar el estado, sumar las unidades y `COMMIT`. Si falla alguna, `ROLLBACK`, y el pedido vuelve a su estado anterior.
- c) Que su estado permita anularlo, en el propio `UPDATE`:

```sql
UPDATE pedidos SET estado = 'anulado' WHERE id = 30 AND estado = 'pendiente';
```

Si no cambia exactamente una fila, el pedido ya estaba anulado o no existe, y no se devuelve el stock. Si no, se sumaría dos veces.

**Idea clave:** la condición y el cambio van juntos en la misma sentencia para evitar problemas con peticiones simultáneas.
