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
