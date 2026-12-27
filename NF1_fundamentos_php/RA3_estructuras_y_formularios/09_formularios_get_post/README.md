# NF1 · Parte 09 — Formularios: GET y POST

Hasta ahora, todos los datos los escribías tú en el código (`$nombre = "Marc";`). Con un **formulario**, los escribe **el usuario** en la página, y tu PHP los **recibe**.

- **09-A:** cómo viajan los datos de un formulario a PHP (`$_GET` y `$_POST`).
- **09-B:** otros campos (desplegables, botones de opción, casillas) y el formulario en la misma página.

---

# 09-A · Enviar y recibir datos

## 1. El viaje de los datos

```
1. El usuario rellena el formulario y pulsa "Enviar"
2. El navegador ENVÍA los datos al archivo PHP indicado  → (petición)
3. PHP los recibe en un array: $_GET o $_POST
4. PHP genera la página de respuesta con esos datos     ← (respuesta)
```

Es el mismo ciclo petición/respuesta de la Parte 01, pero ahora la petición **lleva datos**.

## 2. El formulario HTML

```html
<form action="procesar.php" method="get">
    <label>Nombre: <input type="text" name="nombre"></label>
    <label>Edad: <input type="number" name="edad"></label>
    <button type="submit">Enviar</button>
</form>
```

Tres atributos que **importan para PHP**:

| Atributo | Dónde | Para qué |
|---|---|---|
| `action` | `<form>` | **A qué archivo** se envían los datos |
| `method` | `<form>` | **Cómo** se envían: `get` o `post` |
| `name` | cada `<input>` | El **nombre** con el que PHP recibirá ese dato |

⚠️ Un `<input>` **sin `name` no se envía**. El `id` no sirve para PHP: lo que cuenta es el `name`.

> 📒
> - `action` = archivo que recibe. `method` = get o post. `name` = la **clave** con la que llega cada dato.
> - Sin `name`, el dato **no viaja**.

## 3. Recibir los datos: `$_GET` y `$_POST`

PHP mete los datos recibidos en un **array asociativo** (Parte 06). Cada `name` del formulario es una **clave**:

```php
// procesar.php
$nombre = $_GET["nombre"];
$edad   = $_GET["edad"];

echo "<p>Hola, $nombre. Tienes $edad años.</p>";
```

Si el formulario usa `method="post"`, el array es **`$_POST`**:

```php
$nombre = $_POST["nombre"];
```

> 📒
> - `method="get"` → los datos llegan en **`$_GET`**. `method="post"` → en **`$_POST`**.
> - Son **arrays asociativos**: `$_POST["nombre"]` → el valor del input con `name="nombre"`.
> - ⚠️ Todo llega como **string**, aunque sea un número: la edad llega como `"35"`, no `35`.

## 4. GET frente a POST

Con **GET**, los datos viajan **en la URL**. Después de enviar, en la barra de direcciones verás:

```
procesar.php?nombre=Marc&edad=35
            │└──────┬────┘│└──┬──┘
            │   1er dato  │ 2º dato
            └ empiezan los datos (?)    & separa cada dato
```

Con **POST**, los datos viajan **ocultos** dentro de la petición: la URL queda solo `procesar.php`.

| | GET | POST |
|---|---|---|
| Dónde van los datos | En la **URL** (`?nombre=Marc`) | **Ocultos** en la petición |
| ¿Se ven? | ✅ Sí, en la barra | ❌ No, en la barra |
| ¿Se puede guardar como favorito o compartir? | ✅ Sí | ❌ No |
| Tamaño | Limitado | Mucho mayor (archivos, textos largos) |
| Úsalo para... | **Consultar**: buscar, filtrar, ver una ficha (`?id=3`) | **Enviar o cambiar**: login, registro, pedidos, contraseñas |

⚠️ **Nunca** contraseñas por GET: quedarían a la vista en la URL, en el historial y en los registros del servidor. Ojo: POST **no es cifrado**, solo no está a la vista; lo que protege los datos es HTTPS.

> 📒 GET = datos en la URL → para **buscar y consultar**. POST = datos ocultos → para **enviar, guardar y contraseñas**. Los formularios de login y registro, **siempre POST**.

## 5. ¿Y si el dato no ha llegado?

Si abres `procesar.php` **directamente** (sin pasar por el formulario), no hay datos:

```
Warning: Undefined array key "nombre"
```

Es el mismo Warning de la Parte 06: pides una clave que no existe. Se evita con **`??`**:

```php
$nombre = $_GET["nombre"] ?? "";
$edad   = $_GET["edad"] ?? "";
```

> 📒 Lee siempre así: `$_POST["campo"] ?? ""`. Si alguien entra sin enviar el formulario, no hay Warning.

## 6. ⚠️ Mostrar lo que escribe el usuario: `htmlspecialchars`

¿Qué pasa si en el campo "nombre" alguien escribe `<b>Marc</b>`? Tu `echo` lo pondría tal cual en la página y el navegador lo **interpretaría como HTML**: saldría en negrita. Y si escribe un `<script>`... ejecutaría código en la página de otros usuarios. Se llama **XSS** y es uno de los ataques más comunes.

`htmlspecialchars` convierte los caracteres especiales en texto inofensivo:

```php
echo htmlspecialchars('<b>Hola</b> & "x"');
// &lt;b&gt;Hola&lt;/b&gt; &amp; &quot;x&quot;   → el navegador muestra el texto, no lo interpreta
```

```php
echo "<p>Hola, " . htmlspecialchars($nombre) . "</p>";
```

> 📒 **Regla de oro:** todo dato que venga del usuario, al **mostrarlo**, pasa por **`htmlspecialchars()`**. Lo profundizaremos en la Parte 10.

## ✏️ Ejercicios 09-A

Todos en esta carpeta (`09_formularios_get_post/`).

### Ejercicio 1 · `formulario.html` + `procesar.php`

1. En `formulario.html`, crea un formulario con `method="get"` y `action="procesar.php"`, con dos campos: **nombre** (texto) y **edad** (número), y un botón *Enviar*.
2. En `procesar.php`, recibe los dos datos con `$_GET` (usando `??`) y muestra: *"Hola, Marc. Tienes 35 años."* Usa `htmlspecialchars` al mostrar el nombre.
3. Añade un enlace *"Volver"* a `formulario.html`.
4. Envía el formulario y **mira la URL**. Apúntala en la libreta.
5. Cambia el formulario a `method="post"` y `procesar.php` a `$_POST`. Envíalo otra vez y **mira la URL**.

**Experimentos:**
- a) Con GET, cambia el nombre **directamente en la URL** (sin el formulario) y pulsa Intro. ¿Qué pasa?
- b) Quita el `name` del campo edad y envía. ¿Qué sale?
- c) Escribe `<b>Marc</b>` como nombre, primero **sin** `htmlspecialchars` y después **con**. ¿Qué diferencia ves?
- d) Abre `procesar.php` directamente, sin pasar por el formulario, primero **sin** `??` y después **con**.

**Preguntas:**
- ¿Qué diferencia hay entre las dos URL del paso 4 y del paso 5?
- ¿Cuál usarías para un formulario de login? ¿Y para un buscador de clases? ¿Por qué?
- Con `var_dump($_GET["edad"])`, ¿qué tipo tiene la edad? ¿Por qué?

> **Conclusiones:**
> - Con GET la URL queda `procesar.php?nombre=marc&edad=123`; con POST, solo `procesar.php`.
> - a) Cambiando la URL se envían datos **sin pasar por el formulario**. Cualquiera puede mandar lo que quiera a tu PHP (también por POST, con otras herramientas). Por eso los datos **siempre se validan en el servidor** (Parte 10): los límites del formulario (`type="number"`, `required`) no protegen nada.
> - b) Sin `name`, el dato **no viaja**. Sin `??` → `Warning: Undefined array key "edad"`; con `??` → no hay aviso, pero la edad queda vacía (`"Tienes  años"`).
> - c) Sin `htmlspecialchars`, `<b>Marc</b>` sale **en negrita**: el navegador interpreta las etiquetas. Con `htmlspecialchars`, se ve el texto `<b>Marc</b>` tal cual, sin interpretarlo.
> - d) Sin `??` → **Warning** (avisa y sigue, la página se muestra); con `??` → nada.
> - `$_GET` es un **array**, pero `$_GET["edad"]` es un **string**: `var_dump` da `string(2) "35"`. Por HTTP todo viaja como **texto**; si necesitas un número, hay que comprobarlo y convertirlo (Parte 10).
> - Login → **POST** (contraseñas, datos privados). Buscador → mejor **GET**: la URL con la búsqueda se puede guardar, compartir y recargar sin el aviso de "reenviar formulario".
> - La página que muestra la respuesta también necesita su esqueleto HTML (`<!DOCTYPE>`, `<meta charset="UTF-8">`...), o las tildes y la ñ pueden salir mal.

---

# 09-B · Otros campos del formulario

En la 09-A solo usaste cajas de texto. Ahora vienen los campos en los que el usuario **elige** en vez de escribir. La regla de oro sigue igual: lo que llega a PHP es el **`name`** (la clave) y el **`value`** (el valor).

## 7. Desplegable: `<select>`

```html
<select name="clase">
    <option value="yoga">Yoga</option>
    <option value="pilates">Pilates</option>
    <option value="spinning" selected>Spinning</option>
</select>
```

- El `name` va en el **`<select>`**, no en cada opción.
- A PHP llega el **`value`** de la opción elegida, **no** el texto que se ve: si eligen *Pilates*, `$_POST["clase"]` vale `"pilates"`.
- `selected` marca la opción que sale elegida por defecto.

> 📒 `<select name="...">` + `<option value="...">`. Llega el **value**, no el texto visible. `selected` = opción por defecto.

## 8. Botones de opción: `type="radio"` (elegir **una**)

```html
<label><input type="radio" name="turno" value="manana"> Mañana</label>
<label><input type="radio" name="turno" value="tarde" checked> Tarde</label>
<label><input type="radio" name="turno" value="noche"> Noche</label>
```

- Todos los del grupo llevan **el mismo `name`**: así el navegador sabe que solo se puede marcar uno.
- Cada uno tiene su propio **`value`**: es lo que llega a PHP.
- ⚠️ Si **no se marca ninguno**, el campo **no se envía** → `Warning: Undefined array key`. Por eso: `$_POST["turno"] ?? ""`.
- `checked` marca el que sale elegido por defecto (y así siempre llega algo).

> 📒 Radio = **mismo `name`**, **distinto `value`**, solo uno marcado. Si no se marca ninguno, **no llega** → usa `??`.

## 9. Casillas: `type="checkbox"` (elegir **varias**)

**Una sola casilla** (sí/no):

```html
<label><input type="checkbox" name="acepto" value="si"> Acepto las normas</label>
```

Si está marcada llega `"si"`; si no, **no llega nada**. Se comprueba con `isset`:

```php
$acepta = isset($_POST["acepto"]);   // true si estaba marcada, false si no
```

**Varias casillas del mismo grupo:** hay que poner **corchetes `[]`** en el `name`:

```html
<label><input type="checkbox" name="extras[]" value="toalla"> Toalla</label>
<label><input type="checkbox" name="extras[]" value="taquilla"> Taquilla</label>
<label><input type="checkbox" name="extras[]" value="entrenador"> Entrenador</label>
```

Con los `[]`, PHP recibe un **array indexado** (Parte 06) con los `value` marcados:

```php
$extras = $_POST["extras"] ?? [];   // si no marcan ninguna: array vacío
// marcan toalla y entrenador → ["toalla", "entrenador"]

foreach ($extras as $extra) {
    echo "<li>" . htmlspecialchars($extra) . "</li>";
}
```

⚠️ Sin los `[]`, cada casilla **pisa** a la anterior y solo llega **la última** marcada.

⚠️ `htmlspecialchars($extras)` con el array entero da **TypeError**: solo acepta strings. Se aplica a **cada elemento**, dentro del `foreach`.

> 📒
> - Una casilla suelta → `isset($_POST["campo"])` (marcada = llega, no marcada = no llega).
> - Varias casillas → `name="extras[]"` → llega un **array**. Léelo con `$_POST["extras"] ?? []` y recórrelo con `foreach`.
> - Sin `[]` → solo llega la **última**.

## 10. Texto largo y campos ocultos

**`<textarea>`**: un cuadro de texto de varias líneas. Llega como un string normal:

```html
<textarea name="comentarios" rows="3"></textarea>
```

**`type="hidden"`**: un campo que **no se ve** en la página, pero **se envía**. Sirve para mandar datos que el usuario no tiene que escribir (por ejemplo, de qué centro viene el formulario):

```html
<input type="hidden" name="centro" value="Panigym Centro">
```

⚠️ Oculto **no es secreto**: cualquiera lo ve con *Ver código fuente* (Ctrl+U) y lo puede cambiar. Nunca pongas ahí precios ni datos de los que te fíes.

> 📒 `textarea` = texto largo (llega como string). `hidden` = se envía sin verse, pero **no es secreto**: el usuario lo puede ver y cambiar.

## Resumen: qué llega a PHP según el campo

| Campo | `name` | Si no se rellena / no se marca | Cómo leerlo |
|---|---|---|---|
| `text`, `number`, `textarea`, `hidden` | `nombre` | Llega `""` (vacío) | `$_POST["nombre"] ?? ""` |
| `select` | `clase` | Llega la opción elegida (siempre hay una) | `$_POST["clase"] ?? ""` |
| `radio` | `turno` (igual en todos) | **No llega** | `$_POST["turno"] ?? ""` |
| `checkbox` suelto | `acepto` | **No llega** | `isset($_POST["acepto"])` |
| `checkbox` en grupo | `extras[]` | **No llega** | `$_POST["extras"] ?? []` → array |

## ✏️ Ejercicios 09-B

### Ejercicio 1 · `inscripcion.html` + `inscripcion.php`

Una ficha de inscripción a una clase del gimnasio.

1. En `inscripcion.html`, un formulario `method="post"` hacia `inscripcion.php` con:
   - **nombre**: caja de texto.
   - **clase**: desplegable con *Yoga, Pilates, Spinning, Crossfit* (los `value` en minúscula: `yoga`, `pilates`...).
   - **turno**: tres radios *Mañana, Tarde, Noche* (sin ninguno marcado por defecto).
   - **extras**: tres casillas *Toalla, Taquilla, Entrenador personal* con `name="extras[]"`.
   - **comentarios**: un `textarea`.
   - **centro**: un campo oculto con el valor `Panigym Centro`.
   - **acepto**: una casilla suelta *"Acepto las normas del gimnasio"*.
2. En `inscripcion.php` (con su esqueleto HTML), recoge todo con `??` (y `isset` para *acepto*) y muestra un resumen:
   - *"Inscripción de Marc en Panigym Centro"*
   - *"Clase: pilates · Turno: tarde"*
   - Los extras en una lista `<ul>` con `foreach`. Si no ha marcado ninguno: *"Sin extras"* (pista: `count`).
   - Los comentarios, o *"Sin comentarios"* si está vacío.
   - Si **no** ha aceptado las normas, en lugar del resumen: *"Debes aceptar las normas para inscribirte"*.
   - Todo lo que venga del usuario, con `htmlspecialchars`.
3. Un enlace *"Volver"* al formulario.

**Experimentos:**
- a) Envía **sin marcar turno** con `?? ""` y después quitándolo. ¿Qué sale en cada caso?
- b) Marca dos extras y pon `var_dump($_POST["extras"]);`. ¿Qué tipo es? ¿Qué posiciones tiene?
- c) Quita los `[]` del `name` de los extras, marca dos y envía. ¿Qué llega?
- d) Cambia el **texto visible** de una opción del desplegable (no el `value`). ¿Cambia lo que llega a PHP?
- e) Abre el formulario con **Ctrl+U**. ¿Se ve el campo oculto? ¿Qué significa eso para la seguridad?

**Preguntas:**
- ¿Por qué todos los radios llevan el mismo `name` y distinto `value`?
- ¿Por qué en los extras se usa `?? []` y no `?? ""`?
- ¿Qué pasa si haces `htmlspecialchars($extras)` con el array entero?

> **Conclusiones (revisión del código):**
> - Un `radio` o `checkbox` **sin `value`** envía `"on"`: no sabrías qué opción han elegido. Siempre con `value`.
> - **Un `<label>` = un campo.** El texto que agrupa varios campos ("Turno:", "Extras:") va fuera de los labels. `for` busca un **`id`**, no un `name`.
> - Si `method` está mal escrito (`mehhod`), el navegador lo ignora y usa **GET**: tu `$_POST` llega vacío, sin ningún aviso.
> - La clave de `$_POST` tiene que coincidir **letra por letra** con el `name` del HTML (`acepta` ≠ `acepto`). Si no coincide, PHP no avisa: es como si no se hubiera marcado.
> - `isset()` ya devuelve `true`/`false`: no hace falta convertirlo a `"si"`/`"no"`. Después: `if (!$acepta)`.
> - Bloques **independientes** (extras y comentarios) van **uno después del otro**, no uno dentro del `else` del otro: si no, los comentarios solo salen cuando hay extras.
> - `empty()` da `true` con `""`, `"0"`, `0`, `[]`, `null` y `false`. Para arrays va bien (`empty($extras)`); para texto del usuario, mejor `=== ""` (si no, el comentario `"0"` se trataría como vacío).

> **Conclusiones (experimentos y preguntas):**
> - a) Sin marcar turno: con `?? ""` **no sale ningún aviso**, el turno queda vacío (`"Turno: "`). Sin `??` → `Warning: Undefined array key "turno"`: es un **aviso**, la página sigue y la variable vale `null`.
> - b) `var_dump` → `array(2) { [0]=> string(6) "toalla" [1]=> string(10) "entrenador" }`: un **array indexado** (posiciones 0 y 1) y cada elemento es un **string**.
> - c) Sin `[]` sí llega algo: **solo la última casilla marcada, como string** (`"entrenador"`), porque cada una pisa a la anterior. Como `$extras` ya no es un array, el `foreach` da `Warning: foreach() argument must be of type array|object, string given` y la lista sale vacía.
> - d) Cambiar el texto visible **no cambia nada** en PHP: llega el `value`.
> - e) El campo oculto no se ve en la página, pero **sí en el código fuente** (Ctrl+U), y el usuario lo puede cambiar antes de enviar. Oculto ≠ secreto: nunca precios ni datos de los que te fíes.
> - Radios: **mismo `name`** para que formen un grupo (solo uno marcado y una sola clave en PHP); **distinto `value`** para saber cuál han elegido.
> - `?? []`: así `$extras` es **siempre un array**, aunque no marquen nada, y `count`/`empty`/`foreach` funcionan. Con `?? ""` sería un string y el `foreach` daría Warning.
> - `htmlspecialchars($extras)` con el array entero → **`Fatal error: Uncaught TypeError`** (espera un string, recibe un array): la página **se detiene** ahí. Por eso se aplica a cada elemento dentro del `foreach`.

## 11. El formulario y su respuesta en el mismo archivo

Hasta ahora usabas **dos archivos**: el formulario (`.html`) y el que procesa (`.php`). Es muy habitual hacerlo **todo en uno**. Ventaja: si el usuario se equivoca, le vuelves a mostrar el formulario **con lo que ya había escrito** y el mensaje de error, sin que tenga que empezar de cero.

### a) Enviar el formulario a sí mismo

```html
<form action="" method="post">
```

`action=""` (vacío) = "envíalo **a esta misma página**".

### b) ¿Es la primera visita o ya lo han enviado?

El mismo archivo se abre **dos veces**:

| Momento | Método de la petición | ¿Hay datos en `$_POST`? |
|---|---|---|
| 1ª vez: el usuario llega a la página (enlace, URL) | **GET** | No |
| 2ª vez: el usuario pulsa *Enviar* | **POST** | Sí |

PHP te dice cuál es con **`$_SERVER["REQUEST_METHOD"]`**:

```php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // han pulsado Enviar → recoger y comprobar los datos
}
```

> 📒 `action=""` → se envía a sí mismo. `$_SERVER["REQUEST_METHOD"] === "POST"` → **han enviado** el formulario. Si es `"GET"`, es la primera visita.

### c) Comprobar los datos y guardar los errores en un array

```php
$nombre = "";
$errores = [];                       // empieza vacío: sin errores

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");

    if ($nombre === "") {
        $errores[] = "El nombre es obligatorio";   // añade un error al array
    }
}
```

- Las variables se crean **antes** del `if` (vacías), para que existan también en la primera visita.
- `trim` quita los espacios: así `"   "` cuenta como vacío.
- Cada problema se **añade** al array con `[]`. Al final: `empty($errores)` → todo correcto.

### d) Mostrar los errores

```php
foreach ($errores as $error) {
    echo "<p style='color:red'>" . $error . "</p>";
}
```

### e) Que el formulario recuerde lo escrito ("sticky")

Se escribe el valor recibido **dentro del campo**:

```php
<input type="text" name="nombre" value="<?= htmlspecialchars($nombre) ?>">
```

En la primera visita `$nombre` es `""` → el campo sale vacío. Si ha habido un error, sale lo que escribió.

En un **desplegable**, la opción elegida lleva `selected`:

```php
<option value="yoga" <?= $clase === "yoga" ? "selected" : "" ?>>Yoga</option>
```

⚠️ Dentro de `value="..."` **también** hace falta `htmlspecialchars`: si alguien escribe `"` en el nombre, cerraría el atributo y rompería el HTML.

> 📒
> - Variables y `$errores = []` **antes** del `if (POST)`.
> - Cada fallo → `$errores[] = "mensaje"`. Todo bien ↔ `empty($errores)`.
> - Sticky: `value="<?= htmlspecialchars($var) ?>"`; en el select, `selected` con un ternario.

### f) La estructura completa

```
<?php
  variables vacías + $errores = []
  si es POST:
      recoger con ?? y trim
      comprobar → añadir errores
?>
<!DOCTYPE html> ... <body>
<?php if (es POST y no hay errores): ?>
      mensaje de confirmación
<?php else: ?>
      errores (foreach)
      formulario con los valores sticky
<?php endif; ?>
</body></html>
```

Fíjate en la sintaxis `if (...): ... else: ... endif;`: es la misma que `{ }`, pero se lee mejor cuando en medio hay **mucho HTML**.

> 📒 `<?php if (...): ?> HTML <?php else: ?> HTML <?php endif; ?>` = un `if/else` que envuelve bloques de HTML.

### Ejercicio 2 · `reserva.php` (todo en un solo archivo)

Una reserva de sesiones para una clase.

1. En `reserva.php`, un formulario `method="post"` y `action=""` con:
   - **nombre**: caja de texto.
   - **clase**: desplegable con una primera opción `<option value="">-- Elige una clase --</option>` y después *Yoga, Pilates, Spinning, Crossfit*.
   - **sesiones**: número (`type="number"`).
2. Arriba, en PHP: variables vacías y `$errores = []`. Si el formulario se ha enviado (`REQUEST_METHOD`):
   - Recoge los tres datos con `??` y `trim`.
   - Si el nombre está vacío → error *"El nombre es obligatorio"*.
   - Si la clase está vacía → error *"Elige una clase"*.
   - Si las sesiones están vacías → error *"Indica cuántas sesiones quieres"*.
3. En el HTML:
   - Si se ha enviado **y no hay errores** → *"Reserva confirmada: Marc, 3 sesiones de pilates"* y un enlace *"Hacer otra reserva"* (a `reserva.php`).
   - Si no → los errores en rojo (con `foreach`) y el formulario.
4. El formulario tiene que **recordar** lo escrito: `value` en el nombre y las sesiones, y `selected` en la clase elegida.

**Experimentos:**
- a) Abre la página por primera vez. ¿Salen errores? ¿Por qué no?
- b) Rellena solo el nombre y envía. ¿Qué pasa con el nombre? ¿Y si quitas el `value="<?= ... ?>"`?
- c) Escribe como nombre `Marc" style="color:red`, primero **sin** `htmlspecialchars` en el `value` y después **con**. ¿Qué pasa?
- d) Después de una reserva correcta, pulsa **F5**. ¿Qué te pregunta el navegador? ¿Por qué?

**Preguntas:**
- ¿Por qué las variables se crean vacías **antes** del `if (POST)`?
- ¿Para qué sirve la opción `value=""` del desplegable?
- ¿Qué ventaja tiene guardar los errores en un array en vez de hacer `echo` directamente?

> **Nota · ¿Y si separo el formulario en otro archivo con `include`?**
> Es buena idea y se hace mucho: el formulario va a `includes/form_reserva.php` y en el `else` se hace `include "includes/form_reserva.php";`. Funciona porque **un `include` comparte las variables** del archivo que lo incluye (`$nombre`, `$clase`, `$errores`...), así que el sticky sigue funcionando.
> - Compensa sobre todo cuando **el mismo formulario se usa en varias páginas** (por ejemplo *crear* y *editar* un socio). Es el primer paso hacia separar **lógica** (PHP arriba) y **vista** (HTML), algo que verás más adelante con el patrón MVC.
> - **No** es un formulario multipaso: eso son varios formularios seguidos que recuerdan los datos de un paso a otro, y se ve en la **Parte 11** y usa **sesiones** (Parte 12).
> - Para aprender, primero todo en un solo archivo (se ve el flujo entero); después, como mejora, se separa el formulario.

> **Conclusiones (ejercicio 2):**
> - Pasos del formulario en la misma página: **1)** variables vacías + `$errores = []`; **2)** `if (POST)` → recoger con `trim(... ?? "")` y comprobar, un `if` **separado** por campo; **3)** `if (POST && empty($errores)):` confirmación; **4)** `else:` errores (`foreach`) + formulario; **5)** sticky.
> - El `??` va **pegado** a lo que puede no existir: `trim($_POST["x"] ?? "")` ✅, `trim($_POST["x"]) ?? ""` ❌ (el Warning salta antes de llegar al `??`).
> - `isset($x) ? $x : "..."` es la versión larga de `$x ?? "..."`. El valor por defecto depende del campo: `""` para texto, número o select; `[]` **solo** para casillas `name="x[]"`.
> - Añadir al final de un array: `$errores[] = "..."`. Sin corchetes **borra** el array; con número (`[0]`) **pisa** esa posición.
> - Cada envío = PHP ejecuta el archivo **de cero** y manda **una página nueva**; lo que está en la rama del `if` que no se cumple **no se envía** (con Ctrl+U no hay `<form>` en la confirmación). Por eso el navegador no "recuerda" los campos: hay que escribirlos con PHP (sticky).
> - El `value` va en el **`<input>`**, nunca en el `<label>`, y pegado a `?>` (un espacio dentro de las comillas forma parte del valor).
> - a) En la primera visita no hay errores porque es **GET**: el `if (POST)` no se ejecuta, nadie comprueba nada y `$errores` sigue `[]` (el `foreach` da 0 vueltas).
> - b) Rellenando solo el nombre salen los errores de clase y sesiones; con el `value` sticky el nombre **sigue escrito**; sin él, el campo sale **vacío** (aunque `$nombre` sigue valiendo `"Marc"` en PHP).
> - c) Sin `htmlspecialchars`, `Marc" style="color:red` **cierra el `value`** y añade un atributo nuevo: el campo muestra *Marc* en **rojo** (Ctrl+U: `value="Marc" style="color:red"`). Con `htmlspecialchars`, las comillas pasan a `&quot;` y el campo muestra el texto completo tal cual.
> - d) F5 en la confirmación → *"¿Volver a enviar el formulario?"*: F5 **repite la última petición**, que fue un **POST** con los datos. Si se guardara en una base de datos, se crearía **otra reserva repetida**. (Se evita redirigiendo después del POST; lo veremos en la Parte 13, redirecciones.)
> - Las variables vacías antes del `if (POST)` son para la **primera visita (GET)**: el `if` no se ejecuta y, sin ellas, el `value` y el `foreach` darían `Warning: Undefined variable`.
> - `<option value="">` obliga a **elegir**: si no eligen, llega `""` y salta el error. Sin ella, la primera clase real (Yoga) saldría marcada por defecto y nunca sabrías si la eligieron de verdad.
> - Errores en un array: se muestran **todos a la vez**, **donde quieras** (encima del formulario, no antes del `<!DOCTYPE>`), y `empty($errores)` te dice si todo está bien.

## 📌 Resumen de la Parte 09

| Concepto | Lo esencial |
|---|---|
| `action` / `method` / `name` | A qué archivo / cómo (GET o POST) / clave con la que llega cada dato |
| `$_GET` / `$_POST` | Arrays asociativos; **todo llega como string** |
| GET vs POST | GET = datos en la URL (buscar, consultar). POST = ocultos (login, enviar, guardar). POST ≠ cifrado |
| Dato que puede no llegar | `$_POST["x"] ?? ""` (radio, casillas, visita directa) |
| Mostrar datos del usuario | **Siempre** `htmlspecialchars` (también dentro de `value="..."`) |
| `select` / `radio` | Llega el **`value`**, no el texto. Radios: mismo `name`, distinto `value` |
| `checkbox` | Suelta → `isset`. Grupo → `name="x[]"` → array → `?? []` + `foreach` |
| `hidden` | Se envía sin verse, pero **no es secreto** |
| Misma página | `action=""` + `$_SERVER["REQUEST_METHOD"] === "POST"` |
| Validar | Un `if` por campo → `$errores[] = "..."` → `empty($errores)` |
| Sticky | `value="<?= htmlspecialchars($x) ?>"`; en select, `selected` con ternario |
| Nunca confíes en el cliente | URL, `hidden`, `required`... todo se puede cambiar: **se valida en el servidor** |
