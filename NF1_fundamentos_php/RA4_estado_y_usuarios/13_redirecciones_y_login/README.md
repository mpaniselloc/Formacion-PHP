# NF1 · Parte 13 — Redirecciones, PRG y login

En la Parte 12 apareció dos veces el mismo problema:
- el `?reiniciar=1` que se quedaba en la URL, y cada F5 volvía a reiniciar;
- el F5 después de **añadir** un entreno, que lo añadía **otra vez**.

Los dos se arreglan **redirigiendo**. En esta parte:
- **13-A:** redirecciones, el patrón **PRG** (*Post → Redirect → Get*) y los **mensajes flash**.
- **13-B:** un **login** de verdad: contraseñas cifradas, páginas protegidas y cerrar sesión.
- **13-C:** lo que pide la práctica y faltaba: **caducidad** de la sesión, **comentarios** de servidor y **mecanismos de autenticación**.

---

# 13-A · Redirecciones, PRG y mensajes flash

## 1. Redirigir: `header("Location: ...")`

Una redirección es decirle al navegador: **"esta página no; ve a esta otra"**.

```php
header("Location: entrenos.php");
exit;
```

Qué pasa por dentro:

1. PHP responde con el código **`302 Found`** y una cabecera `Location: entrenos.php`, **sin contenido**.
2. El navegador lee la cabecera y hace **él solo** una petición **GET** nueva a `entrenos.php`.
3. En la barra de direcciones queda la URL nueva.

Lo he comprobado con `curl -i` (que muestra las cabeceras):

```
HTTP/1.1 302 Found
Location: p.php
```

**Tres reglas:**

| Regla | Por qué |
|---|---|
| **Antes de cualquier salida** (`echo`, HTML, espacios) | `header()` envía una **cabecera**, y las cabeceras salen antes que el contenido. Igual que `session_start()`. |
| **Siempre `exit;` detrás** | `header()` **no para** el script: sin `exit`, PHP sigue ejecutando todo lo de debajo (guardar, borrar…). |
| Ruta relativa o absoluta | `"entrenos.php"`, `"../login.php"`, `"/formacion-php/.../login.php"`. |

> 📒 **Apunta:** `header("Location: pagina.php"); exit;` → el servidor responde **302** y el navegador va solo a `pagina.php` con **GET**. Siempre antes de cualquier salida y siempre con `exit`.

## 2. El problema de F5 después de un POST

F5 **repite la última petición**. Si la última fue un **POST** (enviar el formulario de añadir), F5 vuelve a enviar ese POST → el navegador pregunta *"¿Confirmar reenvío del formulario?"* → si aceptas, **se añade otra vez**.

```
Navegador                       Servidor
   │  POST entrenos.php (añadir)   │
   │ ────────────────────────────▶ │  añade a la lista
   │ ◀──────────────────────────── │  200 + la página
   │                               │
   │  F5 = repetir el POST         │
   │ ────────────────────────────▶ │  ¡añade OTRA VEZ!
```

## 3. La solución: el patrón PRG (Post → Redirect → Get)

Después de **procesar un POST con éxito**, en vez de pintar la página, **redirige**:

```
Navegador                       Servidor
   │  POST entrenos.php (añadir)   │
   │ ────────────────────────────▶ │  añade a la lista
   │ ◀──────────────────────────── │  302  Location: entrenos.php
   │  GET entrenos.php             │
   │ ────────────────────────────▶ │  solo pinta
   │ ◀──────────────────────────── │  200 + la página
   │                               │
   │  F5 = repetir el GET          │
   │ ────────────────────────────▶ │  solo pinta (no añade nada)
```

Ahora la **última petición es un GET**, y repetir un GET solo vuelve a pintar la página.

```php
if (empty($errores)) {
    $_SESSION["entrenos"][] = [ ... ];   // 1. P: procesar
    header("Location: entrenos.php");    // 2. R: redirigir
    exit;
}
// 3. G: el navegador vuelve con GET y se pinta la página normal
```

**¿Y si hay errores?** Entonces **no se redirige**: se pinta la página en esa misma petición, con los errores y los campos sticky. Si redirigieras, el GET nuevo empezaría con las variables vacías y **se perderían** los errores y lo escrito.

| Resultado del POST | Qué hacer |
|---|---|
| ✅ Todo bien (se ha guardado / borrado / vaciado algo) | **Redirigir** (PRG) |
| ❌ Errores de validación | **No redirigir**: pintar con errores y sticky |

> 📒 **Apunta:** **PRG** = después de un POST que **cambia algo**, `header("Location: ...")` + `exit`. Así F5 repite un GET inofensivo. Si hay errores, no se redirige (se perderían).

## 4. Mensajes flash: "Ejercicio añadido ✔"

Con PRG aparece un problema nuevo: quieres mostrar *"Ejercicio añadido"*, pero la página la pinta la **petición siguiente** (el GET), y las variables de PHP **no sobreviven** de una petición a otra.

La solución: guardar el mensaje **en la sesión**, mostrarlo **una sola vez** y borrarlo. A esto se le llama **mensaje flash** (aparece y desaparece).

```php
// En el POST, antes de redirigir:
$_SESSION["flash"] = "Ejercicio añadido";
header("Location: entrenos.php");
exit;
```

```php
// Arriba del todo, en cada carga (después de procesar):
$flash = $_SESSION["flash"] ?? "";   // lo leemos (o "" si no hay)
unset($_SESSION["flash"]);           // y lo borramos: solo se ve UNA vez
```

```php
<!-- En el HTML -->
<?php if ($flash !== ""): ?>
    <p class="ok"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>
```

Lo he comprobado: POST → 302 → el GET muestra `flash=[Añadido]` → recargando otra vez, `flash=[]`.

> 📒 **Apunta:** mensaje flash = `$_SESSION["flash"] = "..."` antes de redirigir · en la página: `$flash = $_SESSION["flash"] ?? ""; unset($_SESSION["flash"]);` · se muestra **una sola vez**.

## 5. ¿Cuándo se usa una redirección?

| Situación | Ejemplo |
|---|---|
| Después de un POST que cambia algo (PRG) | Añadir, borrar, vaciar, confirmar un alta |
| Después de una acción por GET | `?reiniciar=1`, `?cancelar=1`, `?logout=1` |
| Página protegida sin permiso | No has iniciado sesión → `login.php` (13-B) |
| Después de iniciar o cerrar sesión | Login correcto → `zona_socio.php` (13-B) |

## Resumen 13-A

| Quiero… | Código |
|---|---|
| Mandar al navegador a otra página | `header("Location: pagina.php"); exit;` |
| Que F5 no repita un POST | Tras procesar con éxito: redirigir (PRG) |
| Que no se pierdan los errores | Con errores, **no** redirigir |
| Un mensaje tras redirigir | `$_SESSION["flash"] = "...";` y en la página leer + `unset` |

## ✏️ Ejercicios 13-A

### Ejercicio 1 · `ejercicio1_entrenos_prg/entrenos.php` (el registro de entrenos, con PRG)

Partimos del **ejercicio 2 de la Parte 12** (ya está copiado en la carpeta, sin los comentarios de experimentos). Hay que:

1. **PRG en las tres acciones** que cambian algo:
   - **Añadir** (solo si no hay errores) → redirigir a `entrenos.php`.
   - **Borrar** → redirigir.
   - **Vaciar** → redirigir.
   - Con errores al añadir → **no** redirigir (errores + sticky como antes).
2. **Mensajes flash**, en verde, encima del formulario:
   - *"Sentadilla añadida a la lista"* (con el nombre del ejercicio).
   - *"Ejercicio borrado"*.
   - *"Lista vaciada"*.
   - Si el índice a borrar no existe: *"Ese ejercicio no existe"* (en rojo… o en el mismo estilo, como prefieras).
3. Ya no hace falta vaciar las variables del formulario después de añadir: **¿por qué?**

**Experimentos:**
- a) Añade un ejercicio y pulsa **F5**. ¿Pregunta algo el navegador? ¿Se duplica?
- b) Añade un ejercicio y recarga dos veces. ¿Cuántas veces sale el mensaje flash?
- c) Envía el formulario con un error y pulsa F5. ¿Qué pasa ahora? ¿Por qué?
- d) Quita el `exit;` después del `header()` de añadir y pon justo debajo `$_SESSION["entrenos"][] = ["ejercicio" => "remo", "series" => 1, "reps" => 1, "peso" => 0];`. Añade un ejercicio. ¿Qué ha pasado?
- e) Abre F12 → *Red* (Network), marca *Conservar registro* y añade un ejercicio. ¿Cuántas peticiones ves? ¿Con qué códigos y métodos?

**Preguntas:**
- ¿Qué es el patrón PRG y qué problema resuelve?
- ¿Por qué cuando hay errores no se redirige?
- ¿Por qué el mensaje flash se guarda en la sesión y no en una variable normal?
- ¿Por qué hay que poner `exit;` después de `header("Location: ...")`?

### ✅ Conclusiones del ejercicio 1

**Probado** (siguiendo la redirección como hace el navegador):

| Acción | Respuesta | Mensaje en el GET |
|---|---|---|
| Añadir bien | `302` → `entrenos.php` | *Sentadilla añadida a la lista* |
| Recargar (F5) | `200` | (ninguno: ya se borró) |
| Añadir con series = 15 | `200` (sin redirigir) | error en rojo + sticky |
| Borrar uno | `302` | *Ejercicio borrado* |
| Borrar índice 99 | `302` | *Ese ejercicio no existe* |
| Vaciar | `302` | *Lista vaciada* |

**Lo que salió en los experimentos:**
- F5 tras añadir ya **no pregunta ni duplica**: la última petición es un GET.
- El flash sale **una sola vez**.
- F5 tras un **error** sí pregunta "¿Confirmar reenvío?", pero no pasa nada: ese POST no guardó nada.
- **Sin `exit`**, el código de debajo del `header()` **se ejecuta** (se añadió un "remo" que nadie pidió).
- En F12 → Red se ven **dos peticiones**: `POST 302` y `GET 200`.

**Respuesta a "¿por qué ya no hay que vaciar las variables tras añadir?":** después del `exit` la petición se acaba; la página la pinta el GET siguiente, donde las variables **empiezan vacías** otra vez.

> 📒 **Apunta:** cada petición empieza de cero: las variables normales **mueren al acabar la petición**. Entre peticiones solo sobrevive la sesión (y lo que envía el navegador).

### 🧭 El ejercicio 1, explicado paso a paso

**Qué cambia respecto a la Parte 12:** nada del HTML de la tabla ni de la validación. Solo **el final de cada acción**: en vez de dejar que se pinte la página, se guarda un mensaje y se redirige.

**Paso 1 · PRG al añadir.** Dentro del `if (empty($errores))`, después de añadir a la lista:

```php
if (empty($errores)) {
    $_SESSION["entrenos"][] = [ ... ];                                // P: procesar
    $_SESSION["flash"] = ucfirst($ejercicio) . " añadida a la lista";  // mensaje para el GET
    header("Location: entrenos.php");                                  // R: redirigir
    exit;
}
// Con errores no se entra en el if: no hay redirección y se pinta con errores + sticky
```

Las 4 líneas que vaciaban `$ejercicio`, `$series`… **sobran**: el GET siguiente empieza con todo vacío.

**Paso 2 · PRG al borrar y al vaciar.**

```php
} elseif ($accion === "borrar") {
    $indice = $_POST["indice"] ?? "";
    if (isset($_SESSION["entrenos"][$indice])) {
        unset($_SESSION["entrenos"][$indice]);
        $_SESSION["flash"] = "Ejercicio borrado";
    } else {
        $_SESSION["flash"] = "Ese ejercicio no existe";
    }
    header("Location: entrenos.php");     // FUERA del if: redirige en los dos casos
    exit;

} elseif ($accion === "vaciar") {
    $_SESSION["entrenos"] = [];
    $_SESSION["flash"] = "Lista vaciada";
    header("Location: entrenos.php");
    exit;
}
```

**Paso 3 · Leer el flash (una vez).** **Después** de todo el bloque del POST y antes del `?>`:

```php
$flash = $_SESSION["flash"] ?? "";   // copiar a una variable normal
unset($_SESSION["flash"]);           // y borrarlo de la sesión
```

**Paso 4 · Mostrarlo.** Debajo del `<h1>`, y la clase `.ok { color: green; }` en el `<style>`:

```php
<?php if ($flash !== ""): ?>
    <p class="ok"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>
```

**Recorrido completo al añadir un ejercicio:**

| # | Petición | Qué hace el servidor | `$_SESSION["flash"]` después |
|---|---|---|---|
| 1 | `POST` (añadir) | valida, añade, guarda el flash, `302` + `exit` | `"Sentadilla añadida…"` |
| 2 | `GET` (automático) | lee el flash, `unset`, pinta la página con el mensaje | (no existe) |
| 3 | `GET` (F5) | no hay flash, pinta la página sin mensaje | (no existe) |

> 📒 **Apunta:** cada acción que cambia datos termina igual: **cambiar → `$_SESSION["flash"] = "..."` → `header("Location: ...")` → `exit`**. Y arriba de la página: **leer flash → `unset`**.

---

# 13-B · Login y logout con sesiones

Un **login** es la aplicación más típica de las sesiones. La idea es la de la **pulsera del gimnasio**:

1. En recepción enseñas tu DNI y tu contraseña (**formulario de login**).
2. Si es correcto, te dan una **pulsera** (`$_SESSION["usuario"] = "ana"`).
3. En cada sala (**página protegida**) el monitor mira si llevas pulsera. Si no → *"pasa por recepción"* (**redirigir a `login.php`**).
4. Al irte, devuelves la pulsera (**logout**).

## 6. Contraseñas: nunca en texto plano

Las contraseñas **nunca** se guardan tal cual (`"gym1234"`). Si alguien roba la lista de usuarios (o la base de datos en NF3), tendría todas las contraseñas. Se guarda un **hash**: una "huella" de la contraseña de la que **no se puede sacar la original**.

```php
$hash = password_hash("gym1234", PASSWORD_DEFAULT);
// $2y$10$TNI5rUycgA600fconhibz.boxS2XjNd9Z5SwtdzGk86reHQK0cwke   (60 caracteres)
```

- `$2y$` = el algoritmo (bcrypt) · `10$` = el "coste" (lo lento que es a propósito) · el resto = la **sal** (aleatoria) + el hash.
- **Cada vez sale un hash distinto** para la misma contraseña (por la sal aleatoria). Lo he comprobado: dos `password_hash("gym1234")` seguidos dan dos textos diferentes.

¿Y cómo se comprueba si la contraseña que escribe el usuario es la buena? **No** se vuelve a hacer el hash y se compara (saldría distinto). Se usa:

```php
password_verify("gym1234", $hash);   // true
password_verify("otra",    $hash);   // false
```

> 📒 **Apunta:** guardar → `password_hash($pass, PASSWORD_DEFAULT)` · comprobar → `password_verify($escrita, $hashGuardado)`. Nunca guardar ni comparar contraseñas en texto plano. Nunca `==` entre hashes.

⚠️ **Trampa al copiar un hash en el código: usa comillas SIMPLES.** Dentro de comillas dobles, PHP busca variables: en `"$2y$10$TNI5rUyc…"` lee `$TNI5rUycgA600fconhibz` como una variable (que no existe), la cambia por nada y el hash queda roto. Lo he probado:

| Comillas | Resultado | Longitud | `password_verify` |
|---|---|---|---|
| `"$2y$10$TNI5…"` (dobles) | `$2y$10.boxS2X…` + *Warning: Undefined variable* | 38 | `false` |
| `'$2y$10$TNI5…'` (simples) | igual que el original | 60 | `true` |

> 📒 **Apunta:** comillas **dobles** → PHP sustituye las `$variables` · comillas **simples** → el texto va **tal cual**. Para hashes (y cualquier texto con `$`), comillas simples.

## 7. El login, paso a paso

```php
session_start();
require_once "usuarios.php";     // $usuarios = ["ana" => ["nombre" => "...", "hash" => "..."], ...]

$usuario = trim($_POST["usuario"] ?? "");
$password = $_POST["password"] ?? "";            // la contraseña NO se trim-ea

// ¿Existe el usuario Y la contraseña coincide con su hash?
if (isset($usuarios[$usuario]) && password_verify($password, $usuarios[$usuario]["hash"])) {
    session_regenerate_id(true);                 // ¡nuevo identificador! (sección 9)
    $_SESSION["usuario"] = $usuario;             // la "pulsera"
    $_SESSION["nombre"]  = $usuarios[$usuario]["nombre"];
    header("Location: zona_socio.php");          // PRG
    exit;
} else {
    $error = "Usuario o contraseña incorrectos";
}
```

- El mensaje de error es **el mismo** si falla el usuario o la contraseña. Si dijeras *"ese usuario no existe"*, un atacante sabría qué usuarios son reales.
- El campo usuario puede ser **sticky**; la contraseña **nunca** (no se devuelve en el `value`).
- Si ya está conectado y entra en `login.php` → redirigirlo a la zona privada.

> 📒 **Apunta:** login correcto = `isset($usuarios[$u]) && password_verify(...)` → `session_regenerate_id(true)` → guardar el usuario en `$_SESSION` → redirigir. Error **genérico**.

## 8. Proteger una página

Cada página privada empieza comprobando la "pulsera". Para no repetirlo en cada archivo, se pone en un archivo aparte y se incluye **lo primero**:

```php
// proteger.php
<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;                          // ¡imprescindible! Sin exit, la página privada se ejecutaría igual
}
```

```php
// zona_socio.php
<?php
require_once "proteger.php";       // si no hay login, aquí se acaba
// ... a partir de aquí, seguro que hay alguien conectado
```

> 📒 **Apunta:** página protegida = `require_once "proteger.php";` en la **primera línea**. Dentro: `if (!isset($_SESSION["usuario"])) { header("Location: login.php"); exit; }`.

## 9. `session_regenerate_id(true)`: cambiar el identificador al entrar

**El ataque (fijación de sesión):** el identificador de sesión es lo único que identifica al usuario. Si un atacante consigue que la víctima use **un identificador que él conoce** (por ejemplo, haciendo que su navegador tenga la cookie `PHPSESSID=atacante123`), cuando la víctima haga login, **esa sesión pasa a estar conectada**… y el atacante, con la misma cookie, entra como ella.

Lo he probado en este XAMPP (que acepta identificadores inventados: `session.use_strict_mode = 0`):

| Paso | Cookie | Resultado |
|---|---|---|
| El atacante inventa un id | `PHPSESSID=atacante123` | `id=atacante123 usuario=-` |
| La víctima hace login **sin regenerar** | `atacante123` | `usuario=ana` |
| El atacante entra con su cookie | `atacante123` | `usuario=ana` 😱 |
| La víctima hace login **con** `session_regenerate_id(true)` | `atacante999` → el servidor manda `Set-Cookie: PHPSESSID=5nqin26…` | `usuario=ana` con id **nuevo** |
| El atacante entra con su cookie | `atacante999` | `usuario=-` ✅ |

`session_regenerate_id(true)` le da a la sesión un **identificador nuevo** (y el `true` borra el archivo del viejo). Los datos de `$_SESSION` se conservan.

> 📒 **Apunta:** justo **al hacer login** (cuando cambian los permisos): `session_regenerate_id(true);`. Así el identificador de antes del login no sirve para nada.

## 10. Logout: cerrar la sesión del todo

Aquí **sí** se quiere borrar **toda** la sesión:

```php
// logout.php
<?php
session_start();                                       // para poder destruirla, hay que abrirla
$_SESSION = [];                                        // 1. vaciar los datos
setcookie(session_name(), "", time() - 3600, "/");     // 2. borrar la cookie del navegador
session_destroy();                                     // 3. borrar el archivo del servidor
header("Location: login.php?salir=1");                 // 4. redirigir (con un aviso)
exit;
```

- `session_name()` es `"PHPSESSID"`. Una cookie con fecha **en el pasado** hace que el navegador la borre. Lo he comprobado: la respuesta lleva `Set-Cookie: PHPSESSID=deleted; expires=Thu, 01 Jan 1970…`.
- No se puede usar un mensaje flash en la sesión (¡la acabamos de destruir!). Por eso el aviso va en la URL: `login.php?salir=1` → *"Has cerrado sesión"*. Aquí no pasa nada si F5 lo repite: solo muestra un texto.

| Quiero… | Uso |
|---|---|
| Borrar un dato | `unset($_SESSION["x"])` |
| Terminar un proceso (alta, carrito) | `unset($_SESSION["alta"])` |
| **Cerrar sesión** | `$_SESSION = []` + borrar cookie + `session_destroy()` |

> 📒 **Apunta:** logout = `session_start()` → `$_SESSION = []` → `setcookie(session_name(), "", time() - 3600, "/")` → `session_destroy()` → redirigir.

## Resumen 13-B

| Quiero… | Código |
|---|---|
| Guardar una contraseña | `password_hash($pass, PASSWORD_DEFAULT)` |
| Comprobarla | `password_verify($escrita, $hash)` |
| Iniciar sesión | `session_regenerate_id(true)` + `$_SESSION["usuario"] = ...` + redirigir |
| Proteger una página | `require_once "proteger.php";` en la primera línea |
| Saber si hay alguien conectado | `isset($_SESSION["usuario"])` |
| Cerrar sesión | `$_SESSION = []` + `setcookie(...)` + `session_destroy()` + redirigir |

## ✏️ Ejercicios 13-B

### Ejercicio 2 · `ejercicio2_login/` (zona de socios del gimnasio)

Archivos: `crear_hash.php`, `usuarios.php`, `login.php`, `proteger.php`, `zona_socio.php`, `logout.php`.

1. **`crear_hash.php`**: una herramienta para ti. Muestra el hash de una contraseña escrita en el código (`password_hash("gym1234", PASSWORD_DEFAULT)`). Recarga: ¿cambia?
2. **`usuarios.php`**: solo PHP, sin HTML. Un array `$usuarios` con dos socios, la clave es el nombre de usuario:

   | usuario | nombre | contraseña (para probar) |
   |---|---|---|
   | `ana` | Ana López | `gym1234` |
   | `pepe` | Pepe Ruiz | `pesas99` |

   Cada uno con `"nombre"` y `"hash"` (el que te dé `crear_hash.php`). **La contraseña en claro no aparece en el archivo.**
3. **`login.php`**:
   - Si ya hay alguien conectado → redirigir a `zona_socio.php`.
   - Formulario: usuario (sticky) y contraseña (`type="password"`, **sin** sticky).
   - Campos vacíos → *"Escribe tu usuario y tu contraseña"*.
   - Usuario o contraseña mal → *"Usuario o contraseña incorrectos"* (el mismo mensaje en los dos casos).
   - Bien → `session_regenerate_id(true)`, guardar `usuario` y `nombre` en la sesión, redirigir a `zona_socio.php`.
   - Si llega `?salir=1` → *"Has cerrado sesión"*.
4. **`proteger.php`**: sin login → redirige a `login.php` y `exit`.
5. **`zona_socio.php`**: protegida. *"¡Hola, Ana López!"*, *"Tu usuario: ana"* y un enlace *"Cerrar sesión"* (`logout.php`).
6. **`logout.php`**: cierra la sesión del todo (los 4 pasos) y redirige a `login.php?salir=1`.

**Experimentos:**
- a) Sin haber hecho login, escribe a mano la URL de `zona_socio.php`. ¿Qué pasa?
- b) Haz login y mira la cookie `PHPSESSID` en F12 **antes y después** de entrar. ¿Es la misma? ¿Por qué?
- c) Quita el `exit;` de `proteger.php` y entra sin login en `zona_socio.php`. ¿Qué ves? (Pista: F12 → Red, mira la respuesta del 302).
- d) Haz login, cierra sesión y pulsa el botón **Atrás** del navegador hasta volver a la zona de socio. ¿Se ve? Recarga. ¿Y ahora?
- e) Abre `C:\xampp\tmp\sess_...` de tu sesión conectada. ¿Hay alguna contraseña? ¿Qué hay?
- f) Escribe `pepe` con la contraseña de Ana. ¿Qué mensaje sale? ¿Y con un usuario que no existe?

**Preguntas:**
- ¿Por qué se guarda el hash y no la contraseña? ¿Por qué no se puede comparar con `==`?
- ¿Por qué el mensaje de error es el mismo si falla el usuario o la contraseña?
- ¿Para qué sirve `session_regenerate_id(true)` y por qué justo en el login?
- ¿Por qué en el logout sí se usa `session_destroy()`, y en el alta (Parte 12) no?

### ✅ Conclusiones del ejercicio 2

**Probado** (con `ana` / `gym1234` y `pepe` / `pesas99`):

| Prueba | Resultado |
|---|---|
| `zona_socio.php` sin login | `302` → `login.php` |
| Campos vacíos / contraseña mala / usuario inexistente | *Escribe tu usuario…* / *Usuario o contraseña incorrectos* (el mismo en los dos últimos) |
| Login correcto | `302` → `zona_socio.php`, con **dos** `Set-Cookie` (el id viejo y el **nuevo** de `session_regenerate_id`) |
| `login.php` estando conectado | `302` → `zona_socio.php` |
| Usuario `"><b>x` en el formulario | sale escapado (`&quot;&gt;…`) gracias a `htmlspecialchars` |
| Logout | `302` → `login.php?salir=1`, `Set-Cookie: PHPSESSID=deleted; expires=…1970`, y el archivo `sess_…` **desaparece** |
| Zona de socio después del logout (incluso con la cookie vieja) | `302` → `login.php` |

**Lo que salió en los experimentos:**
- La cookie `PHPSESSID` **cambia** al hacer login, y el archivo del id viejo se borra.
- **Sin `exit` en `proteger.php`**, el 302 lleva **dentro** la página privada (aquí con *Warnings* de `nombre` y `usuario`): con datos de verdad, se filtrarían.
- En el archivo de sesión solo hay `usuario|s:3:"ana";nombre|s:10:"Ana López";`: **ninguna contraseña**.
- Atrás tras el logout puede enseñar una copia guardada; al recargar, al login.

**Errores típicos que aparecieron:**
- Pegar el hash con **comillas dobles**: PHP lee `$TNI5…` como variable y rompe el hash → **comillas simples**.
- Copiar el hash de **otra contraseña** (`gym1234` dos veces, `pesas90` en vez de `pesas99`): mirando el hash no se nota; solo `password_verify` lo dice.
- **`$usuario[$usuario]`** en vez de **`$usuarios[$usuario]`**: la lista (plural) vs. lo escrito (singular).
- Nombres mal escritos que **no dan error de sintaxis** pero no funcionan: `"REQUEST METHOD"` (sin `_`), `sesion_regenerate_id`, `$SESION` / `$SESSION` (sin `_`), `$_SESSION["usuarios"]`, `zona_socios.php` (404).

> 📒 **Apunta:** superglobales = `$_` + MAYÚSCULAS (`$_POST`, `$_SESSION`, `$_SERVER["REQUEST_METHOD"]`). Funciones de sesión = `session_…` con dos S. Si algo "no hace nada", busca un *Warning* en la página.

### 🧭 El ejercicio 2, explicado paso a paso

**El mapa de la zona de socios:**

```
login.php  ──(login OK + regenerate_id)──▶  zona_socio.php
    ▲                                          │ require_once "proteger.php"
    │                                          │   (sin "pulsera" → login.php)
    └──── login.php?salir=1 ◀── logout.php ◀───┘  "Cerrar sesión"
```

**Paso 1 · Los hashes (`crear_hash.php`) y la lista de socios (`usuarios.php`).** `crear_hash.php` es una herramienta para ti: imprime `password_hash("gym1234", PASSWORD_DEFAULT)`. Copias el resultado en `usuarios.php`, **con comillas simples**:

```php
<?php
$usuarios = [
    "ana"  => ["nombre" => "Ana López", "hash" => '$2y$10$YunIe89fb...'],
    "pepe" => ["nombre" => "Pepe Ruiz", "hash" => '$2y$10$...'],
];
```

La clave del array (`"ana"`) es el nombre de usuario: así se busca directamente con `$usuarios[$usuario]`. La contraseña en claro **no aparece**.

**Paso 2 · `login.php` (PHP).**

```php
<?php
session_start();
require_once "usuarios.php";

// Si ya está conectado, no tiene sentido ver el login
if (isset($_SESSION["usuario"])) {
    header("Location: zona_socio.php");
    exit;
}

$usuario = "";
$error = "";
$aviso = isset($_GET["salir"]) ? "Has cerrado la sesión" : "";   // viene del logout

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario  = trim($_POST["usuario"] ?? "");
    $password = $_POST["password"] ?? "";          // sin trim

    if ($usuario === "" || $password === "") {
        $error = "Escribe tu usuario y tu contraseña";
    } elseif (isset($usuarios[$usuario]) && password_verify($password, $usuarios[$usuario]["hash"])) {
        session_regenerate_id(true);               // id nuevo al entrar
        $_SESSION["usuario"] = $usuario;           // la "pulsera"
        $_SESSION["nombre"]  = $usuarios[$usuario]["nombre"];
        header("Location: zona_socio.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos";   // mismo mensaje para los dos fallos
    }
}
```

- `isset(...) && password_verify(...)`: si el usuario no existe, el `&&` se para y no busca el `["hash"]` de alguien que no existe.
- El `if` de fuera (POST) evita que, al abrir la página (GET), salga *"Escribe tu usuario…"* sin haber enviado nada.

**Paso 3 · `login.php` (HTML).** Aviso en verde y error en rojo (solo si no están vacíos), y el formulario:

```php
<form method="post">
    <label for="usuario">Usuario</label>
    <input type="text" name="usuario" id="usuario" value="<?= htmlspecialchars($usuario) ?>">  <!-- sticky -->
    <label for="password">Contraseña</label>
    <input type="password" name="password" id="password">                                    <!-- SIN value -->
    <button type="submit">Entrar</button>
</form>
```

**Paso 4 · `proteger.php`.** El "monitor que mira la pulsera":

```php
<?php
session_start();
if (!isset($_SESSION["usuario"])) {     // nadie conectado
    header("Location: login.php");
    exit;                               // termina el script ENTERO (también la página que lo incluye)
}
```

**Paso 5 · `zona_socio.php`.** Primera línea, `require_once "proteger.php";` (y **no** otro `session_start()`, ya lo hace `proteger.php`). Debajo, el HTML con `htmlspecialchars($_SESSION["nombre"])`, `$_SESSION["usuario"]` y el enlace a `logout.php`.

**Paso 6 · `logout.php`.**

```php
<?php
session_start();                                      // abrirla para poder destruirla
$_SESSION = [];                                       // 1. datos
setcookie(session_name(), "", time() - 3600, "/");    // 2. cookie (fecha pasada = borrar)
session_destroy();                                    // 3. archivo del servidor
header("Location: login.php?salir=1");                // 4. al login con aviso (no hay sesión para un flash)
exit;
```

**Recorrido completo de un socio:**

| # | Acción | Sesión después | Cookie | Se ve |
|---|---|---|---|---|
| 1 | Abre `login.php` | vacía | `PHPSESSID=A` | formulario |
| 2 | Entra con `ana` / `gym1234` | `usuario=ana`, `nombre=Ana López` | **`PHPSESSID=B`** (nuevo) | zona de socio |
| 3 | Abre `login.php` otra vez | igual | `B` | redirige a la zona |
| 4 | Pulsa *Cerrar sesión* | **destruida** (`sess_B` borrado) | **borrada** | login con *Has cerrado la sesión* |
| 5 | Escribe la URL de la zona | (sesión nueva vacía) | `C` | redirige al login |

> 📒 **Apunta:** login = **verificar** (`isset && password_verify`) → **regenerar** el id → **guardar** la pulsera en `$_SESSION` → **redirigir**. Página privada = `require_once "proteger.php"` lo primero. Logout = datos + cookie + archivo + redirigir.

---

---

# 13-C · Lo que pide la práctica y faltaba: caducidad, comentarios y mecanismos de autenticación

La práctica de NF1 pide tres cosas que no habíamos visto. Aquí están, con un ejercicio **ya resuelto** en `ejercicio3_caducidad/` para que lo leas, lo pruebes y lo entiendas (usa los mismos socios del ejercicio 2: `ana` / `gym1234`, `pepe` / `pesas99`).

## 11. La sesión caduca a los 30 minutos

"La sesión caducará a los 30 minutos **de haber iniciado sesión**": no importa si el usuario está activo o no; a los 30 minutos del login, fuera.

**La idea:** al hacer login se guarda **el momento** en la sesión, y en cada página privada se mira cuánto tiempo ha pasado.

```php
// Al hacer login:
$_SESSION["inicio"] = time();      // time() = segundos desde el 1-1-1970 (p. ej. 1797000000)

// En cada página privada:
if (time() - $_SESSION["inicio"] > 1800) {     // 30 * 60 = 1800 segundos
    // cerrar la sesión (como en el logout) y avisar
    header("Location: login.php?caducada=1");
    exit;
}
```

- `time()` devuelve un **número de segundos**. Restar dos `time()` da los segundos que han pasado entre ellos.
- Para enseñar la hora de inicio: `date("H:i", $_SESSION["inicio"])` → `17:38`. El segundo parámetro de `date()` es **qué momento** formatear (sin él, usa "ahora").

**¿Y `session.gc_maxlifetime`?** Es la opción de PHP que borra los archivos de sesión **viejos sin usar** (en XAMPP, 1440 s = 24 min). Pero no es fiable para esto: el borrado se hace "de vez en cuando" (por probabilidad), cuenta desde el **último uso** (no desde el login) y no avisa al usuario. Por eso la caducidad se programa **a mano** con `time()`.

Lo he probado con una copia en la que la duración era de 3 segundos: recién entrado → *"caduca en 1 minutos"*; a los 5 segundos → `302` a `login.php?caducada=1` y `Set-Cookie: PHPSESSID=deleted`.

> 📒 **Apunta:** caducidad = al hacer login `$_SESSION["inicio"] = time();` · en cada página privada `if (time() - $_SESSION["inicio"] > 1800)` → cerrar sesión + redirigir. `gc_maxlifetime` no sirve para esto (no es exacto y cuenta desde el último uso).

## 12. Comentarios de servidor y de cliente

La práctica pide marcar con comentarios **qué parte se ejecuta en el servidor** y describir el proceso, y que esos comentarios **no se vean desde el cliente**.

| Comentario | Dónde | ¿Llega al navegador? |
|---|---|---|
| `// ...` · `# ...` · `/* ... */` | **Dentro** de `<?php ... ?>` | ❌ **No**: PHP los ignora y no los envía |
| `<!-- ... -->` | En el HTML | ✅ **Sí**: se ve con **Ctrl+U** (ver código fuente) |

Lo he comprobado: en el HTML que recibe el navegador de `login.php` **no aparece** ninguno de los comentarios `// [SERVIDOR]`, y **sí** aparece el `<!-- [CLIENTE] ... -->`.

Un comentario de servidor dentro del HTML se escribe así:

```php
<?php /* [SERVIDOR] date() convierte los segundos en una hora. No llega al navegador. */ ?>
```

⚠️ **Nunca** escribas `?>` dentro de un comentario `//`: PHP lo toma como el **final** del bloque PHP, aunque esté comentado, y lo que sigue sale como texto en la página. Lo he probado: `// uno ?> dos` muestra **dos** en la página. Dentro de `/* */` en cambio no pasa (ahí `?>` se ignora).

**Qué describir en cada página** (lo que pide la práctica):
- Qué **pide** el navegador (GET al entrar, POST al enviar el formulario).
- Qué **hace** el servidor (validar, comprobar la sesión, guardar…).
- Qué **responde** (el HTML de la página, o un `302` a otra página).

En `ejercicio3_caducidad/` todos los archivos empiezan con un bloque `// [SERVIDOR]` que lo explica.

> 📒 **Apunta:** comentarios de servidor = `//` o `/* */` **dentro de PHP** → no se ven nunca. `<!-- -->` = HTML → se ven con Ctrl+U. Jamás `?>` dentro de un comentario `//`.

## 13. Mecanismos de autenticación (teoría)

**Autenticación** = comprobar **quién eres**. (**Autorización** = qué **puedes hacer** una vez dentro: por ejemplo, solo el admin gestiona libros.)

| Mecanismo | Cómo funciona | Dónde se guarda "quién eres" | Ventajas / inconvenientes |
|---|---|---|---|
| **Sesiones** (lo que hemos usado) | Tras el login, el servidor guarda los datos en `$_SESSION` y el navegador solo lleva la cookie `PHPSESSID` | **Servidor** (archivo `sess_…`) | ✔ Los datos no se pueden manipular · ✔ fácil en PHP · ✘ ocupa memoria/archivos en el servidor |
| **Cookies** solas | Se guarda en el navegador una cookie con el usuario (`setcookie("usuario", "ana")`) | **Cliente** | ✔ Duran aunque se cierre el navegador ("recordarme") · ✘ **el usuario las puede cambiar** con F12: nunca guardar ahí quién es sin protegerlo |
| **Autenticación HTTP** (*Basic* / *Digest*) | El **navegador** muestra su propia ventanita de usuario y contraseña y los envía en una cabecera en **cada** petición. En PHP: `$_SERVER["PHP_AUTH_USER"]` y `$_SERVER["PHP_AUTH_PW"]` | Cliente (se reenvía siempre) | ✔ Muy simple, sin formulario · ✘ Basic va solo codificado en base64 (necesita HTTPS) · ✘ no hay "cerrar sesión" real · ✘ no se puede diseñar la ventana |
| **Tokens** (por ejemplo **JWT**) | Tras el login, el servidor entrega un token firmado y el cliente lo envía en cada petición (`Authorization: Bearer …`) | Cliente, pero **firmado** (si se cambia, la firma no cuadra) | ✔ Ideal para **APIs** y apps móviles (NF4) · ✘ Más complejo; no se puede "anular" fácilmente antes de que caduque |
| **OAuth / inicio con Google, GitHub…** | Otro servicio comprueba quién eres y le dice a tu web "es Ana" | El proveedor externo | ✔ El usuario no crea otra contraseña · ✘ Dependes de un tercero |

Y para la **contraseña** en sí, en cualquiera de ellos: guardarla con `password_hash` y comprobarla con `password_verify`, y enviarla siempre por **HTTPS**.

**¿Por qué sesiones en este proyecto?** Porque es una web con formularios (no una API), PHP las trae de serie, los datos de quién eres se quedan en el servidor (no se pueden manipular) y permiten controlar la caducidad y el logout.

> 📒 **Apunta:** autenticación = quién eres · autorización = qué puedes hacer. Mecanismos: **sesiones** (datos en el servidor + cookie con el id), **cookies** (en el cliente, manipulables), **HTTP Basic/Digest** (ventana del navegador, cabecera en cada petición), **tokens/JWT** (firmados, para APIs), **OAuth** (un tercero te identifica).

## ✏️ Ejercicio 3 · `ejercicio3_caducidad/` (resuelto, para estudiar)

Es la zona de socios del ejercicio 2, con lo nuevo de la 13-C y **organizada en funciones** (otra cosa que pide la práctica: *"al menos una función, comentada"*).

| Archivo | Qué hace |
|---|---|
| `funciones_sesion.php` | `session_start()`, la constante `DURACION_SESION` y 4 funciones: `iniciarSesionUsuario()`, `comprobarSesion()`, `cerrarSesion()`, `minutosRestantes()` |
| `login.php` | Formulario y comprobación; avisos `?salir=1` y `?caducada=1` |
| `zona_socio.php` | `comprobarSesion()` en la primera línea; nombre, **hora de inicio** y minutos restantes |
| `logout.php` | `cerrarSesion()` y redirigir |

**Lo que tienes que hacer:**
1. Lee los 4 archivos (sobre todo `funciones_sesion.php`) y pruébalo: `http://localhost/formacion-php/NF1_fundamentos_php/RA4_estado_y_usuarios/13_redirecciones_y_login/ejercicio3_caducidad/login.php`.
2. Cambia `DURACION_SESION` a `20` (segundos), entra, espera y recarga la zona de socio. ¿Qué pasa? Después **déjalo en `30 * 60`**.
3. Abre la zona de socio con **Ctrl+U**. ¿Ves algún comentario `[SERVIDOR]`? ¿Y en `login.php`, el `[CLIENTE]`?

**Preguntas:**
- ¿Qué devuelve `time()`? ¿Por qué restar dos `time()` da los segundos que han pasado?
- ¿Por qué `comprobarSesion()` llama a `cerrarSesion()` en vez de solo redirigir?
- ¿Qué ventaja tiene tener `cerrarSesion()` en una función?
- ¿Qué diferencia hay entre autenticación y autorización? Nombra tres mecanismos de autenticación.

---

## 📌 Resumen de la Parte 13

| Tema | Lo esencial |
|---|---|
| Redirigir | `header("Location: ..."); exit;` → `302` + el navegador hace GET. Antes de cualquier salida. |
| PRG | Tras un POST que **cambia algo** → redirigir. Con errores, **no**. |
| Flash | `$_SESSION["flash"]` antes de redirigir · leer + `unset` en la página. |
| Contraseñas | `password_hash` para guardar · `password_verify` para comprobar · comillas simples. |
| Login | `isset($usuarios[$u]) && password_verify(...)` → `session_regenerate_id(true)` → `$_SESSION["usuario"]` → redirigir. Error genérico. |
| Proteger | `require_once "proteger.php"` en la primera línea; dentro, `!isset` → redirigir + `exit`. |
| Logout | `$_SESSION = []` + `setcookie(..., time() - 3600, "/")` + `session_destroy()` + redirigir. |
| Caducidad | Login: `$_SESSION["inicio"] = time();` · páginas: `if (time() - $_SESSION["inicio"] > 1800)` → cerrar + redirigir. |
| Comentarios | `//` y `/* */` dentro de PHP no llegan al navegador; `<!-- -->` sí (Ctrl+U). Nunca `?>` dentro de `//`. |
| Autenticación | Sesiones · cookies · HTTP Basic/Digest · tokens (JWT) · OAuth. Autenticación = quién eres; autorización = qué puedes hacer. |
