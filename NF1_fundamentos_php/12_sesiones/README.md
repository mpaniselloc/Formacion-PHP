# NF1 · Parte 12 — Sesiones

En la Parte 11 lo viste en directo: **PHP no tiene memoria entre peticiones**. Para que los datos del paso 1 llegaran al paso 3 los llevábamos **en el formulario** (`hidden`), arriba y abajo en cada envío… visibles con F12, manipulables, y perdidos si el usuario cerraba la pestaña.

Una **sesión** es la solución profesional: los datos se guardan **en el servidor**, y PHP los recupera en cada petición de **ese mismo usuario**.

- **12-A:** qué es una sesión, cómo se usa `$_SESSION`, y cómo se borra.
- **12-B:** guardar listas en la sesión, y rehacer el asistente de la Parte 11 con sesiones.

---

# 12-A · Qué es una sesión y cómo se usa

## 1. La idea: una "taquilla" para cada usuario en el servidor

Piensa en las taquillas de un gimnasio:

- Cuando llegas por primera vez, te dan **una llave con un número** (por ejemplo, la 42).
- Tus cosas se quedan **en la taquilla 42**, dentro del gimnasio. Tú solo te llevas la llave.
- Cada vez que vuelves, enseñas la llave, y te abren **tu** taquilla. Nadie más ve lo que hay dentro.

Con las sesiones pasa exactamente eso:

| Gimnasio | Sesión en PHP |
|---|---|
| La taquilla (con tus cosas) | Un **archivo en el servidor** con los datos del usuario (en XAMPP, en `C:\xampp\tmp\sess_...`) |
| La llave con el número | Una **cookie** en el navegador llamada `PHPSESSID`, con un identificador largo (`1lulu37j1st2cn4m866vv0fq85`) |
| Enseñar la llave al volver | El navegador **envía la cookie automáticamente** en cada petición |
| Abrir tu taquilla | `session_start()` busca el archivo de ese identificador y llena `$_SESSION` |

```
Navegador                                   Servidor (XAMPP)
─────────                                   ────────────────
1ª visita (sin cookie) ───────────────────► session_start(): no hay sesión → crea una nueva
                       ◄─── cookie PHPSESSID=abc123 ───   y el archivo C:\xampp\tmp\sess_abc123

2ª visita  ─── cookie PHPSESSID=abc123 ───► session_start(): abre sess_abc123
                                            → $_SESSION tiene lo que se guardó antes ✅
```

> 📒 **Apunta:** sesión = datos guardados **en el servidor**, uno por usuario. El navegador solo guarda una **cookie** (`PHPSESSID`) con el identificador, y la envía sola en cada petición. Con F12 se ve la cookie, pero **no** los datos.

## 2. `session_start()`: siempre lo primero

Para usar la sesión, **cada página** tiene que empezar con:

```php
<?php
session_start();
```

`session_start()` hace dos cosas:
- Si el navegador no trae cookie → **crea** una sesión nueva y le envía la cookie.
- Si la trae → **abre** la sesión de ese identificador y llena `$_SESSION` con sus datos.

**Regla de oro: antes de `session_start()` no puede salir NADA hacia el navegador.** Ni un `echo`, ni HTML, ni una línea en blanco antes del `<?php`.

¿Por qué? La cookie viaja en las **cabeceras** de la respuesta (un "sobre" que va **antes** del contenido de la página). Si ya se ha empezado a enviar la página, el sobre ya se ha cerrado y no se puede meter la cookie:

```
Warning: session_start(): Session cannot be started after headers have already been sent
```

⚠️ **Truco de XAMPP:** XAMPP tiene activado `output_buffering = 4096`: guarda los primeros 4096 caracteres antes de enviarlos. Por eso, en XAMPP, un pequeño `echo` antes de `session_start()` **a veces no da error**… pero en muchos servidores reales sí. **No te fíes:** `session_start()` siempre lo primero.

> 📒 **Apunta:** `session_start();` → primera línea de **cada** página que use la sesión, **antes de cualquier salida**. Error típico: *"headers already sent"*.

## 3. `$_SESSION`: un array que no se borra entre páginas

`$_SESSION` es un **array asociativo**, como `$_POST`, pero con una diferencia enorme: **lo que guardas en él, sigue ahí en la siguiente petición** (y en cualquier otra página que haga `session_start()`).

```php
<?php
session_start();

// Guardar
$_SESSION["nombre"] = "Marc";
$_SESSION["plan"] = "premium";

// Leer (en esta página o en cualquier otra, en otra petición)
echo $_SESSION["nombre"];                  // Marc

// Leer algo que quizá no existe todavía
echo $_SESSION["edad"] ?? "sin edad";      // sin edad (sin Warning)

// ¿Existe?
if (isset($_SESSION["nombre"])) { ... }
```

Ejemplo clásico: un **contador de visitas**.

```php
<?php
session_start();

// Si no existe todavía, empieza en 0; después suma 1
$_SESSION["visitas"] = ($_SESSION["visitas"] ?? 0) + 1;

echo "Has visitado esta página " . $_SESSION["visitas"] . " veces";
```

Cada vez que recargas: 1, 2, 3… Y si abres otro navegador (o una ventana de incógnito), empieza en 1: **es otro usuario**, con otra cookie y otra sesión.

> 📒 **Apunta:** `$_SESSION["clave"] = valor;` guarda · `$_SESSION["clave"] ?? valor_por_defecto` lee sin Warning · `isset($_SESSION["clave"])` comprueba. Cada usuario tiene **su propio** `$_SESSION`.

## 4. Borrar datos de la sesión

| Quiero… | Código |
|---|---|
| Borrar **un** dato | `unset($_SESSION["visitas"]);` |
| Vaciar **todos** los datos | `$_SESSION = [];` |
| Acabar la sesión entera (p. ej. al cerrar sesión) | `$_SESSION = [];` + `session_destroy();` |

- `unset` borra **una clave** del array (sirve con cualquier array, no solo con la sesión).
- `session_destroy()` borra el **archivo** de la sesión en el servidor. Ojo: **no** vacía `$_SESSION` en la página actual (por eso se hace `$_SESSION = []` antes).

> 📒 **Apunta:** `unset($_SESSION["x"])` → borra un dato. `$_SESSION = []; session_destroy();` → borra la sesión entera (lo usaremos en el *logout* de la Parte 13).

## 5. ¿Cuánto dura una sesión?

En XAMPP, por defecto:
- La **cookie** dura hasta que **cierras el navegador** (`session.cookie_lifetime = 0`).
- En el servidor, si el usuario no hace nada durante **24 minutos** (`session.gc_maxlifetime = 1440` segundos), la sesión puede borrarse.

Así que una sesión **no es para guardar datos para siempre** (para eso está la base de datos, en la NF3). Es para lo que dura una **visita**: el usuario conectado, un carrito, un formulario a medias…

## 6. ¿Es segura la sesión?

- Los **datos** están en el servidor: el usuario **no puede verlos ni cambiarlos** con F12 (a diferencia de los `hidden`). ✅
- Pero la **cookie** sí se ve. Si alguien **roba** esa cookie, podría hacerse pasar por ese usuario (*secuestro de sesión*). Por eso, al iniciar sesión (login), se cambia el identificador con `session_regenerate_id(true)` → lo verás en la Parte 13.

> 📒 **Apunta:** lo que hay en `$_SESSION` **no se puede manipular desde el navegador**: lo que guardaste validado, sigue validado. Lo único que viaja es el identificador (cookie `PHPSESSID`).

## Resumen 12-A

| Quiero… | Código |
|---|---|
| Usar la sesión | `session_start();` (lo primero de todo) |
| Guardar un dato | `$_SESSION["x"] = $valor;` |
| Leerlo | `$_SESSION["x"] ?? "por defecto"` |
| ¿Existe? | `isset($_SESSION["x"])` |
| Borrar un dato | `unset($_SESSION["x"]);` |
| Borrar la sesión | `$_SESSION = []; session_destroy();` |

## ✏️ Ejercicios 12-A

### Ejercicio 1 · `ejercicio1_contador/contador.php` + `otra_pagina.php`

1. **`contador.php`**:
   - Cuenta cuántas veces has visitado la página **en esta sesión**: *"Has visitado esta página 3 veces"*.
   - Guarda también la **hora de la primera visita** (`date("H:i:s")`), **solo la primera vez**: *"Tu primera visita fue a las 10:15:32"*.
   - Muestra el identificador de la sesión con `session_id()`: *"Tu sesión: 1lulu37j1st…"*.
   - Dos enlaces: *"Ir a otra página"* (`otra_pagina.php`) y *"Reiniciar contador"* (`contador.php?reiniciar=1`).
   - Si llega `?reiniciar=1` por **GET**: borra el contador y la hora con `unset` (y luego cuenta esta visita como la 1).
2. **`otra_pagina.php`**:
   - **No** suma visitas. Solo **lee** la sesión: *"En contador.php llevas 3 visitas"* (o *"Todavía no has visitado el contador"* si no existe).
   - Enlace *"Volver al contador"*.

**Experimentos:**
- a) Recarga `contador.php` varias veces. Abre la misma página en una **ventana de incógnito**. ¿Qué número sale? ¿Y el identificador?
- b) Abre F12 → *Aplicación* (o *Almacenamiento*) → *Cookies*. ¿Ves `PHPSESSID`? ¿Coincide con `session_id()`? Bórrala y recarga.
- c) Busca en `C:\xampp\tmp` el archivo `sess_` + tu identificador y ábrelo con el Bloc de notas. ¿Qué hay dentro?
- d) Comenta el `session_start()` de `contador.php` y recarga varias veces. ¿Qué pasa con el contador? ¿Y en `otra_pagina.php`?
- e) Pon `<?php echo str_repeat("x", 5000); ?>` **antes** del `session_start()`. ¿Qué error sale? ¿Por qué con un `echo "hola";` corto, en XAMPP, quizá no sale?
- f) Cierra **todo** el navegador y vuelve a abrir `contador.php`. ¿Qué pasa?

**Preguntas:**
- ¿Dónde se guardan los datos de la sesión? ¿Y qué guarda el navegador?
- ¿Por qué `session_start()` tiene que ir antes de cualquier salida?
- ¿Por qué en incógnito el contador empieza otra vez en 1?
- ¿Qué diferencia hay entre `unset($_SESSION["visitas"])` y `session_destroy()`?

### ✅ Conclusiones del ejercicio 1

**Cómo quedó:**
- `contador.php`: `session_start()` en la línea 2 → si llega `?reiniciar=1`, `unset` del contador y la hora + **`header("Location: contador.php"); exit;`** → sumar la visita (`isset` + `++`, o `?? 0` + 1) → guardar la hora **solo si no existe** (`if (!isset(...))`).
- `otra_pagina.php`: `session_start()` y **solo lee** `$_SESSION["visitas"]` (con `isset`), sin sumar.

**Lo que salió en los experimentos:**
| Prueba | Resultado |
|---|---|
| Ventana de incógnito | Contador en 1 y otro identificador: **otro usuario** |
| Cookie `PHPSESSID` (F12) | Mismo valor que `session_id()`. Si se borra → sesión nueva |
| `C:\xampp\tmp\sess_...` | `visitas\|i:3;primeraVisita\|s:8:"09:32:28";` → los datos están **en el servidor** |
| Sin `session_start()` | Siempre 1, `session_id()` vacío, y no se guarda nada |
| 5000 caracteres antes de `session_start()` | *Session cannot be started after headers have already been sent* (y en el `header()`: *Cannot modify header information*) |
| `echo "hola"` corto antes | En XAMPP **no** falla (`output_buffering = 4096`)… pero en otros servidores sí |
| Cerrar el navegador | Normalmente, sesión nueva (la cookie dura hasta cerrar el navegador) |

**Errores típicos que aparecieron:**
- *"Siempre se queda en 1"* después de reiniciar: la URL se quedaba con **`?reiniciar=1`**, y **cada F5 volvía a reiniciar**. Solución: redirigir con `header("Location: contador.php"); exit;` para limpiar la URL.
- `session_destroy()` para reiniciar el contador: borra **toda** la sesión (si hubiera un usuario conectado, lo desconectaría). Para un dato, `unset`.
- Un enlace sin texto (`<a href="..."></a>`): existe, pero no se ve ni se puede pulsar.
- Cambios perdidos: el editor tenía el archivo abierto con cambios sin guardar y, al guardar, sobrescribió los cambios hechos desde fuera.

> 📒 **Apunta:**
> - `session_start()` y `header()` → **antes de cualquier salida** (van en las cabeceras).
> - `if (!isset($_SESSION["x"])) { $_SESSION["x"] = ...; }` → guardar algo **solo la primera vez**.
> - Un dato GET se queda en la URL: si "hace algo", F5 lo repite → redirige después.
> - `header("Location: ...")` **siempre** con `exit;` detrás.
