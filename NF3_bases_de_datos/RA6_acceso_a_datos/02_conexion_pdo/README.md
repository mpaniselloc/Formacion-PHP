# NF3 · Parte 02 — Conectar PHP con la base de datos (MySQLi y PDO)

En la Parte 01 escribías el SQL a mano en phpMyAdmin. Ahora lo hará **tu código PHP**: se conecta a la base de datos, le envía una consulta, recibe las filas y las muestra en una página.

---

## 1. Dos formas de conectarse: MySQLi y PDO

PHP trae dos clases para hablar con una base de datos:

| | **MySQLi** | **PDO** |
|---|---|---|
| Se crea con | `new mysqli(...)` | `new PDO(...)` |
| Sirve para | Solo MySQL y MariaDB | MySQL, MariaDB, PostgreSQL, SQLite… |
| La idea | La misma: conectar → consultar → recoger filas | La misma |

**En este curso programamos con MySQLi.** Al final (apartado 7) está el mismo código con PDO, para saber leerlo.

```
Navegador ──► PHP ──(mysqli)──► MariaDB
                     SQL ►
                   ◄ filas
Navegador ◄── HTML
```

El navegador **nunca** habla con la base de datos: solo lo hace PHP.

> 📒 **Apunta:** el objeto `mysqli` (o `PDO`) **es la conexión** con la base de datos.

## 2. Conectarse

```php
$conexion = new mysqli("localhost", "root", "", "fitzone");
$conexion->set_charset("utf8mb4");
```

El constructor recibe cuatro datos, **en este orden**:

| Orden | Dato | Ejemplo |
|---|---|---|
| 1.º | Servidor | `"localhost"` (este mismo ordenador) |
| 2.º | Usuario de la base de datos | `"root"` (no es el usuario de tu web) |
| 3.º | Contraseña | `""` (en XAMPP está vacía) |
| 4.º | Base de datos | `"fitzone"` |

`set_charset("utf8mb4")` hace que las tildes y las eñes lleguen bien.

> 📒 **Apunta:** `new mysqli(servidor, usuario, contraseña, base de datos)` y después `set_charset("utf8mb4")`.

## 3. Si la conexión falla: `try` y `catch`

Si MySQL está apagado o la contraseña está mal, `mysqli` **lanza una excepción**: el programa se detiene con un `Fatal error` que enseña rutas y nombres internos. No queremos que el usuario vea eso.

```php
try {
    $conexion = new mysqli("localhost", "root", "", "fitzone");
    $conexion->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());                              // el detalle, para el programador
    exit("No se puede acceder a los datos ahora mismo");      // el mensaje, para el usuario
}
```

- `try { … }` → «**intenta** hacer esto».
- `catch (mysqli_sql_exception $e) { … }` → «si falla, haz esto otro». `$e` es el error, y `$e->getMessage()`, su texto.
- `error_log(…)` → escribe el error en el registro del servidor, que el usuario no ve.
- `exit(…)` → muestra el mensaje y termina: sin conexión no se puede continuar. `die(…)` hace lo mismo.

**También verás esta otra forma:**

```php
if ($conexion->connect_error) {
    die("Error en la conexión");
}
```

Era la habitual en versiones anteriores. Desde **PHP 8.1**, si falla la conexión salta la excepción en la línea del `new mysqli`, así que el programa **no llega** a ese `if`. Por eso usamos `try … catch`.

> 📒 **Apunta:** la conexión va dentro de un `try`. En el `catch`: el detalle al **registro** (`error_log`) y un mensaje general al **usuario**.

## 4. Pedir datos: `query()` y `fetch_all()`

Son **dos pasos**:

```php
$resultado = $conexion->query("SELECT nombre, edad FROM socios ORDER BY nombre");   // 1. enviar la consulta
$socios = $resultado->fetch_all(MYSQLI_ASSOC);                                      // 2. recoger las filas
```

1. `query()` envía el SQL y devuelve un objeto con el resultado. Todavía **no** son los datos.
2. `fetch_all()` recoge **todas** las filas en un array.

`$socios` es un **array de arrays**, como los que ya conoces de la NF1:

```php
[
    ["nombre" => "Ana",  "edad" => "18"],
    ["nombre" => "Luis", "edad" => "27"],
    …
]
```

Cada fila es un array asociativo y sus claves son los **nombres de las columnas**. Se recorre con el `foreach` de siempre:

```php
foreach ($socios as $socio) {
    echo $socio["nombre"];
}
```

**¿Y `MYSQLI_ASSOC`?** Sin él, las claves son números (`$socio[0]`) y no los nombres de las columnas.

**Un detalle:** con `query()` de MySQLi, los números llegan como **texto** (`"18"`). Para comparar con `<` o `>=` no importa, porque PHP los convierte, pero `$socio["edad"] === 18` sería `false`.

> 📒 **Apunta:** `query()` **pide**, `fetch_all(MYSQLI_ASSOC)` **recoge**. El resultado es un array de filas, y cada fila es un array asociativo.

## 5. `fetch_all()`, `fetch_assoc()` y `num_rows`

| Se escribe | Qué da | Si no hay nada | Cuándo se usa |
|---|---|---|---|
| `$resultado->fetch_all(MYSQLI_ASSOC)` | Todas las filas | `[]` | Listados |
| `$resultado->fetch_assoc()` | **Una** fila | `null` | Buscar un socio, o un `COUNT(*)` |
| `$resultado->num_rows` | **Cuántas** filas hay | `0` | Saber si hay resultados |

`num_rows` es una **propiedad**, no un método: va sin paréntesis.

Para un `COUNT(*)` se le pone un nombre a la columna con `AS`, y se recoge esa única fila:

```php
$fila = $conexion->query("SELECT COUNT(*) AS total FROM socios")->fetch_assoc();
echo $fila["total"];   // 4
```

`AS total` es un **alias**: sin él, la clave se llamaría `"COUNT(*)"`.

Al terminar se puede cerrar la conexión con `$conexion->close();`. Si no se hace, PHP la cierra solo al acabar el script.

> 📒 **Apunta:** `fetch_all` = todas las filas (`[]` si no hay). `fetch_assoc` = una fila (`null` si no hay). `num_rows` = cuántas hay.

## 6. ⚠️ `query()` solo con consultas fijas

`query()` sirve cuando el SQL está escrito **entero** por ti. Si hay que meter un dato del usuario (un nick, un id de la URL), **no** se une con un punto: se usan **consultas preparadas**, que son la Parte 04.

```php
$conexion->query("SELECT * FROM socios WHERE nick = '" . $_POST["nick"] . "'");   // ❌ inyección SQL
```

> 📒 **Apunta:** `query()` → SQL fijo. Con datos del usuario → `prepare()`, `bind_param()` y `execute()`.

## 7. Lo mismo con PDO (para saber leerlo)

```php
try {
    $db = new PDO("mysql:host=localhost;dbname=fitzone;charset=utf8mb4", "root", "");
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("No se puede acceder a los datos ahora mismo");
}
$stmt = $db->query("SELECT nombre, edad FROM socios ORDER BY nombre");
$socios = $stmt->fetchAll(PDO::FETCH_ASSOC);
```

El primer dato de PDO se llama **DSN**, y reúne el tipo de base de datos, el servidor, el nombre y la codificación.

**Tabla de traducción:**

| Para… | MySQLi | PDO |
|---|---|---|
| Conectar | `new mysqli("localhost", "root", "", "fitzone")` | `new PDO("mysql:host=localhost;dbname=fitzone;charset=utf8mb4", "root", "")` |
| Codificación | `set_charset("utf8mb4")` | `charset=utf8mb4`, dentro del DSN |
| Excepción | `mysqli_sql_exception` | `PDOException` |
| Consultar | `query()` | `query()` |
| Todas las filas | `fetch_all(MYSQLI_ASSOC)` | `fetchAll(PDO::FETCH_ASSOC)` |
| Una fila | `fetch_assoc()` | `fetch(PDO::FETCH_ASSOC)` |
| Si no hay fila | `null` | `false` |

El `foreach` y el HTML son **iguales** en los dos casos.

> 📒 **Apunta:** MySQLi y PDO hacen lo mismo con otros nombres: **conectar → consultar → recoger**. Si en un ejercicio pone «`$db` es una conexión PDO», se usan los métodos de PDO: **no se mezclan**.

## 8. Errores habituales

| Mensaje | Qué significa |
|---|---|
| `No se puede establecer una conexión…` (2002) | MySQL está apagado en XAMPP |
| `Unknown database 'gimnasio'` (1049) | El nombre de la base de datos está mal o no existe |
| `Access denied for user 'root'` (1045) | El usuario o la contraseña están mal, o los datos van en otro orden |
| `Table 'fitzone.socio' doesn't exist` (1146) | La tabla está mal escrita |
| `Unknown column 'nombr'` (1054) | La columna está mal escrita |

---

## 📝 Ejercicio 1 · La lista de socios (sin MVC)

Primero, **solo la base de datos**, en un único archivo y con MySQLi. En el ejercicio 2 lo pasaremos a MVC.

Carpeta: `ejercicio1_lista_socios/`. El archivo **`socios.php`** está vacío. Se usa la base de datos `fitzone` de la Parte 01: en XAMPP tienen que estar encendidos **Apache y MySQL**.

1. **Conexión:** conéctate a `fitzone` con `new mysqli` dentro de un `try` y pon la codificación. Si falla, guarda el detalle con `error_log` y muestra *"No se puede acceder a los datos ahora mismo"*.
2. **Consulta:** pide `nombre`, `edad` y `nick` de todos los socios, del más joven al más mayor, y guárdalos en `$socios`.
3. **Tabla:** muestra una tabla HTML con el nombre, la edad, el nick y el **tipo**: *"Joven"* si tiene menos de 30 años y *"Senior"* si no. Usa `htmlspecialchars` con los textos.
4. **Totales:** debajo, *"Total: 4 socios, 2 jóvenes"*, calculado al recorrer el array o con `count`.
5. **Pedidos:** al final, *"Pedidos realizados: 2"*, con un `COUNT(*) AS total` y `fetch_assoc()`.

**Para probarlo:** `http://localhost/formacion-php/NF3_bases_de_datos/RA6_acceso_a_datos/02_conexion_pdo/ejercicio1_lista_socios/socios.php`

**Experimentos** (te los respondo yo en comentarios, como siempre):
- a) Cambia la base de datos `"fitzone"` por `"gimnasio"`. ¿Qué ve el usuario? ¿Dónde queda el error real?
- b) Quita el `try … catch` y repite el cambio. ¿Qué se ve ahora?
- c) Escribe mal la tabla (`socio`) con la consulta **fuera** del `try`. ¿Lo recoge el `catch`?
- d) Quita `MYSQLI_ASSOC` y haz un `print_r($socios)`. ¿Qué cambia?

**Preguntas:**
1. ¿Qué diferencia hay entre lo que devuelve `query()` y lo que devuelve `fetch_all()`?
2. ¿Por qué no se muestra `$e->getMessage()` al usuario?
3. ¿Qué devuelven `fetch_all()` y `fetch_assoc()` cuando no hay resultados?
4. Escribe la conexión y la consulta de este ejercicio con PDO. ¿Qué partes de la página no cambian?

### ✅ Conclusiones del ejercicio 1

**Errores que salieron al hacerlo:**

| Error | Qué pasa | Cómo se arregla |
|---|---|---|
| Un `catch` sin `exit` | Muestra el error y **sigue**: decía "Error al conectar" y después "Conectado" | Terminar con `exit(...)` |
| Mostrar `$e->getMessage()` al usuario | Se ven datos internos | `error_log(...)` para el detalle y un mensaje general |
| Olvidar `set_charset` | Las tildes y las eñes pueden salir mal | `$conexion->set_charset("utf8mb4")` |
| `<td>` sin cerrar y `<th>` sin su `<tr>` | El navegador lo arregla, pero el HTML está mal | Tabla → filas → celdas, todo cerrado |

**Experimentos:**

| Prueba | Resultado |
|---|---|
| Base de datos `gimnasio` | El usuario ve el mensaje general. El error real está en `C:\xampp\apache\logs\error.log` |
| Sin `try … catch` | `Fatal error: Uncaught mysqli_sql_exception`, con rutas del servidor a la vista |
| Tabla `socio` fuera del `try` | `Fatal error`: el `catch` solo recoge lo que está **dentro** de su `try` |
| Sin `MYSQLI_ASSOC` | Las claves son números, salen avisos y **todos aparecen como "Joven"** (`null < 30` es verdadero) |

> 📒 **Apunta:** *Uncaught* significa «no recogida»: ha saltado una excepción y no había un `catch` para ella.

### 🧭 El ejercicio 1 explicado paso a paso

El archivo tiene dos partes: **arriba**, PHP prepara los datos; **abajo**, el HTML los muestra.

**Paso 1 · Conectar.**

```php
try {
  $conexion = new mysqli("localhost", "root", "", "fitzone");
  $conexion->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
  error_log($e->getMessage());
  exit("No se puede acceder a los datos ahora mismo");
}
```

Si algo falla dentro del `try`, PHP salta al `catch`, y `exit` termina el programa. Si todo va bien, el `catch` no se ejecuta.

**Paso 2 · Pedir y recoger los socios.**

```php
$resultado = $conexion->query("SELECT nombre, edad, nick FROM socios ORDER BY edad ASC");
$socios = $resultado->fetch_all(MYSQLI_ASSOC);
```

Se piden solo las columnas que se van a mostrar. La contraseña no hace falta, así que no se pide.

**Paso 3 · Calcular los totales.**

```php
$jovenes = 0;
foreach ($socios as $socio) {
  if ($socio["edad"] < 30) {
    $jovenes++;
  }
}
```

El número de socios no necesita otra consulta: es `count($socios)`.

**Paso 4 · Contar los pedidos.**

```php
$pedidosTotales = $conexion->query("SELECT COUNT(*) AS total FROM pedidos");
$fila = $pedidosTotales->fetch_assoc();
$totalPedidos = $fila["total"];
```

`COUNT(*)` devuelve **una sola fila** con una columna, por eso se usa `fetch_assoc()`. `AS total` le da el nombre con el que se lee.

**Paso 5 · Mostrar.** Un `foreach` crea una fila de la tabla por cada socio. Los textos pasan por `htmlspecialchars()`, y el tipo se calcula con un ternario.

**El recorrido de `$socios`:**

| Vuelta | `$socio["nombre"]` | `$socio["edad"]` | ¿Menor de 30? | `$jovenes` |
|---|---|---|---|---|
| 1 | Ana | 18 | Sí | 1 |
| 2 | Luis | 27 | Sí | 2 |
| 3 | Marta | 40 | No | 2 |
| 4 | Pepe | 65 | No | 2 |

---

## 9. Una clase para la conexión: `static`

En MVC, varios modelos necesitarán la base de datos (socios, pedidos…). Copiar el `new mysqli` en cada uno sería repetir código y abrir varias conexiones. La solución es **una clase que se encarga solo de la conexión**.

Para eso se usa **`static`**. Hasta ahora, cada objeto tenía sus propias propiedades. Algo `static` pertenece a **la clase**, no a un objeto: hay **una sola** y la comparten todos.

```php
class Gimnasio
{
    private static int $visitas = 0;

    public static function entrar(): int
    {
        self::$visitas++;
        return self::$visitas;
    }
}

echo Gimnasio::entrar();   // 1
echo Gimnasio::entrar();   // 2   (sin ningún new)
```

| | Normal | `static` |
|---|---|---|
| ¿De quién es? | De cada objeto | De la clase |
| ¿Hace falta `new`? | Sí | **No** |
| Desde dentro | `$this->visitas` | `self::$visitas` (con `$`) |
| Desde fuera | `$objeto->entrar()` | `Gimnasio::entrar()` |

**La idea para la conexión:** guardarla en una propiedad `static` que empieza en `null`. La primera vez que alguien la pide, se crea. Las siguientes, se devuelve la misma.

> 📒 **Apunta:** `static` = pertenece a la **clase**. Se usa con `::` y sin `new`. Dentro de la clase, `self::$propiedad`.

## 📝 Ejercicio 2 · La lista de socios en MVC

La misma página del ejercicio 1, con cada cosa en su sitio.

Carpeta: `ejercicio2_socios_mvc/`. Los archivos están creados, vacíos:

```
ejercicio2_socios_mvc/
├── index.php                        ← router
├── modelo/
│   ├── BaseDatos.php                ← solo la conexión
│   └── SocioModelo.php              ← las consultas
├── controlador/
│   └── SocioControlador.php
└── vista/
    └── listaSocios.php
```

1. **`modelo/BaseDatos.php`**: la clase `BaseDatos`:
   - una propiedad `private static` `$conexion`, que empieza en `null`;
   - un método `public static` `conectar()`: si `$conexion` es `null`, crea la conexión (con su `try … catch`, como en el ejercicio 1). Al final, devuelve `self::$conexion`.
2. **`modelo/SocioModelo.php`**: la clase `SocioModelo`, que usa `BaseDatos::conectar()`:
   - `obtenerSocios(): array` → nombre, edad y nick, del más joven al más mayor;
   - `contarJovenes(array $socios): int` → cuántos tienen menos de 30 años;
   - `contarPedidos(): int` → cuántos pedidos hay.
3. **`controlador/SocioControlador.php`**: la clase `SocioControlador`, con el modelo en una propiedad privada creada en el constructor, y el método `listar()`: pide los tres datos al modelo y carga la vista.
4. **`vista/listaSocios.php`**: el HTML del ejercicio 1, sin ninguna consulta.
5. **`index.php`**: el router. Con `?accion=listar`, o sin acción, llama a `listar()`. Con cualquier otra, responde 404 y *"Página no encontrada"*.

**Para probarlo:** `http://localhost/formacion-php/NF3_bases_de_datos/RA6_acceso_a_datos/02_conexion_pdo/ejercicio2_socios_mvc/index.php`

**Preguntas** (te las respondo yo en comentarios, como siempre):
1. ¿Qué ventaja tiene que la conexión esté en su propia clase?
2. ¿Cuántas conexiones se abren al cargar la página, si el modelo llama dos veces a `conectar()`? ¿Por qué?
3. ¿Qué diferencia hay entre `self::$conexion` y `$this->conexion`?
4. Si mañana se cambia a PDO, ¿qué archivos habría que tocar?

### ✅ Conclusiones del ejercicio 2

**Errores que salieron al hacerlo:**

| Error | Mensaje de PHP | Cómo se arregla |
|---|---|---|
| Llamar a `query()` sin guardar la respuesta y usar `fetchAll(PDO::…)` con mysqli | `Call to undefined function fetchAll()` | `$resultado = …` y `$resultado->fetch_all(MYSQLI_ASSOC)` |
| Devolver `$resultado` en un método `: array` | `Return value must be of type array, mysqli_result returned` | Devolver las filas: `return $resultado->fetch_all(MYSQLI_ASSOC);` |
| `COUNT (*)`, con un espacio | `You have an error in your SQL syntax… near '*)…'` | `COUNT(*)`, todo junto |
| `fetc_assoc()` | `Call to undefined method mysqli_result::fetc_assoc()` | `fetch_assoc()` |
| `$socios->$this->modelo->…` | `Undefined variable $socios` y `Fatal error` | `$socios = $this->modelo->…` |

**Comprobaciones:**

| Prueba | Resultado |
|---|---|
| Conexiones que abre la página | **Una**, aunque el modelo llama dos veces a `conectar()` |
| Pasar a PDO | Solo cambian `BaseDatos.php` y `SocioModelo.php`. El HTML es idéntico |
| Abrir `vista/listaSocios.php` directamente | `Undefined variable $socios` y `Fatal error`: nadie le ha pasado los datos |
| `?accion=hola` | Código 404 y *"Acción no encontrada"* |

> 📒 **Apunta:** `=` **guarda** en una variable; `->` **entra** en un objeto. `$socios = $this->modelo->obtenerSocios();`

### 🧭 El ejercicio 2 explicado paso a paso

**El recorrido de una visita:**

```
index.php ──► SocioControlador ──► SocioModelo ──► BaseDatos ──► MariaDB
                     │
                     └──► listaSocios.php ──► HTML
```

**Paso 1 · `BaseDatos.php`: la conexión.**

```php
public static function conectar()
{
  if (self::$conexion === null) {
    // try … catch: crea la conexión y la guarda en self::$conexion
  }
  return self::$conexion;
}
```

| Llamada | `self::$conexion` antes | ¿Entra en el `if`? | Qué devuelve |
|---|---|---|---|
| 1.ª (`obtenerSocios`) | `null` | Sí, la crea | La conexión |
| 2.ª (`contarPedidos`) | La conexión | No | **La misma** |

**Paso 2 · `SocioModelo.php`: las consultas.** Cada método sigue los mismos pasos: pedir la conexión, consultar, recoger y devolver.

- `obtenerSocios()` recoge **muchas** filas: `fetch_all(MYSQLI_ASSOC)`.
- `contarPedidos()` recoge **una**: `fetch_assoc()` da `["total" => 2]`, y se devuelve solo el número.
- `contarJovenes($socios)` no consulta nada: recibe la lista y la recorre.

**Paso 3 · `SocioControlador.php`: el intermediario.**

```php
public function listar()
{
  $socios = $this->modelo->obtenerSocios();
  $jovenes = $this->modelo->contarJovenes($socios);
  $totalPedidos = $this->modelo->contarPedidos();

  require __DIR__ . "/../vista/listaSocios.php";
}
```

El `require` va al final. Es como pegar la vista en esa línea: por eso la vista puede usar las tres variables.

**Paso 4 · `listaSocios.php`: la vista.** Es el mismo HTML del ejercicio 1. Solo muestra: no hay consultas ni conexión.

**Paso 5 · `index.php`: el router.** Lee `?accion=` y decide. Si no viene, usa `"listar"`. Si no la conoce, responde **404**.
