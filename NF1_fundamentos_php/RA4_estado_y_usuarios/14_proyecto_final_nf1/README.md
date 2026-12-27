# NF1 · Parte 14 — Proyecto final: "FitZone", la web del gimnasio

Este proyecto junta **todo NF1** y sigue **la misma estructura que la práctica de NF1** (acceso, sesión con caducidad, cabecera con `include`, registro en tres pantallas con confirmar/cancelar, funciones y comentarios de servidor). Cambia el tema (un gimnasio en vez de una biblioteca), pero si sabes hacer y **explicar** este proyecto, sabes hacer lo que pide el examen.

> No se usa nada que no hayamos visto. Lo que la práctica pide y no estaba en las partes 1–13 está en la **Parte 13-C** (caducidad, comentarios y mecanismos de autenticación).

## Qué hace la aplicación

```
            ┌──────────────── sin sesión ────────────────┐
            ▼                                            │
      acceso.php ──(POST)──▶ validar.php ──OK──▶ index.php ◀── (con sesión)
        │   "Nuevo socio"        │ mal                 │
        │                        └──▶ index.php        └─▶ cerrar_sesion.php ─▶ acceso.php
        ▼
   nuevo_socio.php ──Aceptar──▶ confirmar_socio.php ──Confirmar──▶ crear_socio.php
        ▲                              │
        └──────────── Cancelar ────────┘   (vuelve con los campos rellenos)
```

## Requisitos

**Generales**
- Todo el proyecto en la carpeta **`gimnasio/`**. La página principal es **`index.php`**.
- Todas las páginas tienen una **cabecera** con el nombre del gimnasio (**FitZone**, *"Tu gimnasio en línea"*) y sus colores, en un archivo aparte (`cabecera.php`) que se añade con **`include`**.
- Los estilos van en `css/estilos.css`. Todo **centrado y alineado** (etiquetas a la izquierda de los campos, botones debajo).
- Las funciones que se usen en varias páginas van en **`funciones.php`** (como mínimo una función, **comentada**: qué hace y dónde se usa).
- Cada archivo empieza con un comentario **`// [SERVIDOR]`** que explica qué pide el navegador, qué hace el servidor y qué responde. Los comentarios deben ser de PHP (no se ven en el navegador).
- En algún sitio (por ejemplo en `validar.php`), un comentario que **identifique y caracterice los mecanismos de autenticación** (sesiones, cookies, HTTP Basic, tokens…) y explique por qué usas sesiones.

**1 · Acceso y sesión**
- **`index.php`**: si **no hay sesión**, redirige a `acceso.php`. Si la hay: cabecera + *"Bienvenido/a a FitZone"*, y en la cabecera *"usuario: admin | hora de inicio: 17:38"* y un enlace *"Cerrar sesión"*.
- **`acceso.php`**: formulario **ACCESO** con usuario, contraseña, botón **Entrar** y un enlace **"Nuevo socio"** (`nuevo_socio.php`). Envía los datos a **`validar.php`**.
- **`validar.php`**: solo PHP.
  - Usuario permitido: **`admin`**, contraseña **`fit2027`** (guarda la contraseña como **hash** con `password_hash`, como en la Parte 13).
  - Si es correcto: `session_regenerate_id(true)`, guarda el usuario y la **hora de inicio** en la sesión y redirige a `index.php`.
  - Si no: redirige a `index.php` (que, al no haber sesión, mandará a `acceso.php`). Opcional: mostrar *"Usuario o contraseña incorrectos"* en `acceso.php` (con `?error=1`).
- La sesión **caduca a los 30 minutos** de haber iniciado sesión (Parte 13-C).
- **`cerrar_sesion.php`**: cierra la sesión del todo y vuelve a `acceso.php`.

**2 · Alta de socio (tres pantallas)**
- **`nuevo_socio.php`** — *"Alta de socio"*: nombre, edad, nick y contraseña. Botones **Aceptar** (va a `confirmar_socio.php`) y **Cancelar** (vuelve a `acceso.php`).

  | Campo | Reglas |
  |---|---|
  | Nombre | obligatorio, 2–40 caracteres |
  | Edad | entero de 14 a 99 |
  | Nick | obligatorio, **hasta 8** caracteres |
  | Contraseña | **exactamente 5** caracteres |

- **`confirmar_socio.php`** — *"Confirmar socio"*:
  - Valida los datos (reutiliza tus funciones de la Parte 10). Si hay errores, los muestra con un enlace/botón para volver a `nuevo_socio.php` con lo escrito.
  - Si están bien, los muestra **escritos en los campos** de un formulario de confirmación (de solo lectura, `readonly`). Junto a la edad: **"(joven)"** si tiene de **15 a 20** años, **"(senior)"** si tiene **más de 60**.
  - Botones **Confirmar** (va a `crear_socio.php`) y **Cancelar** (vuelve a `nuevo_socio.php` **con los campos rellenos** para corregirlos).
- **`crear_socio.php`**:
  - Vuelve a validar (los `hidden` se pueden manipular).
  - Muestra *"El socio **nick** se ha dado de alta correctamente"*, el **nombre**, la **edad** (si es joven, con el icono `img/joven.svg`) y un enlace **"Volver al inicio"**.
  - (No hay base de datos todavía: el socio no se guarda en ningún sitio. Eso llega en NF3.)

## Archivos

```
14_proyecto_final_nf1/gimnasio/
├── index.php             página principal (protegida)
├── cabecera.php          cabecera común (include)
├── funciones.php         funciones reutilizables
├── acceso.php            formulario de acceso
├── validar.php           comprueba usuario y contraseña (solo PHP)
├── cerrar_sesion.php     logout (solo PHP)
├── nuevo_socio.php       alta: formulario
├── confirmar_socio.php   alta: confirmación
├── crear_socio.php       alta: resultado
├── css/estilos.css       estilos
└── img/joven.svg         icono para los jóvenes (ya hecho)
```

Los archivos están creados **vacíos** (menos el icono). El proyecto se hace **paso a paso**:

| Paso | Qué | Partes que repasa |
|---|---|---|
| 1 | `cabecera.php`, `css/estilos.css` y un `index.php` que solo incluye la cabecera | 8 (include) |
| 2 | `funciones.php` (sesión: iniciar, comprobar con caducidad, cerrar), `acceso.php`, `validar.php` | 7, 12, 13 |
| 3 | `index.php` protegido con bienvenida, usuario y hora, y `cerrar_sesion.php` | 12, 13 |
| 4 | `nuevo_socio.php`: formulario con sticky (también al volver de Cancelar) | 9, 10 |
| 5 | `confirmar_socio.php`: validar, joven/senior, campos `readonly` + `hidden`, Confirmar/Cancelar | 4, 10, 11 |
| 6 | `crear_socio.php`: revalidar, mensaje, icono y enlace | 11 |
| 7 | Comentarios `[SERVIDOR]`, mecanismos de autenticación y repaso final | 13-C |

Para probarlo: `http://localhost/formacion-php/NF1_fundamentos_php/RA4_estado_y_usuarios/14_proyecto_final_nf1/gimnasio/`

---

# 🧭 El proyecto FitZone explicado paso a paso

Esta es la solución terminada y probada, explicada en el orden en que se construyó. El código de cada paso está **resumido**: los comentarios `[SERVIDOR]` completos están en los archivos.

## Cómo se reparten el trabajo los archivos

| Archivo | Tipo | Quién lo pide | Qué responde |
|---|---|---|---|
| `cabecera.php` | trozo de página | nadie: lo incluyen las demás | el principio del HTML y el `<header>` |
| `funciones.php` | solo funciones | nadie: lo incluyen con `require_once` | nada |
| `index.php` | página **privada** | GET | 302 a `acceso.php` o la bienvenida |
| `acceso.php` | página pública | GET (con `?error`, `?caducada` o `?salir`) | el formulario de acceso |
| `validar.php` | solo PHP | POST desde `acceso.php` | **siempre** un 302 |
| `cerrar_sesion.php` | solo PHP | GET desde "Cerrar sesión" | 302 a `acceso.php?salir=1` |
| `nuevo_socio.php` | página pública | GET (vacío) o POST (sticky) | el formulario de alta |
| `confirmar_socio.php` | página pública | POST desde `nuevo_socio.php` | los errores o la confirmación |
| `crear_socio.php` | página pública | POST desde Confirmar | el mensaje de alta |

> 📒 **Apunta:** hay tres tipos de archivo PHP:
> - los que **se incluyen** (`cabecera.php`, `funciones.php`): nunca se piden directamente;
> - las **páginas** (muestran HTML);
> - los de **solo PHP** (`validar.php`, `cerrar_sesion.php`): hacen algo y **redirigen**, nunca muestran nada.

---

## Paso 1 · La cabecera común (`include`)

**Idea:** todo el principio de la página (DOCTYPE, `<head>` con el CSS y el `<header>`) va en un solo archivo. Cada página lo añade con `include`.

**`cabecera.php`** (resumido):
```php
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>FitZone <?= htmlspecialchars($titulo) ?></title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <header class="cabecera">
    <div>
      <div class="logo">Fit<span>Zone</span></div>
      <div class="lema">Tu gimnasio en línea</div>
    </div>
    <div class="info-usuario">
      <!-- (paso 4) usuario y hora si hay sesión -->
    </div>
  </header>
```
No cierra `</body>` ni `</html>`: eso lo hace **cada página** al final.

**Cómo la usa cada página:**
```php
<?php
$titulo = "Inicio";        // 1) PRIMERO la variable…
include "cabecera.php";    // 2) …DESPUÉS el include (que usa $titulo)
?>
<main> … </main>
</body>
</html>
```

**Por qué funciona:** `include` "pega" el archivo en ese punto, así que comparte las variables de la página. **El orden importa.** Con el `include` antes de `$titulo`, sale `Warning: Undefined variable $titulo in cabecera.php` y la pestaña dice solo "FitZone" (lo comprobamos).

**Los estilos:** `css/estilos.css` ya venía hecho. Clases que se usan: `fila` (etiqueta + campo alineados), `botones` / `boton`, `error` / `ok`, `enlace` e `icono`.

---

## Paso 2 · `funciones.php`: la sesión en tres funciones

**Idea:** lo que se usa en **varias páginas** va en funciones, en un archivo que todas incluyen con `require_once`. Lo pide la práctica: *"si la misma lógica se usa en varios lugares, encapsúlala en una función"*.

```php
<?php
session_start();                    // abre la sesión: recupera la del usuario (cookie) o crea una
const DURACION_SESION = 30 * 60;    // 1800 segundos

/** Inicia la sesión tras comprobar la contraseña. Se usa en: validar.php */
function iniciarSesion(string $usuario): void
{
  session_regenerate_id(true);      // nuevo id → evita la fijación de sesión
  $_SESSION["usuario"] = $usuario;
  $_SESSION["fecha"] = time();      // momento del login: para caducar y para mostrar la hora
}

/** Comprueba que hay usuario y que no han pasado 30 min. Se usa en: index.php */
function comprobarSesion(): void
{
  if (!isset($_SESSION["usuario"])) {
    header("Location: acceso.php");
    exit;
  }
  if (time() - $_SESSION["fecha"] > DURACION_SESION) {
    cerrarSesion();
    header("Location: acceso.php?caducada=1");
    exit;
  }
}

/** Cierra la sesión del todo. Se usa en: cerrar_sesion.php y al caducar */
function cerrarSesion(): void
{
  $_SESSION = [];                                      // 1) vacía los datos
  setcookie(session_name(), "", time() - 3600, "/");   // 2) borra la cookie (fecha pasada)
  session_destroy();                                   // 3) borra el archivo del servidor
}
```

**Puntos clave:**
- `comprobarSesion()` llama a `cerrarSesion()`, que está **más abajo**, y funciona: PHP registra todas las funciones del archivo antes de ejecutarlo.
- `cerrarSesion()` es una función aparte porque se usa en **dos sitios**: al caducar y al pulsar "Cerrar sesión".
- **`?caducada=1`** es un aviso que nos pasamos por la URL. `acceso.php` no puede mirar la sesión para saber por qué ha llegado el usuario, porque la acabamos de destruir.

**Errores que salieron al hacerlo (y su síntoma):**

| Error | Qué pasaba |
|---|---|
| guardar `$_SESSION["fecha"]` y leer `$_SESSION["inicio"]` | `time() - null` = millones de segundos → la sesión **caducaba nada más entrar** |
| `header("Location : acceso.php")` (con un espacio) | **500 Internal Server Error** |

---

## Paso 3 · `acceso.php` y `validar.php`: el login en dos archivos

**Idea:** el formulario **no se envía a sí mismo** (como en la Parte 13), sino a otro archivo (`validar.php`) que solo decide adónde ir.

**`acceso.php`.** Primero elige el aviso según la URL y luego pinta el formulario:
```php
<?php
$titulo = "Acceso";
$aviso = "";
if (isset($_GET["caducada"])) {
  $aviso = "Tu sesión ha caducado. Debes iniciar sesión de nuevo";
} elseif (isset($_GET["error"])) {
  $aviso = "Usuario o contraseña incorrectos.";
} elseif (isset($_GET["salir"])) {
  $aviso = "Has cerrado sesión";
}
include "cabecera.php";
?>
<main>
  <h1>ACCESO</h1>
  <?php if ($aviso !== "") : ?>
    <p class="error"><?= $aviso ?></p>
  <?php endif; ?>
  <form action="validar.php" method="post">
    <div class="fila">
      <label for="usuario">Usuario</label>
      <input type="text" id="usuario" name="usuario" required>
    </div>
    <div class="fila">
      <label for="password">Contraseña</label>
      <input type="password" id="password" name="password" required>
    </div>
    <div class="botones"><button type="submit">Entrar</button></div>
    <a href="nuevo_socio.php" class="enlace">Nuevo socio</a>
  </form>
</main>
</body>
</html>
```

**`validar.php`.** Solo PHP, y siempre termina en una redirección:
```php
<?php
require_once "funciones.php";

$usuarioValido = "admin";
$hashValido = '$2y$10$zKx/...';           // hash de "fit2027", con comillas SIMPLES

$usuario = trim($_POST["usuario"] ?? "");   // ?? DENTRO del trim
$password = $_POST["password"] ?? "";       // la contraseña SIN trim

if ($usuario === $usuarioValido && password_verify($password, $hashValido)) {
  iniciarSesion($usuario);
  header("Location: index.php");
  exit;
} else {
  header("Location: acceso.php?error=1");
  exit;
}
```

**Puntos clave:**
- **El hash va con comillas simples.** Con dobles, PHP intenta sustituir `$2y`, `$10`… como variables, y el hash se rompe.
- **`trim($_POST["x"] ?? "")`:** el `??` va **dentro**, pegado a lo que puede no existir. `trim($_POST["x"]) ?? ""` llega tarde: el *Warning* ya ha salido.
- **La contraseña no lleva `trim`**, porque un espacio puede formar parte de ella.

**Errores que salieron:**

| Error | Qué pasaba |
|---|---|
| `header("Locations: ...")` | no redirigía: la página se quedaba **en blanco** (200 con 0 bytes) |
| `trim($_POST["usuario"]) ?? ""` | *Warning: Undefined array key* al abrir `validar.php` sin formulario |
| el aviso calculado pero no pintado en el HTML | `?error=1` no mostraba nada |
| `href="nuevo_socio"` (sin `.php`) | 404 |
| `class="botnones"` | el botón no cogía el estilo |

---

## Paso 4 · `index.php` protegido, la cabecera con el usuario y `cerrar_sesion.php`

**`index.php`**: la primera línea útil es `comprobarSesion()`.
```php
<?php
require_once "funciones.php";   // session_start + funciones
comprobarSesion();              // sin login o caducada → acceso.php (y exit)
$titulo = "Inicio";
include "cabecera.php";
?>
<main>
  <h1>Bienvenido/a a FitZone</h1>
</main>
</body>
</html>
```

**`cabecera.php`**: dentro de `info-usuario`, **solo si hay sesión**:
```php
<?php if (isset($_SESSION["usuario"])) : ?>
  usuario: <?= htmlspecialchars($_SESSION["usuario"]) ?> |
  hora de inicio: <?= date("H:i", $_SESSION["fecha"]) ?><br>
  <a href="cerrar_sesion.php">Cerrar sesión</a>
<?php endif; ?>
```
- `date("H:i", $_SESSION["fecha"])` convierte los segundos guardados en el login en una hora (`17:38`).
- **La "trampa":** en `acceso.php` no hay `session_start()`, así que `$_SESSION` no existe. Pero `isset()` **nunca da Warning**: devuelve `false` y la cabecera no pinta nada.

**`cerrar_sesion.php`**:
```php
<?php
require_once "funciones.php";   // hace falta abrir la sesión para poder destruirla
cerrarSesion();
header("Location: acceso.php?salir=1");
exit;
```

---

## Paso 5 · `nuevo_socio.php`: el formulario de alta (sticky)

**Idea:** a esta página se llega de **dos formas**:
- por **GET**, desde el enlace "Nuevo socio" → los campos salen vacíos;
- por **POST**, desde **Cancelar** o **Volver y corregir** de `confirmar_socio.php` → los campos salen rellenos.

Con `?? ""` el mismo código sirve para los dos casos.
```php
<?php
$titulo = "Alta de socio";
$nombre = $_POST["nombre"] ?? "";
$edad = $_POST["edad"] ?? "";
$nick = $_POST["nick"] ?? "";
$password = $_POST["password"] ?? "";
include "cabecera.php";
?>
<main>
  <h1>Alta de socio</h1>
  <form action="confirmar_socio.php" method="post">
    <div class="fila">
      <label for="nombre">Nombre</label>
      <input type="text" id="nombre" name="nombre" required value="<?= htmlspecialchars($nombre) ?>">
    </div>
    <!-- igual: edad (type="number"), nick (maxlength="8"), contraseña (type="password" maxlength="5") -->
    <div class="botones">
      <button type="submit">Aceptar</button>
      <a href="acceso.php" class="boton">Cancelar</a>
    </div>
  </form>
</main>
</body>
</html>
```

**Puntos clave:**
- **`name` es para PHP** (la clave de `$_POST`) e **`id` es para el HTML** (`<label for>` y el CSS). El `for` va en la **etiqueta** y el `id` en el **campo**, y un `id` no se repite.
- **`maxlength` ayuda al usuario, pero no es seguridad**: se salta con F12. Y no limita el `value` que pone el servidor: al volver con el nick `nicklargo`, sale entero.
- **La contraseña lleva `value`** solo porque la práctica pide que, al cancelar, vuelvan **todos** los campos. En una web real no se haría.

**Errores que salieron:**

| Error | Qué pasaba |
|---|---|
| dos inputs `name="password"` | dos casillas; PHP solo recibe la **última** |
| el `id` puesto en el `<label>` | la etiqueta apuntaba a sí misma, y había un `id="password"` repetido |

---

## Paso 6 · `validarSocio()` y `tipoEdad()` (en `funciones.php`)

Se usan en **dos páginas** (`confirmar_socio.php` y `crear_socio.php`), por eso van en funciones.

```php
/**
 * Valida los datos del alta de socio.
 * Devuelve un array con los errores (clave = campo); vacío si todo está bien.
 * Se usa en: confirmar_socio.php y crear_socio.php.
 */
function validarSocio(string $nombre, string $edad, string $nick, string $password): array
{
  $errores = [];
  if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 40) {
    $errores["nombre"] = "El nombre debe tener entre 2 y 40 caracteres";
  }
  $edadNumero = filter_var($edad, FILTER_VALIDATE_INT);
  if ($edadNumero === false || $edadNumero < 14 || $edadNumero > 99) {
    $errores["edad"] = "La edad debe ser un número entero entre 14 y 99";
  }
  if ($nick === "" || mb_strlen($nick) > 8) {
    $errores["nick"] = "El nick es obligatorio y como máximo 8 caracteres";
  }
  if (strlen($password) !== 5) {
    $errores["password"] = "La contraseña debe tener exactamente 5 caracteres";
  }
  return $errores;
}

/** "joven" (15 a 20), "senior" (más de 60) o "". Se usa en: confirmar y crear */
function tipoEdad(int $edad): string
{
  if ($edad >= 15 && $edad <= 20) {
    return "joven";
  } elseif ($edad > 60) {
    return "senior";
  }
  return "";
}
```

**Puntos clave:**
- **`mb_strlen`** cuenta letras: `"Ló"` = 2. `strlen` cuenta bytes: `"Ló"` = 3.
- **`filter_var($edad, FILTER_VALIDATE_INT)`** devuelve el número o `false`: `"18"` → 18; `"18.5"`, `"hola"` y `""` → `false`. Se compara con `=== false`.
- **`!== 5`** cubre a la vez menos de 5 y más de 5.
- **Los límites:** *"de 15 a 20"* → `>=` y `<=`; *"más de 60"* → `>`. Por eso con **60** devuelve `""`, y con **61** devuelve `"senior"`.

**Los casos que se probaron:**

| Datos | Errores |
|---|---|
| `"Ana López", "18", "ana", "12345"` | ninguno |
| nombre `"A"` | nombre |
| edad `"13"`, `"18.5"`, `"hola"`, `"100"` | edad |
| nick `""`, `"nicklargo"` | nick |
| contraseña `"1234"`, `"123456"` | password |
| todo vacío | los 4 |

**Errores que salieron:**

| Error | Qué pasaba |
|---|---|
| el parámetro `$passwsord`, usado como `$password` | *Warning: Undefined variable $password* (son dos variables distintas) |
| sin `return $errores;` | *Fatal error: Return value must be of type array, none returned* |

---

## Paso 7 · `confirmar_socio.php`: validar y confirmar

**Idea:** hay **dos respuestas posibles** (`if : else : endif`), y cada rama es completa: lo que abre, lo cierra dentro.

```php
<?php
require_once "funciones.php";
$titulo = "Confirmar socio";
$nombre = trim($_POST["nombre"] ?? "");
$edad = trim($_POST["edad"] ?? "");
$nick = trim($_POST["nick"] ?? "");
$password = $_POST["password"] ?? "";
$errores = validarSocio($nombre, $edad, $nick, $password);
$tipo = empty($errores) ? tipoEdad((int) $edad) : "";
include "cabecera.php";
?>
<main>
  <h1>Confirmar socio</h1>

  <?php if (!empty($errores)) : ?>
    <ul class="error">
      <?php foreach ($errores as $error) : ?>
        <li><?= $error ?></li>
      <?php endforeach; ?>
    </ul>
    <form action="nuevo_socio.php" method="post">
      <input type="hidden" name="nombre" value="<?= htmlspecialchars($nombre) ?>">
      <!-- …y otros 3 hidden: edad, nick, password -->
      <button type="submit">Volver y corregir</button>
    </form>

  <?php else : ?>
    <form action="crear_socio.php" method="post">
      <div class="fila">
        <label for="edad">Edad <?= $tipo !== "" ? "($tipo)" : "" ?></label>
        <input type="text" id="edad" name="edad" readonly value="<?= htmlspecialchars($edad) ?>">
      </div>
      <!-- …nombre, nick y contraseña igual, con readonly -->
      <div class="botones">
        <button type="submit">Confirmar</button>
        <button type="submit" formaction="nuevo_socio.php">Cancelar</button>
      </div>
    </form>
  <?php endif; ?>
</main>
</body>
</html>
```

**Tres cosas nuevas:**

| | Qué hace |
|---|---|
| `readonly` | se ve, no se puede editar y **sí se envía** (`disabled` **no** se envía) |
| `formaction="nuevo_socio.php"` | **ese botón** envía el mismo formulario a otra página. Confirmar → `crear_socio.php`; Cancelar → `nuevo_socio.php` con los 4 datos (que pinta gracias al sticky) |
| `$tipo !== "" ? "($tipo)" : ""` | *"Edad (joven)"*, *"Edad (senior)"* o solo *"Edad"* |

- **`(int) $edad`** convierte el texto `"18"` en el número `18`, que es lo que pide `tipoEdad(int $edad)`. Solo se llama si **no hay errores**, porque si la edad es `"hola"` no tiene sentido.

**Errores que salieron:**

| Error | Qué pasaba |
|---|---|
| copiar el comentario `<!-- …igual con edad, nick y password… -->` en vez de escribir los campos | "Volver y corregir" solo devolvía el nombre; Confirmar llegaba sin nick ni contraseña |
| el `</form>` del caso A después del `endif` | en el caso correcto salían **dos** `</form>` |

---

## Paso 8 · `crear_socio.php`: revalidar y mostrar el alta

**Idea:** **se vuelve a validar**. A esta página puede llegar cualquier cosa: alguien puede quitar el `readonly` con F12 o enviar un POST a mano. El servidor nunca se fía del navegador.

```php
<?php
require_once "funciones.php";
$titulo = "Socio creado";
// … recoger los 4 datos igual que en confirmar_socio.php …
$errores = validarSocio($nombre, $edad, $nick, $password);   // segunda validación
$tipo = empty($errores) ? tipoEdad((int) $edad) : "";
include "cabecera.php";
?>
<main>
  <h1>Alta de socio</h1>
  <?php if (!empty($errores)) : ?>
    <p class="error">Los datos no son válidos. Vuelve a rellenar el formulario.</p>
    <a href="nuevo_socio.php" class="enlace">Ir al alta de socio</a>
  <?php else : ?>
    <p class="ok">El socio <?= htmlspecialchars($nick) ?> se ha dado de alta correctamente</p>
    <p>Nombre: <?= htmlspecialchars($nombre) ?></p>
    <p>
      Edad: <?= (int) $edad ?>
      <?php if ($tipo === "joven") : ?>
        <img src="img/joven.svg" alt="joven" class="icono">
      <?php endif; ?>
    </p>
  <?php endif; ?>
  <a href="index.php" class="enlace">Volver al inicio</a>
</main>
</body>
</html>
```
- **La contraseña no se muestra nunca.**
- *"Volver al inicio"* va a `index.php`, que es **privado**: si se ha dado de alta sin hacer login, acaba en `acceso.php`. Es correcto.
- **Todavía no se guarda nada:** sin base de datos, el socio "desaparece". Lo guardaremos en NF3.

---

## Paso 9 · Comentarios de servidor y mecanismos de autenticación

**La cabecera `[SERVIDOR]`** va en todos los archivos, dentro de `<?php` y con `//`, así que **no llega al navegador**. Responde a tres preguntas:
1. ¿Qué pide el navegador (GET o POST, y desde dónde)?
2. ¿Qué hace el servidor?
3. ¿Qué responde (una página o un 302)?

```php
<?php
// [SERVIDOR] index.php — página principal de FitZone (PRIVADA)
// El navegador la pide por GET y envía la cookie PHPSESSID (si la tiene).
// El servidor recupera la sesión y comprueba con comprobarSesion() que hay
// un usuario conectado y que no han pasado 30 minutos desde el login.
// Responde: sin sesión o caducada → 302 a acceso.php;
//           con sesión válida → la página con la cabecera y la bienvenida.
```
- En **`cabecera.php`**, que empieza con `<!DOCTYPE>`, el comentario va en un bloque `<?php … ?>` **antes** del DOCTYPE.
- **Nunca pongas `?>` dentro de un comentario `//`**, porque cierra el bloque PHP.

**Los mecanismos de autenticación**, en un comentario de `validar.php`:
- **Autenticación** = ¿quién eres? (el login). **Autorización** = ¿qué puedes hacer? (`comprobarSesion`).

| Mecanismo | Dónde quedan los datos | Punto clave |
|---|---|---|
| **Sesiones** (el que usamos) | en el **servidor**; el navegador solo guarda el id (PHPSESSID) | el usuario no puede tocar los datos; si roban el id, se hacen pasar por él |
| Cookies con los datos | en el **navegador** | se leen y cambian con F12: inseguro |
| HTTP Basic / Digest | los gestiona el navegador, en una cabecera | Basic solo codifica (base64): necesita HTTPS; no hay formulario propio ni un logout fácil |
| Tokens (JWT) | el cliente guarda un token firmado | el servidor no guarda nada; para APIs y apps (NF4) |
| OAuth | otro servicio (Google…) autentica | nunca vemos la contraseña |

**Por qué sesiones:** es una web con formulario propio, los datos quedan en el servidor y PHP lo trae hecho. Además, FitZone tiene tres medidas de seguridad:
- la contraseña como **hash** (`password_hash` / `password_verify`);
- **`session_regenerate_id`** al entrar, contra la fijación de sesión;
- la **caducidad** a los 30 minutos.

**Para comprobarlo:** con **Ctrl+U** en cualquier página, no aparece ningún `[SERVIDOR]`. Lo verificamos: 0 apariciones.

---

## 🔁 Recorrido completo (todas las pruebas pasaron)

| # | Acción | Petición | Respuesta |
|---|---|---|---|
| 1 | Abrir `index.php` sin login | GET `index.php` | 302 → `acceso.php` |
| 2 | Entrar con una contraseña mala | POST `validar.php` | 302 → `acceso.php?error=1` → *"Usuario o contraseña incorrectos."* |
| 3 | Entrar con `admin` / `fit2027` | POST `validar.php` | 302 → `index.php` → *"usuario: admin \| hora de inicio: 19:55"* |
| 4 | Pasan 30 minutos | GET `index.php` | 302 → `acceso.php?caducada=1` y `PHPSESSID=deleted` |
| 5 | Pulsar "Cerrar sesión" | GET `cerrar_sesion.php` | 302 → `acceso.php?salir=1` |
| 6 | "Nuevo socio" | GET `nuevo_socio.php` | formulario vacío |
| 7 | Aceptar con Ana, 18 | POST `confirmar_socio.php` | campos `readonly` y *"Edad (joven)"* |
| 8 | Cancelar | POST `nuevo_socio.php` | formulario **con los 4 campos rellenos** |
| 9 | Aceptar con edad `hola` y contraseña `1234` | POST `confirmar_socio.php` | lista de errores + "Volver y corregir" (4 hidden) |
| 10 | Confirmar con Ana, 18 | POST `crear_socio.php` | *"El socio ana se ha dado de alta correctamente"* + icono |
| 11 | Confirmar con Pepe, 65 | POST `crear_socio.php` | el mismo mensaje, sin icono (en confirmar salía *"(senior)"*) |
| 12 | POST a `crear_socio.php` con contraseña `12` | POST `crear_socio.php` | *"Los datos no son válidos"* |

## ✅ Conclusiones del proyecto
- **`include`** para lo que se repite en el HTML (la cabecera); **funciones en `require_once`** para lo que se repite en el PHP (la sesión y la validación).
- Una **página privada** empieza siempre igual: `require_once "funciones.php"` + `comprobarSesion()`.
- Un **archivo de solo PHP** (`validar.php`, `cerrar_sesion.php`) siempre termina en `header("Location: ...")` + `exit`.
- Los avisos entre páginas sin sesión viajan por la URL (`?error=1`, `?caducada=1`, `?salir=1`) y se leen con `isset($_GET[...])`.
- La **caducidad** es nuestra: `$_SESSION["fecha"] = time()` al entrar, y `time() - fecha > 1800` en cada página privada.
- **Validar en cada página que recibe datos**: la validación del navegador (`required`, `maxlength`, `readonly`) es comodidad; la del servidor es la seguridad.
- **`readonly` sí se envía; `disabled` no.** **`formaction`** cambia el destino de un solo botón.
- Los **comentarios de PHP no llegan al navegador**. Los del HTML sí, y se ven con Ctrl+U.
