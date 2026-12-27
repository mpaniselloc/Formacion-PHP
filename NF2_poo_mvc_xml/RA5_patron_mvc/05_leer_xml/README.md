# NF2 · Parte 05 — Leer XML

Hasta ahora los datos los escribíamos **a mano** en el código (los socios en el constructor del modelo). En una aplicación real los datos vienen de **fuera**: un archivo, una base de datos, otro servidor. En NF2 la fuente de datos es un **archivo XML**. La práctica pide justo esto: que el listado del usuario se **genere dinámicamente** leyendo un XML (`libreria.xml`), con la marca de **promoción** en los que la tengan.

---

## 1. ¿Qué es XML?

**XML** (eXtensible Markup Language) es un formato de **texto** para guardar datos **ordenados en forma de árbol**. Se parece al HTML (etiquetas con `<` y `>`), pero **las etiquetas te las inventas tú** según los datos.

```xml
<?xml version="1.0" encoding="UTF-8"?>
<productos>                              ← elemento RAÍZ (solo hay uno)
    <producto id="1">                    ← elemento con un ATRIBUTO (id)
        <nombre>Proteína 1 kg</nombre>   ← elemento hijo con su TEXTO
        <precio>29.90</precio>
        <promocion>si</promocion>
    </producto>
    <producto id="2">                    ← otro elemento con la misma estructura
        …
    </producto>
</productos>
```

| Concepto | Qué es | Ejemplo |
|---|---|---|
| **Declaración** | la primera línea: versión y codificación | `<?xml version="1.0" encoding="UTF-8"?>` |
| **Elemento raíz** | el que lo envuelve todo (**solo uno**) | `<productos>` |
| **Elemento** | una etiqueta de apertura + contenido + cierre | `<nombre>Proteína</nombre>` |
| **Atributo** | un dato **dentro** de la etiqueta de apertura | `id="1"` |
| **Texto** | lo que hay entre la apertura y el cierre | `Proteína` |

**Reglas** (si no se cumplen, el XML está "mal formado" y no se puede leer):
- un **único** elemento raíz;
- **toda** etiqueta abierta se cierra (`<a>…</a>`), en el **orden correcto**;
- distingue **mayúsculas**: `<Nombre>` y `<nombre>` son etiquetas distintas;
- los atributos van **entre comillas**.

> 📒 **Apunta:** XML = datos en forma de árbol con etiquetas inventadas. **Un solo elemento raíz**, todo lo que se abre se cierra, y distingue mayúsculas.

## 2. Leer un XML en PHP: `simplexml_load_file`

PHP trae **SimpleXML**, que convierte el XML en **objetos** que se recorren con la flecha `->`, como los de la POO:

```php
$xml = simplexml_load_file("productos.xml");   // carga el archivo → objeto con el elemento RAÍZ

echo $xml->producto[0]->nombre;                // Proteína 1 kg  (el primer <producto>)
echo $xml->producto[1]->precio;                // 9.50           (el segundo)
echo count($xml->producto);                    // 8              (cuántos <producto> hay)
```

- `$xml` es el elemento **raíz** (`<productos>`), así que se empieza **desde dentro**: `$xml->producto`, no `$xml->productos->producto`.
- **`->etiqueta`** entra en un elemento hijo. **`[0]`, `[1]`…** eligen cuál, si hay varios con el mismo nombre.
- Las rutas son **relativas a `index.php`** (o al archivo que pide el navegador). Dentro de un modelo, usa `__DIR__ . "/productos.xml"` (Parte 04).

## 3. Recorrer todos los elementos con `foreach`

```php
foreach ($xml->producto as $producto) {
    echo "<p>" . $producto->nombre . " — " . $producto->precio . " €</p>";
}
```

Cada vuelta, `$producto` es **un** `<producto>` del archivo. Es igual que recorrer el array de socios de la Parte 04.

## 4. Atributos: con corchetes

```php
foreach ($xml->producto as $producto) {
    echo $producto["id"];        // 1, 2, 3…  ← los atributos se leen como un array
}
```

> 📒 **Apunta:** **elemento hijo** → `$producto->nombre` (flecha). **Atributo** → `$producto["id"]` (corchetes).

## 5. ⚠️ La trampa: lo que lees NO es un texto, es un objeto

Lo que devuelve `$producto->promocion` **no** es un `string`: es un **objeto `SimpleXMLElement`**. Con `echo` no se nota (lo convierte solo), pero al **comparar** sí:

```php
var_dump($producto->promocion === "si");            // false ❌ (objeto ≠ texto)
var_dump($producto->promocion == "si");             // true  (== convierte, pero mejor no fiarse)
var_dump((string) $producto->promocion === "si");   // true  ✅
```

La solución es **convertirlo** (*casting*) al tipo que necesitas:

| Necesitas | Se escribe |
|---|---|
| texto | `(string) $producto->nombre` |
| número entero | `(int) $producto["id"]` |
| número con decimales | `(float) $producto->precio` |

Esto es **imprescindible** al crear objetos de tus clases, porque sus constructores piden `string`, `int`… (si pasas el `SimpleXMLElement` a un parámetro `int`, puede dar error o comportarse raro).

> 📒 **Apunta:** lo que lee SimpleXML son **objetos**, no textos. Para comparar o pasarlo a un constructor: **`(string)`**, **`(int)`**, **`(float)`**. Con `===` sin convertir **siempre** da `false`.

## 6. Si el archivo no existe o está mal

```php
$xml = simplexml_load_file("nada.xml");
// Warning: simplexml_load_file(): I/O warning : failed to load external entity "nada.xml"
// y devuelve false
```

Con un XML **mal formado** (una etiqueta sin cerrar), sale *Warning: parser error : Opening and ending tag mismatch* y también devuelve **`false`**. Por eso conviene comprobarlo:

```php
$xml = simplexml_load_file("productos.xml");
if ($xml === false) {
    echo "<p>No se han podido cargar los productos.</p>";
} else {
    // … usar $xml …
}
```

## 7. Filtrar y contar mientras se recorre

Igual que en el modelo de la Parte 04: `foreach` + `if`.

```php
$enPromocion = 0;
foreach ($xml->producto as $producto) {
    if ((string) $producto->promocion === "si") {
        $enPromocion++;
    }
}
echo "Hay $enPromocion productos en promoción";
```

## 8. XML + MVC: del XML a objetos

En MVC, **quien lee el XML es el modelo**. Lo habitual es convertir cada elemento en un **objeto de tu clase**, para que el controlador y la vista trabajen con objetos normales (y no sepan nada del XML):

```php
// En el constructor del modelo
$xml = simplexml_load_file(__DIR__ . "/socios.xml");
foreach ($xml->socio as $s) {
    $this->socios[] = new Socio((string) $s->nombre, (int) $s->edad, (string) $s->plan);
}
```

Es **el único cambio** respecto a la Parte 04: el resto de la aplicación ni se entera de que los datos ahora vienen de un archivo. (Lo harás en el ejercicio 2.)

---

## 📝 Ejercicio 1 · La tienda del gimnasio desde XML (sin MVC)

Primero, **solo XML**, en un único archivo, para centrarse en SimpleXML. En el ejercicio 2 lo pasaremos a MVC.

Carpeta: `ejercicio1_tienda_xml/`. El archivo de datos **`productos.xml`** ya está hecho (8 productos, 3 en promoción); `productos.php` está vacío.

1. Carga `productos.xml` con `simplexml_load_file`. Si no se puede cargar, muestra *"No se han podido cargar los productos"* y no hagas nada más.
2. Muestra una **tabla** con: **id** (el atributo), **nombre**, **categoría** y **precio** (con `number_format`, 2 decimales y `€`).
3. Añade una columna **Promoción**:
   - si el producto está en promoción, muestra **"-30%"** y el **precio rebajado** (precio × 0,70);
   - si no, la celda vacía.
4. Debajo de la tabla: *"Total: 8 productos, 3 en promoción"*, contando los dos números **mientras recorres** el XML.

**Para probarlo:** `http://localhost/formacion-php/NF2_poo_mvc_xml/RA5_patron_mvc/05_leer_xml/ejercicio1_tienda_xml/productos.php`

**Experimentos** (te los respondo yo en comentarios, como siempre):
- a) Compara la promoción **sin** `(string)`: `$producto->promocion === "si"`. ¿Cuántos salen en promoción?
- b) Cambia el nombre del archivo en `simplexml_load_file` por uno que no exista. ¿Qué pasa?
- c) Abre `productos.xml` y borra un `</nombre>`. Recarga. ¿Qué sale? (Después déjalo como estaba.)
- d) Escribe `$xml->productos->producto` en el `foreach`. ¿Qué pasa?

**Preguntas:**
1. ¿Qué diferencia hay entre `$producto->nombre` y `$producto["id"]`?
2. ¿Por qué hace falta `(string)` para comparar, si con `echo` se ve bien?
3. En una aplicación MVC, ¿en qué parte iría la lectura del XML? ¿Por qué?

### ✅ Conclusiones del ejercicio 1
- **`$xml` ya es la raíz**: se recorre `$xml->producto`, no `$xml->productos->producto` (eso da *foreach() argument must be of type array|object, null given*).
- **Elemento → flecha** (`$producto->nombre`); **atributo → corchetes** (`$producto["id"]`).
- **Para formatear y calcular, `(float)`**: `number_format((float) $producto->precio, 2, ",", ".")`. `htmlspecialchars` es para textos; `number_format`, para números.
- **Para comparar, `(string)`**: sin él, `=== "si"` es **siempre `false`** y no sale ningún producto en promoción, **sin ningún aviso**.
- **Cada fila de la tabla necesita las mismas celdas que la cabecera**: por eso el `else` de la promoción también escribe su `<td>`.
- **Los contadores**: el total se incrementa en cada vuelta; el de promoción, **dentro del `if`**.
- **Los resultados de los experimentos:**

  | Experimento | Resultado |
  |---|---|
  | a) sin `(string)` | 0 en promoción, sin ningún error |
  | b) archivo que no existe | *I/O warning : failed to load external entity* + nuestro mensaje (devuelve `false`) |
  | c) un `</nombre>` borrado | *parser error : Opening and ending tag mismatch*: no se lee **nada** del archivo |
  | d) `$xml->productos->producto` | *foreach() argument must be of type array\|object, null given*, total 0 |

### 🧭 El ejercicio 1 explicado paso a paso

**Paso 1 · Cargar y comprobar**
```php
$xml = simplexml_load_file("productos.xml");
if ($xml === false) {
    echo "<p>No se han podido cargar los productos</p>";
} else {
    // pasos 2 a 4
}
```

**Paso 2 · La tabla** (cabecera y cierre fuera del `foreach`, una fila por producto)
```php
echo "<table border='1'>";
echo "<tr><th>Id</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Promoción</th></tr>";
foreach ($xml->producto as $producto) {
    echo "<tr>";
    echo "<td>" . $producto["id"] . "</td>";                                        // atributo
    echo "<td>" . htmlspecialchars($producto->nombre) . "</td>";                    // elemento
    echo "<td>" . htmlspecialchars($producto->categoria) . "</td>";
    echo "<td>" . number_format((float) $producto->precio, 2, ",", ".") . " €</td>";
    // paso 3
    echo "</tr>";
}
echo "</table>";
```

**Paso 3 · La promoción**
```php
if ((string) $producto->promocion === "si") {
    $rebajado = (float) $producto->precio * 0.70;
    echo "<td>-30 % → " . number_format($rebajado, 2, ",", ".") . " €</td>";
} else {
    echo "<td>Sin oferta</td>";
}
```

**Paso 4 · Contar**: `$total = 0; $enPromocion = 0;` antes del `foreach`, `$total++` en cada vuelta, `$enPromocion++` dentro del `if`, y la frase en un `<p>` después de `</table>`.

| Producto | `(string) promocion` | Precio | Promoción | `$total` | `$enPromocion` |
|---|---|---|---|---|---|
| 1 Proteína | `"si"` | 29,90 € | -30 % → 20,93 € | 1 | 1 |
| 2 Toalla | `"no"` | 9,50 € | Sin oferta | 2 | 1 |
| 3 Guantes | `"si"` | 14,00 € | -30 % → 9,80 € | 3 | 2 |
| … | | | | | |
| 6 Comba | `"si"` | 11,00 € | -30 % → 7,70 € | 6 | 3 |
| … 8 Creatina | `"no"` | 21,00 € | Sin oferta | **8** | **3** |

---

## 📝 Ejercicio 2 · La tienda en MVC

La misma tienda, ahora con el patrón MVC de la Parte 04. A partir de aquí, **los ejercicios usan MVC**.

El modelo **devuelve los productos tal como los da SimpleXML** (la "forma A", la que se usa en clase): no hace falta una clase `Producto`, porque `simplexml_load_file` **ya convierte el XML en objetos**.

Carpeta: `ejercicio2_tienda_mvc/`. El archivo de datos **`modelo/productos.xml`** ya está hecho; los demás archivos están creados, vacíos:

```
ejercicio2_tienda_mvc/
├── index.php                           ← router
├── modelo/
│   ├── productos.xml                   ← los datos (ya hecho)
│   └── ProductoModelo.php              ← lee el XML y devuelve los productos
├── controlador/
│   └── ProductoControlador.php
└── vista/
    └── listaProductos.php
```

1. **`modelo/ProductoModelo.php`**: la clase `ProductoModelo`:
   - una propiedad privada `$xmlFile` con la ruta del XML: `__DIR__ . "/productos.xml"`;
   - `obtenerTodos(): array` → carga el XML con `simplexml_load_file` y devuelve un **array con todos los `<producto>`**. Si el archivo no existe o no se puede cargar, devuelve un array **vacío**;
   - `obtenerEnPromocion(): array` → solo los productos con la promoción `"si"` (con `(string)`).
2. **`controlador/ProductoControlador.php`**: `listar()` y `promociones()`, que cargan **la misma vista** con `$productos` y `$titulo`.
3. **`vista/listaProductos.php`**:
   - un menú: *Todos* (`index.php?accion=listar`) y *En promoción* (`?accion=promociones`);
   - una **tabla** con id, nombre, categoría y precio (con `number_format`, 2 decimales y `€`);
   - una columna **Promoción**: si tiene, **"-30%"** y el precio rebajado; si no, *"Sin oferta"*;
   - si no hay productos, el mensaje *"No hay productos"* en vez de la tabla;
   - debajo: *"Total: N productos"*.
4. **`index.php`**: el router con las dos acciones (por defecto, `listar`).
5. Cada archivo con su comentario `[MODELO]` / `[CONTROLADOR]` / `[VISTA]` / `[ENTRADA]`.

**Para probarlo:** `http://localhost/formacion-php/NF2_poo_mvc_xml/RA5_patron_mvc/05_leer_xml/ejercicio2_tienda_mvc/`

> 💡 **Otra forma (B), por si te la preguntan:** el modelo podría convertir cada `<producto>` en un objeto de una clase propia `Producto` (`new Producto((int) $p["id"], (string) $p->nombre, …)`), con métodos como `estaEnPromocion()` o `precioFinal()`. Así la vista no necesita ningún `(string)` ni cálculo, y no sabe que los datos vienen de un XML. Es más código; en clase se usa la forma A.

**Preguntas:**
1. ¿Qué parte del código del ejercicio 1 ha ido al modelo y cuál a la vista?
2. ¿Qué archivo tendrías que cambiar si los productos pasaran a estar en una base de datos? ¿Y con la forma B?

### ✅ Conclusiones del ejercicio 2
- **La forma A es suficiente**: `simplexml_load_file` ya da objetos, así que el modelo puede **devolverlos tal cual** sin una clase `Producto`. Lo importante del MVC es que **el modelo da los datos y la vista los pinta**: aunque el método se llame `mostrarProductos`, **devuelve** (`return`), no hace `echo`.
- **La ruta del XML con `__DIR__`**: con `'productos.xml'` el modelo solo funcionaba ejecutado desde `modelo/`; entrando por `index.php` salía *"Error al cargar los productos"*.
- **`foreach` sobre la raíz recorre sus hijos** y `count()` de la raíz los cuenta: por eso la vista trata igual la raíz del XML (todos) y el array de promociones.
- **`mostrarPromocion()` reutiliza `$this->mostrarProductos()`**: el XML se carga en un solo sitio.
- **Cada archivo carga lo que usa**: el controlador hace `new ProductoModelo`, así que necesita su `require_once` (sin él: *Class "ProductoModelo" not found*).
- **Los nombres tienen que coincidir exactamente**: `class ProductoControlado` (sin la *r*) → *Class "ProductoControlador" not found*; `listadoProductos.php` en vez de `listaProductos.php` → *Failed opening required* (el mismo error que en la Parte 04).
- **En la vista, sintaxis alternativa**: `if : else : endif;` y `foreach : endforeach;` con `<?= … ?>`.
- **Con la forma A, la vista depende del formato del XML** (`["id"]`, `->nombre`, `=== "si"`): si los datos vinieran de una base de datos, cambiarían el modelo **y** la vista. Con la forma B, solo el modelo.

### 🧭 El ejercicio 2 explicado paso a paso

**Paso 1 · `modelo/ProductoModelo.php`**
```php
<?php
// [MODELO] ProductoModelo — lee productos.xml y devuelve los productos. No muestra nada.
class ProductoModelo
{
    private $xmlFile = __DIR__ . '/productos.xml';      // ruta que funciona desde cualquier sitio

    public function mostrarProductos()
    {
        if (file_exists($this->xmlFile)) {
            $productos = simplexml_load_file($this->xmlFile);
            return $productos;                          // la raíz <productos>
        } else {
            exit('Error al cargar los productos');
        }
    }

    public function mostrarPromocion()
    {
        $promociones = [];
        foreach ($this->mostrarProductos() as $producto) {   // reutiliza el otro método
            if ((string) $producto->promocion === "si") {
                $promociones[] = $producto;
            }
        }
        return $promociones;
    }
}
```

**Paso 2 · `controlador/ProductoControlador.php`**
```php
<?php
require_once __DIR__ . "/../modelo/ProductoModelo.php";

class ProductoControlador
{
    private ProductoModelo $modelo;

    public function __construct()
    {
        $this->modelo = new ProductoModelo;
    }

    public function listar()
    {
        $titulo = "Todos los productos";
        $productos = $this->modelo->mostrarProductos();
        require __DIR__ . "/../vista/listaProductos.php";
    }

    public function promociones()
    {
        $titulo = "Productos en promoción";
        $productos = $this->modelo->mostrarPromocion();
        require __DIR__ . "/../vista/listaProductos.php";
    }
}
```

**Paso 3 · `vista/listaProductos.php`** (lo importante)
```php
<h1><?= $titulo ?></h1>
<?php if (count($productos) === 0) : ?>
  <p>No hay productos</p>
<?php else : ?>
  <table border="1">
    <tr><th>Id</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Promoción</th></tr>
    <?php foreach ($productos as $producto) : ?>
      <tr>
        <td><?= $producto["id"] ?></td>
        <td><?= htmlspecialchars($producto->nombre) ?></td>
        <td><?= htmlspecialchars($producto->categoria) ?></td>
        <td><?= number_format((float) $producto->precio, 2, ",", ".") ?> €</td>
        <?php if ((string) $producto->promocion === "si") : ?>
          <td>-30 % → <?= number_format((float) $producto->precio * 0.70, 2, ",", ".") ?> €</td>
        <?php else : ?>
          <td>Sin oferta</td>
        <?php endif; ?>
      </tr>
    <?php endforeach; ?>
  </table>
  <p>Total: <?= count($productos) ?> productos</p>
<?php endif; ?>
```

**Paso 4 · `index.php`**
```php
<?php
require_once __DIR__ . "/controlador/ProductoControlador.php";
$controlador = new ProductoControlador();
$accion = $_GET["accion"] ?? "listar";

if ($accion === "promociones") {
    $controlador->promociones();
} else {
    $controlador->listar();
}
```

**Recorrido de cada URL** (todas probadas, sin avisos):

| URL | Controlador | Modelo | Título | Filas |
|---|---|---|---|---|
| `/` o `?accion=listar` | `listar()` | `mostrarProductos()` | Todos los productos | 8 (3 con -30 %) |
| `?accion=promociones` | `promociones()` | `mostrarPromocion()` | Productos en promoción | 3 |
| `?accion=hola` | `listar()` (el `else`) | `mostrarProductos()` | Todos los productos | 8 |
