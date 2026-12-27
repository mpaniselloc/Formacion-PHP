# NF2 · Parte 04 — El patrón MVC

Hasta ahora, cada página PHP lo hacía **todo en el mismo archivo**: tenía los datos, decidía qué hacer y pintaba el HTML. Funciona en páginas pequeñas, pero en una aplicación real se convierte en un lío. El patrón **MVC** separa esas tres tareas en **tres partes**, cada una en su carpeta. Es **lo que pide la práctica de NF2**: carpetas `modelo`, `vista` y `controlador`, y el modelo y el controlador hechos **con clases**.

---

## 1. El problema: todo mezclado

Así era una página de NF1:

```php
<?php
$socios = [ ["nombre" => "Ana", "edad" => 18], … ];   // ← los DATOS
$jovenes = [];
foreach ($socios as $s) {                             // ← la LÓGICA
    if ($s["edad"] >= 15 && $s["edad"] <= 20) { $jovenes[] = $s; }
}
?>
<h1>Socios jóvenes</h1>                               <!-- ← la PRESENTACIÓN -->
<?php foreach ($jovenes as $s) : ?>
    <p><?= $s["nombre"] ?></p>
<?php endforeach; ?>
```

Problemas:
- Para **cambiar el diseño** hay que tocar un archivo lleno de lógica (y es fácil romperla).
- Si mañana los socios vienen de un **XML** o de una **base de datos**, hay que cambiar **todas** las páginas que los usan.
- No se puede **reutilizar**: la lista de jóvenes está atada a esta página.

## 2. Las tres partes de MVC

| Parte | Qué hace | Qué **no** hace | En el gimnasio |
|---|---|---|---|
| **M**odelo | gestiona los **datos**: de dónde salen (array, XML, base de datos) y las reglas sobre ellos | no muestra nada, no sabe nada de HTML | la clase `SocioModelo`: "dame todos los socios", "dame los jóvenes" |
| **V**ista | **muestra** los datos (HTML) | no calcula ni decide nada: solo pinta lo que le dan | `listaSocios.php`: la tabla de socios |
| **C**ontrolador | recibe la **petición** del usuario, pide los datos al modelo y elige la vista | no guarda datos ni escribe HTML | la clase `SocioControlador`: "el usuario quiere los jóvenes → se los pido al modelo → los pinto con la vista" |

**El camino de una petición:**
```
 Navegador ──(1) index.php?accion=jovenes──▶ CONTROLADOR
                                               │ (2) "dame los jóvenes"
                                               ▼
                                             MODELO ──(3) devuelve los datos──▶ CONTROLADOR
                                                                                  │ (4) "píntalos"
                                                                                  ▼
 Navegador ◀──────────(5) HTML────────────────────────────────────────────────── VISTA
```

**Una comparación:** en un restaurante, el **controlador** es el camarero (toma el pedido y lo lleva), el **modelo** es la cocina (prepara los datos) y la **vista** es el plato emplatado (cómo se presenta). El cliente nunca entra en la cocina.

> 📒 **Apunta:**
> - **Modelo** = los datos y sus reglas. **Vista** = el HTML. **Controlador** = recibe la petición, pide los datos al modelo y elige la vista.
> - La vista **nunca** pide datos por su cuenta y el modelo **nunca** escribe HTML.
> - **Ventaja:** se puede cambiar el diseño sin tocar la lógica, o el origen de los datos (array → XML → base de datos) sin tocar las vistas.

## 3. Las carpetas

```
socios/
├── index.php                      ← punto de entrada: TODAS las peticiones pasan por aquí
├── modelo/
│   ├── Socio.php                  ← la clase de un socio (Parte 02)
│   └── SocioModelo.php            ← la clase que da los datos
├── controlador/
│   └── SocioControlador.php       ← la clase que decide
└── vista/
    └── listaSocios.php            ← el HTML
```

- Las clases de modelo y controlador van **una por archivo**, y el archivo se llama **como la clase** (`SocioModelo.php` contiene `class SocioModelo`).
- **`index.php`** es el **único** archivo que pide el navegador. Los demás se usan con `require`.

## 4. El modelo

```php
<?php
// modelo/SocioModelo.php
require_once __DIR__ . "/Socio.php";

class SocioModelo
{
    private array $socios;

    public function __construct()
    {
        // De momento los datos están en un array. En la Parte 05 vendrán de un XML,
        // y SOLO cambiará este constructor: el resto de la aplicación ni se entera.
        $this->socios = [
            new Socio("Ana", 18, "premium"),
            new Socio("Pepe", 65),
            new Socio("Lucía", 16),
        ];
    }

    public function obtenerTodos(): array
    {
        return $this->socios;
    }

    public function obtenerJovenes(): array
    {
        $jovenes = [];
        foreach ($this->socios as $socio) {
            if ($socio->esJoven()) {
                $jovenes[] = $socio;
            }
        }
        return $jovenes;
    }
}
```
El modelo **devuelve** datos (`return`), **nunca** hace `echo`.

## 5. El controlador

```php
<?php
// controlador/SocioControlador.php
require_once __DIR__ . "/../modelo/SocioModelo.php";

class SocioControlador
{
    private SocioModelo $modelo;

    public function __construct()
    {
        $this->modelo = new SocioModelo();     // el controlador TIENE un modelo
    }

    public function listar(): void
    {
        $socios = $this->modelo->obtenerTodos();      // 1) pide los datos
        $titulo = "Todos los socios";
        require __DIR__ . "/../vista/listaSocios.php"; // 2) carga la vista
    }

    public function jovenes(): void
    {
        $socios = $this->modelo->obtenerJovenes();
        $titulo = "Socios jóvenes";
        require __DIR__ . "/../vista/listaSocios.php"; // ← la MISMA vista, otros datos
    }
}
```

**La clave:** la vista se carga con `require` **dentro del método**. Como `require` "pega" el archivo en ese punto (Parte 08 de NF1), **la vista ve las variables locales del método**: `$socios` y `$titulo`. Así es como el controlador le **pasa los datos** a la vista.

> 📒 **Apunta:** el controlador pasa datos a la vista creando variables **y luego** haciendo `require` de la vista: la vista usa esas variables.

## 6. La vista

```php
<!-- vista/listaSocios.php -->
<h1><?= $titulo ?></h1>
<table>
  <tr><th>Nombre</th><th>Edad</th><th>Plan</th></tr>
  <?php foreach ($socios as $socio) : ?>
    <tr>
      <td><?= htmlspecialchars($socio->getNombre()) ?></td>
      <td><?= $socio->getEdad() ?></td>
      <td><?= $socio->getPlan() ?></td>
    </tr>
  <?php endforeach; ?>
</table>
```
Solo HTML con `<?= ?>` y `foreach`/`if` para pintar. **Ni consultas, ni cálculos, ni decisiones.**

## 7. `index.php`: el punto de entrada (el "router")

```php
<?php
require_once "controlador/SocioControlador.php";

$controlador = new SocioControlador();

// ¿Qué quiere hacer el usuario? Viene en la URL: index.php?accion=jovenes
$accion = $_GET["accion"] ?? "listar";

if ($accion === "jovenes") {
    $controlador->jovenes();
} else {
    $controlador->listar();
}
```

- Todas las peticiones entran por **`index.php`**. La **acción** viaja en la URL (`?accion=jovenes`) y decide qué método del controlador se ejecuta.
- Los enlaces de la aplicación apuntan siempre a `index.php` con una acción: `<a href="index.php?accion=jovenes">Ver jóvenes</a>`.

## 8. Las rutas de los `require`: `__DIR__`

**Trampa importante:** una ruta relativa en un `require` (como `"../modelo/SocioModelo.php"`) se busca desde **el archivo que pidió el navegador** (`index.php`), **no** desde el archivo donde está escrito el `require`.

Si en `controlador/SocioControlador.php` escribes `require_once "../modelo/SocioModelo.php";`, PHP lo busca desde la carpeta de `index.php`, sale **fuera** del proyecto y da:
```
Warning: require_once(../modelo/SocioModelo.php): Failed to open stream: No such file or directory
```

**La solución: `__DIR__`**, una constante que vale **la carpeta del archivo donde está escrita**. Así la ruta es siempre correcta, lo incluya quien lo incluya:
```php
require_once __DIR__ . "/../modelo/SocioModelo.php";   // desde controlador/ → sube → modelo/
```

> 📒 **Apunta:** dentro de modelo, vista y controlador, escribe las rutas con **`__DIR__ . "/..."`**. `__DIR__` = la carpeta del archivo actual. Sin él, las rutas se calculan desde `index.php` y fallan.

## 9. Ventajas de separar (lo que pide la práctica explicar)

- **Cada archivo tiene una sola responsabilidad**: es más fácil de leer, de probar y de encontrar errores.
- **Cambiar el diseño** (vista) no toca la lógica, y **cambiar los datos** (de array a XML o base de datos) solo toca el modelo.
- **Reutilizar**: la misma vista sirve para "todos" y para "jóvenes"; el mismo modelo sirve para varias páginas.
- **Trabajo en equipo**: un diseñador puede tocar las vistas y un programador el modelo, sin pisarse.
- **Otras tecnologías** que también separan presentación y lógica: los motores de **plantillas** (Twig, Blade) y los **frameworks MVC** (Laravel, Symfony), que dan esta estructura ya hecha.

---

## 📝 Ejercicio 1 · Los socios en MVC

Carpeta: `ejercicio1_mvc_socios/` (las carpetas y los archivos ya están creados, vacíos).

1. **`modelo/Socio.php`**: la clase `Socio` de la Parte 02 (constructor con `nombre`, `edad` y `plan` privados, getters y `esJoven()`).
2. **`modelo/SocioModelo.php`**: la clase `SocioModelo` con:
   - un array privado con **5 socios** (al menos 2 jóvenes y 2 con plan `"premium"`), creado en el constructor;
   - `obtenerTodos(): array`;
   - `obtenerJovenes(): array` (los de 15 a 20 años);
   - `obtenerPorPlan(string $plan): array` (los que tienen ese plan).
3. **`controlador/SocioControlador.php`**: la clase `SocioControlador` con:
   - el modelo en una propiedad privada, creado en el constructor;
   - los métodos `listar()`, `jovenes()` y `premium()`: cada uno pide los datos al modelo, prepara un `$titulo` y carga **la misma vista**.
4. **`vista/listaSocios.php`**: un HTML completo con:
   - un **menú** de tres enlaces: *Todos* (`index.php?accion=listar`), *Jóvenes* (`?accion=jovenes`) y *Premium* (`?accion=premium`);
   - el `$titulo` en un `<h1>`;
   - una **tabla** con nombre, edad y plan de cada socio de `$socios`;
   - debajo, *"Total: 5 socios"* con `count($socios)`.
5. **`index.php`**: crea el controlador, lee `$_GET["accion"]` (por defecto `"listar"`) y llama al método que toca.
6. Cada clase con un **comentario** que explique su papel en el MVC (lo pide la práctica).

**Para probarlo:** `http://localhost/formacion-php/NF2_poo_mvc_xml/RA5_patron_mvc/04_patron_mvc/ejercicio1_mvc_socios/`

**Experimentos** (te los respondo yo en comentarios, como siempre):
- a) En el controlador, cambia `__DIR__ . "/../modelo/SocioModelo.php"` por `"../modelo/SocioModelo.php"`. ¿Qué pasa?
- b) Abre directamente `vista/listaSocios.php` en el navegador. ¿Qué sale y por qué?
- c) En `listar()`, pon el `require` de la vista **antes** de `$socios = …`. ¿Qué pasa?
- d) Escribe `index.php?accion=inventada`. ¿Qué se muestra?

**Preguntas:**
1. ¿Qué archivo tendrías que cambiar si los socios pasan a estar en un XML? ¿Y si quieres que la tabla sea de otro color?
2. ¿Cómo le llegan los datos a la vista?
3. ¿Por qué todos los enlaces apuntan a `index.php` y no a la vista?

### ✅ Conclusiones del ejercicio 1
- **`Socio` es la clase (el molde) y cada `new Socio(...)` es un objeto.** `Socio` y `SocioModelo` son **las dos del modelo**: una representa un socio y la otra gestiona la lista.
- **`obtenerTodos()` no necesita `foreach`**: devuelve el array entero. El `foreach` hace falta para **filtrar** (en el modelo) y para **pintar** (en la vista).
- **Para llamar a un método van siempre los paréntesis**: `obtenerTodos` sin `()` da *Undefined property: SocioModelo::$obtenerTodos*.
- **`construct` sin los dos guiones bajos no es el constructor**: no se ejecuta y el array queda `uninitialized`.
- **Comparar textos con `===` es exacto**: `"basico"` no encuentra a los socios `"básico"`.
- **Cada método del controlador llama al método del modelo que hace lo que necesita**: jóvenes → `obtenerJovenes()` (edad), no `obtenerPorPlan("joven")`. Y si recibe un parámetro, lo usa (`obtenerPorPlan($plan)`), sin escribir el valor a mano.
- **`foreach (...) :` necesita su `endforeach;`**: si no, *unexpected end of file*.
- **La vista la carga el controlador, no `index.php`**: los datos son variables locales del método, y es el controlador quien sabe qué vista toca.
- **Los resultados de los experimentos:**

  | Experimento | Resultado |
  |---|---|
  | a) ruta sin `__DIR__` en el controlador | *Failed to open stream* + *Fatal error*: no funciona nada |
  | b) abrir la vista directamente | *Undefined variable $titulo / $socios*, *foreach() argument must be of type array*, *count(): … null given* |
  | c) `require` de la vista antes de `$socios` | sale el título, pero la tabla vacía y los mismos avisos |
  | d) `?accion=inventada` | la lista completa (el `else` por defecto) |

### 🧭 El ejercicio 1 explicado paso a paso

**El orden de construcción: de abajo arriba**
```
1. modelo/Socio.php              → un socio
2. modelo/SocioModelo.php        → la lista de socios + filtros
3. controlador/SocioControlador.php → pide datos y carga la vista
4. vista/listaSocios.php         → el HTML
5. index.php                     → el router
```

**Paso 1 · `modelo/Socio.php`**: la clase de la Parte 02, **solo la clase** (sin crear objetos ni hacer `echo` debajo), con una cabecera `// [MODELO]`.

**Paso 2 · `modelo/SocioModelo.php`**
```php
<?php
// [MODELO] SocioModelo — da los datos de los socios. No muestra nada.
require_once __DIR__ . "/Socio.php";       // misma carpeta: sin ../

class SocioModelo
{
    private array $socios;

    public function __construct()
    {
        $this->socios = [
            new Socio("Juan", 18, "premium"),
            new Socio("Maria", 20, "premium"),
            new Socio("Pedro", 22, "básico"),
            new Socio("Luis", 25, "básico"),
            new Socio("Ana", 28, "básico"),
        ];
    }

    public function obtenerTodos(): array
    {
        return $this->socios;               // todo: sin foreach
    }

    public function obtenerJovenes(): array
    {
        $jovenes = [];
        foreach ($this->socios as $socio) {
            if ($socio->esJoven()) {        // la regla está en Socio
                $jovenes[] = $socio;
            }
        }
        return $jovenes;
    }

    public function obtenerPorPlan(string $plan): array
    {
        $sociosPlan = [];
        foreach ($this->socios as $socio) {
            if ($socio->getPlan() === $plan) {
                $sociosPlan[] = $socio;
            }
        }
        return $sociosPlan;
    }
}
```

**Paso 3 · `controlador/SocioControlador.php`**
```php
<?php
// [CONTROLADOR] SocioControlador — pide los datos al modelo y carga la vista.
require_once __DIR__ . "/../modelo/SocioModelo.php";    // sube y entra en modelo/

class SocioControlador
{
    private SocioModelo $modelo;            // el controlador TIENE un modelo

    public function __construct()
    {
        $this->modelo = new SocioModelo();
    }

    public function listar(): void
    {
        $socios = $this->modelo->obtenerTodos();        // 1) los datos
        $titulo = "Todos los socios";
        require __DIR__ . "/../vista/listaSocios.php";  // 2) la vista (ve $socios y $titulo)
    }

    public function listarJovenes(): void
    {
        $socios = $this->modelo->obtenerJovenes();
        $titulo = "Socios jóvenes";
        require __DIR__ . "/../vista/listaSocios.php";
    }

    public function listarPorPlan(string $plan): void
    {
        $socios = $this->modelo->obtenerPorPlan($plan);
        $titulo = "Socios del plan " . $plan;
        require __DIR__ . "/../vista/listaSocios.php";
    }
}
```

**Paso 4 · `vista/listaSocios.php`** (lo importante)
```php
<nav>
  <a href="index.php?accion=listar">Todos</a> |
  <a href="index.php?accion=jovenes">Jóvenes</a> |
  <a href="index.php?accion=premium">Premium</a>
</nav>
<h1><?= $titulo ?></h1>
<table border="1">
  <tr><th>Nombre</th><th>Edad</th><th>Plan</th></tr>
  <?php foreach ($socios as $socio) : ?>
    <tr>
      <td><?= htmlspecialchars($socio->getNombre()) ?></td>
      <td><?= $socio->getEdad() ?></td>
      <td><?= $socio->getPlan() ?></td>
    </tr>
  <?php endforeach; ?>
</table>
<p>Total: <?= count($socios) ?> socios</p>
```

**Paso 5 · `index.php`**
```php
<?php
require_once "controlador/SocioControlador.php";
$controlador = new SocioControlador();
$accion = $_GET["accion"] ?? "listar";

if ($accion === "jovenes") {
    $controlador->listarJovenes();
} elseif ($accion === "premium") {
    $controlador->listarPorPlan("premium");
} else {
    $controlador->listar();
}
```

**Recorrido de cada URL** (todas probadas):

| URL | Método del controlador | Método del modelo | Título | Total |
|---|---|---|---|---|
| `index.php` | `listar()` | `obtenerTodos()` | Todos los socios | 5 |
| `?accion=jovenes` | `listarJovenes()` | `obtenerJovenes()` | Socios jóvenes | 2 |
| `?accion=premium` | `listarPorPlan("premium")` | `obtenerPorPlan("premium")` | Socios del plan premium | 2 |
| `?accion=hola` | `listar()` (el `else`) | `obtenerTodos()` | Todos los socios | 5 |
