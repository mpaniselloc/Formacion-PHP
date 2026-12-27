# NF2 · Proyecto final — FitZone en MVC

El proyecto final de NF2 junta **todo lo de NF2**: clases, constructor, visibilidad, el patrón **MVC** y la lectura de **XML**. Además, reutiliza lo de NF1: la cabecera con `include`, el login que envía los datos a un archivo PHP, las sesiones y la caducidad a los 30 minutos.

Tiene **la misma estructura que la práctica de NF2**, pero con el gimnasio **FitZone** en vez de la biblioteca:

| La práctica pide… | En FitZone |
|---|---|
| carpetas `modelo/`, `controlador/`, `vista/` + `index.php` | igual |
| el modelo **y** el controlador **como clases comentadas** | `UsuarioModelo`, `ProductoModelo` y `GimnasioControlador` |
| una cabecera con el nombre y los colores, incluida con `include` | `vista/cabecera.php` |
| el formulario envía los datos a un archivo PHP; si fallan, vuelve a `index.php`; si son correctos, redirige a `index.php` | `index.php?accion=validar` → el controlador → `header("Location: index.php")` |
| la sesión caduca a los 30 minutos | igual que en NF1 |
| un texto con el usuario y la hora de acceso | en la cabecera |
| **dos usuarios**, y el contenido **cambia según quién entra** | `admin` → panel; `socio` → tienda |
| admin: panel **"ERP …"** con Gestión de Clientes, Libros y Pedidos (enlaces **no funcionales**) | **"ERP FitZone"**: Gestión de Socios, Productos y Pedidos |
| user: listado **generado desde un XML** con título, autor, categoría, portada y un botón de compra | listado desde `productos.xml`: nombre, marca, categoría, imagen, precio y botón **Comprar** |
| si está en promoción, una imagen o texto **"-30%"** | **"Promoción -30%"** y el precio rebajado |

---

## 1. Las piezas del proyecto

```
06_proyecto_final_nf2/gimnasio/
├── index.php                          ← [ENTRADA] el router: ?accion=validar | salir | (nada)
├── modelo/
│   ├── datos/productos.xml            ← los datos de la tienda (ya hecho, 12 productos)
│   ├── UsuarioModelo.php              ← los 2 usuarios y la comprobación de la contraseña
│   └── ProductoModelo.php             ← lee el XML (forma A, como en la Parte 05)
├── controlador/
│   └── GimnasioControlador.php        ← la sesión, el login, el cierre y qué vista toca
├── vista/
│   ├── cabecera.php                   ← logo + usuario y hora de inicio (se incluye en todas)
│   ├── login.php                      ← el formulario de acceso
│   ├── panel.php                      ← ERP FitZone (admin)
│   └── tienda.php                     ← el listado de productos (socio)
├── css/estilos.css                    ← ya hecho
└── img/productos/producto_1.svg …     ← las 12 imágenes (ya hechas, proporción 2:3)
```

**Ya están hechos** (son "los assets", como los que da el profesor en la práctica): `productos.xml`, las imágenes y el CSS. **Los demás archivos están vacíos**: los escribes tú.

## 2. Cómo funciona: el recorrido de una visita

```
1) El navegador pide index.php (sin sesión)
      → controlador->inicio(): no hay usuario en la sesión → vista login.php

2) El formulario envía usuario y contraseña por POST a index.php?accion=validar
      → controlador->validar() → UsuarioModelo->validar($usuario, $password)
           ✗ incorrectos → header("Location: index.php?error=1")   (vuelve al login con aviso)
           ✓ correctos   → guarda $_SESSION["usuario"] y $_SESSION["fecha"]
                           → header("Location: index.php")

3) El navegador vuelve a pedir index.php (ya con sesión)
      → controlador->inicio():
           ¿han pasado más de 30 min?  → cierra la sesión → login con "sesión caducada"
           ¿es admin?                  → vista panel.php   (ERP FitZone)
           si no (socio)               → ProductoModelo->obtenerTodos() → vista tienda.php

4) Enlace "Cerrar sesión" → index.php?accion=salir
      → controlador->salir() → borra la sesión → header("Location: index.php")
```

> 📒 **Apunta:** en MVC, **el controlador decide qué vista toca** según la situación: sin sesión → login; `admin` → panel; `socio` → tienda. Así se cumple el requisito de que la aplicación **genere un contenido distinto según el usuario**.

## 3. Los usuarios

| Usuario | Contraseña | Ve |
|---|---|---|
| `admin` | `fit2027` | el panel **ERP FitZone** |
| `socio` | `socio123` | la **tienda** |

Como en NF1, la contraseña **no se guarda en claro**: se guarda su hash (`password_hash`) y se comprueba con `password_verify`. Los hashes que usarás en `UsuarioModelo.php` son:

```php
'admin' => '$2y$10$zKx/MQIco3Q/uBxpe2iSuOsSr8SC/sRWShaA/z3YbUsPVDt4dJvH2',   // fit2027
'socio' => '$2y$10$iP25Oq/PM1xPHKQ9FpmXuOsiAoz0uZ2rALy6YeXNDpBb/HuF4Re6e',   // socio123
```

(Van con **comillas simples**: con dobles, PHP intentaría leer `$2y`, `$10`… como variables.)

## 4. ⚠️ Dos cosas importantes de las sesiones en MVC

- **`session_start()` va en `index.php`, al principio**, antes de cualquier HTML. Como **todo** pasa por `index.php`, con una sola vez basta para todo el proyecto.
- **`header("Location: …")` solo funciona si todavía no se ha enviado nada al navegador** (ni HTML, ni un espacio antes de `<?php`). Por eso el controlador hace las redirecciones **antes** de cargar ninguna vista, y después de cada `header` va un **`exit`**.

---

## 📝 El proyecto, paso a paso

Se construye **de abajo arriba**, como los ejercicios de las Partes 04 y 05: primero el modelo, luego el controlador, luego las vistas y al final el router.

### Paso 1 · `modelo/UsuarioModelo.php`
- La clase `UsuarioModelo` con una propiedad **privada** `$usuarios`: un array asociativo `usuario => hash` con los dos usuarios del apartado 3.
- Un método `validar(string $usuario, string $password): bool`, que devuelve `true` si el usuario **existe** en el array **y** la contraseña corresponde a su hash (`password_verify`).
- Comentarios explicando la clase y el método (la práctica lo pide).

### Paso 2 · `modelo/ProductoModelo.php`
- Como en la Parte 05 (forma A): una propiedad privada con la ruta `__DIR__ . '/datos/productos.xml'`.
- `obtenerTodos()`: si el archivo existe, lo carga con `simplexml_load_file` y devuelve los productos; si no, devuelve un array vacío.

### Paso 3 · `controlador/GimnasioControlador.php`
La clase `GimnasioControlador`, que tiene los dos modelos como propiedades privadas (creados en el constructor) y estos métodos:
- `inicio()`: decide qué se ve (el punto 3 del recorrido):
  - sin usuario en la sesión → la vista `login.php`;
  - sesión de más de 30 minutos → borra la sesión y muestra `login.php` con el aviso *"Tu sesión ha expirado"*;
  - `admin` → la vista `panel.php`;
  - si no → pide los productos al modelo y carga `tienda.php`.
- `validar()`: recoge `$_POST["usuario"]` y `$_POST["password"]`, pregunta al `UsuarioModelo`:
  - correctos → `session_regenerate_id(true)`, guarda `usuario` y `fecha` (`time()`) en `$_SESSION` y redirige a `index.php`;
  - incorrectos → redirige a `index.php?error=1`.
- `salir()`: vacía la sesión, la destruye y redirige a `index.php`.

### Paso 4 · Las vistas
- **`cabecera.php`**: el principio del HTML (`<!DOCTYPE>`, `<head>` con el CSS) y la cabecera con el logo **FitZone** y, **si hay sesión**, *"usuario: … | hora de inicio: HH:MM"* y el enlace **Cerrar sesión** (`index.php?accion=salir`). Las demás vistas la cargan con `include`.
- **`login.php`**: el formulario (usuario y contraseña) que envía por **POST** a `index.php?accion=validar`, con el aviso si llega `?error=1` o si la sesión ha caducado.
- **`panel.php`**: el título **ERP FitZone** y tres enlaces **no funcionales** (`href="#"`): Gestión de Socios, Gestión de Productos y Gestión de Pedidos.
- **`tienda.php`**: un recuadro por producto con su **imagen** (`img/productos/…`), **nombre**, **marca**, **categoría**, **precio**, la marca **"Promoción -30%"** con el precio rebajado si está en promoción, y un botón **Comprar** (un formulario que de momento no hace nada).

### Paso 5 · `index.php`
- `session_start()`, el `require_once` del controlador y el objeto `GimnasioControlador`.
- Según `$_GET["accion"]`: `validar` → `validar()`; `salir` → `salir()`; cualquier otra cosa → `inicio()`.

**Para probarlo:** `http://localhost/formacion-php/NF2_poo_mvc_xml/RA5_patron_mvc/06_proyecto_final_nf2/gimnasio/`

**Pruebas que tiene que pasar:**
1. Sin sesión → el formulario de acceso.
2. Usuario o contraseña incorrectos → vuelve al formulario con *"Usuario o contraseña incorrectos"*.
3. `admin` / `fit2027` → el panel **ERP FitZone**, con *"usuario: admin | hora de inicio: …"*.
4. `socio` / `socio123` → la tienda con **12 productos**, **5** de ellos con *"Promoción -30%"*.
5. **Cerrar sesión** → vuelve al formulario.
6. Pasados 30 minutos (o cambiando temporalmente la duración a unos segundos) → *"Tu sesión ha expirado"*.

---

## ✅ Conclusiones del proyecto

**Resultado de las pruebas** (hechas navegando con cookies de sesión, como un navegador):

| # | Prueba | Resultado |
|---|---|---|
| 1 | entrar sin sesión | formulario **Acceso socios** ✅ |
| 2 | `admin` / contraseña incorrecta | `index.php?error=1` → *"Usuario o contraseña incorrectos"* ✅ |
| 3 | `admin` / `fit2027` | *usuario: admin \| hora de inicio: …* + **ERP FitZone** con 3 enlaces ✅ |
| 4 | `socio` / `socio123` | la tienda: **12 productos**, **5** con *"Promoción -30%"*, sin avisos ✅ |
| 5 | Cerrar sesión | vuelve al formulario ✅ |
| 6 | sesión caducada (duración bajada a 2 s para la prueba) | *"Tu sesión ha expirado"* ✅ |

**Los errores que aparecieron al construirlo, y lo que enseñan:**
- **`$this->usuarios` (la propiedad, el array) frente a `$usuario` (el parámetro, lo escrito)**: al cruzarlos, nadie podía entrar. Y con `isset` el fallo es **silencioso**: no da ningún aviso, solo `false`.
- **El usuario va entre corchetes para buscar su hash; la contraseña va en `password_verify` para compararla.** `$this->usuarios[$password]` daba *Undefined array key "fit2027"*.
- **`trim($_POST["usuario"] ?? "")`**, con el `??` **dentro** del `trim`: al revés, si falta el campo, *Undefined array key "usuario"*.
- **`header("Location: …")` no detiene el programa**: sin `exit`, el código seguía ejecutándose después de la redirección.
- **`vista/admin.php` en vez de `vista/panel.php`** → *Failed opening required*. Los nombres de archivo en un `require` tienen que ser exactos (el mismo error que en las Partes 04 y 05).
- **Comentarios en las vistas**: los formateadores de código rompen `<?php // … ?>` en dos líneas; con **`<?php /* … */ ?>`** no. Y los comentarios de PHP **no llegan al navegador** (los `<!-- -->` sí).

**Las ideas clave:**
- **Una sola puerta de entrada**: `index.php` abre la sesión (`session_start()` una vez), crea el controlador y elige el método según `?accion=`.
- **El modelo comprueba y da datos; el controlador decide; la vista pinta.** `UsuarioModelo` solo responde `true`/`false`; el controlador guarda la sesión y redirige; las vistas no deciden nada.
- **El contenido cambia según el usuario** porque el controlador elige la vista con `$_SESSION["usuario"]`: `admin` → panel; los demás → tienda (con los productos del modelo).
- **`return;`** sale del método (después de cargar el login); **`exit;`** para todo el programa (después de un `header`).
- **Un método `private`** (`borrarSesion()`) se escribe una vez y lo usan otros métodos de la clase; desde fuera no se puede llamar.
- **Dos tipos de ruta**: en `require`/`include` → `__DIR__`; en `href`/`src` (CSS, imágenes, enlaces) → desde `index.php`, porque las usa el navegador.

---

## 🧭 El proyecto explicado paso a paso

### Paso 1 · `modelo/UsuarioModelo.php`
```php
class UsuarioModelo
{
    private array $usuarios = [
        'admin' => '$2y$10$zKx/MQIco3Q/uBxpe2iSuOsSr8SC/sRWShaA/z3YbUsPVDt4dJvH2',   // fit2027
        'socio' => '$2y$10$iP25Oq/PM1xPHKQ9FpmXuOsiAoz0uZ2rALy6YeXNDpBb/HuF4Re6e',   // socio123
    ];

    public function validarUsuario(string $usuario, string $password)
    {
        if (!isset($this->usuarios[$usuario])) {        // ¿existe ese usuario?
            return false;
        } else {
            return password_verify($password, $this->usuarios[$usuario]);   // ¿la contraseña corresponde a SU hash?
        }
    }
}
```

| Usuario / contraseña | `isset(...)` | hash usado | Resultado |
|---|---|---|---|
| `socio` / `socio123` | sí | el de socio | `true` |
| `admin` / `socio123` | sí | el de admin | `false` |
| `pepe` / `1234` | no | — | `false` (sin aviso) |

### Paso 2 · `modelo/ProductoModelo.php`
```php
class ProductoModelo
{
    private $xmlFile = __DIR__ . '/datos/productos.xml';

    public function obtenerProductos()
    {
        if (file_exists($this->xmlFile)) {
            $productos = simplexml_load_file($this->xmlFile);
            return $productos;                          // la raíz: foreach recorre sus <producto>
        } else {
            exit("No se ha podido cargar los productos");
        }
    }
}
```

### Paso 3 · `controlador/GimnasioControlador.php`
```php
require_once __DIR__ . '/../modelo/UsuarioModelo.php';
require_once __DIR__ . '/../modelo/ProductoModelo.php';

class GimnasioControlador
{
    private UsuarioModelo $usuarioModelo;
    private ProductoModelo $productoModelo;
    const DURACION_SESION = 30 * 60;

    public function __construct()
    {
        $this->usuarioModelo = new UsuarioModelo();
        $this->productoModelo = new ProductoModelo();
    }

    public function validar()
    {
        $usuario = trim($_POST["usuario"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($this->usuarioModelo->validarUsuario($usuario, $password)) {
            session_regenerate_id(true);
            $_SESSION["usuario"] = $usuario;
            $_SESSION["fecha"] = time();
            header("Location: index.php");
        } else {
            header("Location: index.php?error=1");
        }
        exit;
    }

    public function inicio()
    {
        $aviso = "";

        if (!isset($_SESSION["usuario"])) {                         // 1) nadie conectado
            if (isset($_GET["error"])) {
                $aviso = "Usuario o contraseña incorrectos";
            }
            $titulo = "Acceso";
            require __DIR__ . "/../vista/login.php";
            return;
        }

        if (time() - $_SESSION["fecha"] > self::DURACION_SESION) {  // 2) sesión caducada
            $this->borrarSesion();
            $aviso = "Tu sesión ha expirado";
            $titulo = "Acceso";
            require __DIR__ . "/../vista/login.php";
            return;
        }

        if ($_SESSION["usuario"] === "admin") {                     // 3) según quién ha entrado
            $titulo = "ERP FitZone";
            require __DIR__ . "/../vista/panel.php";
        } else {
            $productos = $this->productoModelo->obtenerProductos();
            $titulo = "Tienda FitZone";
            require __DIR__ . "/../vista/tienda.php";
        }
    }

    public function salir()
    {
        $this->borrarSesion();
        header("Location: index.php");
        exit;
    }

    private function borrarSesion()
    {
        $_SESSION = [];
        session_destroy();
    }
}
```

### Paso 4 · Las vistas
**`cabecera.php`** (la incluyen las otras tres): el `<head>` con `css/estilos.css`, el logo y, solo con sesión:
```php
<?php if (isset($_SESSION["usuario"])) : ?>
  usuario: <?= htmlspecialchars($_SESSION["usuario"]) ?> |
  hora de inicio: <?= date("H:i", $_SESSION["fecha"]) ?><br>
  <a href="index.php?accion=salir">Cerrar sesión</a>
<?php endif ?>
```

**`login.php`**: el aviso (si lo hay) y el formulario al router:
```php
<?php if ($aviso !== "") : ?>
  <p class="error"><?= $aviso ?></p>
<?php endif; ?>
<form action="index.php?accion=validar" method="post">
  <div class="fila"><label for="usuario">Usuario</label>
    <input type="text" id="usuario" name="usuario" required autofocus></div>
  <div class="fila"><label for="password">Contraseña</label>
    <input type="password" id="password" name="password" required></div>
  <div class="botones"><button type="submit">Entrar</button></div>
</form>
```

**`panel.php`** (admin): solo HTML, tres enlaces no funcionales:
```php
<h1>ERP FitZone</h1>
<nav class="panel">
  <a href="#"><span class="icono-panel">👥</span> Gestión de Socios</a>
  <a href="#"><span class="icono-panel">📦</span> Gestión de Productos</a>
  <a href="#"><span class="icono-panel">🧾</span> Gestión de Pedidos</a>
</nav>
```

**`tienda.php`** (socio): un recuadro por producto del XML:
```php
<?php foreach ($productos as $producto) : ?>
  <div class="producto">
    <img src="img/productos/<?= htmlspecialchars($producto->imagen) ?>" alt="<?= htmlspecialchars($producto->nombre) ?>">
    <div class="datos">
      <p><strong>Nombre:</strong> <?= htmlspecialchars($producto->nombre) ?></p>
      <p><strong>Marca:</strong> <?= htmlspecialchars($producto->marca) ?></p>
      <p><strong>Categoría:</strong> <?= htmlspecialchars($producto->categoria) ?></p>
      <p><strong>Precio:</strong> <?= number_format((float) $producto->precio, 2, ",", ".") ?> €</p>
      <?php if ((string) $producto->promocion === "si") : ?>
        <p class="promo">Promoción -30% → <?= number_format((float) $producto->precio * 0.70, 2, ",", ".") ?> €</p>
      <?php endif; ?>
      <form><button type="button">Comprar</button></form>
    </div>
  </div>
<?php endforeach; ?>
```

### Paso 5 · `index.php`
```php
session_start();
require_once __DIR__ . "/controlador/GimnasioControlador.php";

$controlador = new GimnasioControlador();
$accion = $_GET["accion"] ?? "";

if ($accion === "validar") {
    $controlador->validar();
} elseif ($accion === "salir") {
    $controlador->salir();
} else {
    $controlador->inicio();
}
```

### Recorrido completo de una visita

| # | El navegador pide | Router | Controlador | Modelo | Resultado |
|---|---|---|---|---|---|
| 1 | `index.php` | `inicio()` | no hay usuario en la sesión | — | vista **login** |
| 2 | POST `?accion=validar` (admin / mal) | `validar()` | `validarUsuario` → `false` | `UsuarioModelo` | redirige a `?error=1` |
| 3 | `index.php?error=1` | `inicio()` | aviso de error | — | **login** con *"Usuario o contraseña incorrectos"* |
| 4 | POST `?accion=validar` (socio / socio123) | `validar()` | `true` → guarda `usuario` y `fecha` | `UsuarioModelo` | redirige a `index.php` |
| 5 | `index.php` | `inicio()` | sesión válida, no es admin | `ProductoModelo` | vista **tienda** (12 productos) |
| 6 | `?accion=salir` | `salir()` | `borrarSesion()` | — | redirige a `index.php` → **login** |
