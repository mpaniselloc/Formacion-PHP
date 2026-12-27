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

### 🧭 El ejercicio 1, explicado paso a paso

**Qué pasa por dentro en cada visita** (es lo que hay que entender de las sesiones):

1. El navegador pide `contador.php`. La **primera vez** no lleva ninguna cookie.
2. `session_start()` ve que no hay cookie → crea una sesión nueva: un identificador (`1lulu37j…`) y un archivo vacío `C:\xampp\tmp\sess_1lulu37j…`. En la respuesta manda la cookie `PHPSESSID=1lulu37j…`.
3. El código escribe en `$_SESSION` (`visitas = 1`). Al acabar el script, PHP **guarda `$_SESSION` en ese archivo**.
4. **Segunda visita:** el navegador manda la cookie `PHPSESSID`. `session_start()` busca el archivo con ese identificador y **rellena `$_SESSION`** con lo que había. Ahora `visitas` existe y vale 1 → se suma → 2.
5. En `otra_pagina.php` pasa lo mismo: mismo navegador = misma cookie = **misma taquilla**. Por eso puede leer `visitas` aunque sea otro archivo.

**Paso 1 · `session_start()` en la primera línea.** Antes de cualquier `echo`, HTML o espacio en blanco: tiene que enviar la cookie, y las cookies van en las **cabeceras**, que salen antes que el contenido.

```php
<?php
session_start();
```

**Paso 2 · Reiniciar (va ANTES de sumar).** Si llega `?reiniciar=1`, se borran los dos datos y se redirige a la URL limpia. Va antes que la suma porque, si no, primero sumaría y luego borraría.

```php
if (isset($_GET["reiniciar"])) {
    unset($_SESSION["visitas"]);        // borra SOLO esos datos
    unset($_SESSION["primeraVisita"]);
    header("Location: contador.php");   // "navegador, vete a contador.php" (sin ?reiniciar)
    exit;                               // y aquí se acaba este archivo
}
```

Sin la redirección, la URL se queda con `?reiniciar=1` y **cada F5 vuelve a reiniciar** (por eso "siempre salía 1").

**Paso 3 · Sumar la visita.** La primera vez `$_SESSION["visitas"]` no existe (sumarle 1 daría un *Warning*), así que se comprueba con `isset`:

```php
if (isset($_SESSION["visitas"])) {
    $_SESSION["visitas"]++;      // ya existía → +1
} else {
    $_SESSION["visitas"] = 1;    // primera visita
}
```

**Paso 4 · La hora de la primera visita, solo una vez.** Mismo truco: se guarda **solo si no existe**. En las visitas siguientes el `if` es falso y la hora no se toca.

```php
if (!isset($_SESSION["primeraVisita"])) {
    $_SESSION["primeraVisita"] = date("H:i:s");
}
```

**Paso 5 · El HTML.** Se lee `$_SESSION` como cualquier array: `$_SESSION["visitas"]`, `htmlspecialchars($_SESSION["primeraVisita"])`, `session_id()`. Y los dos enlaces (otra página / reiniciar).

**Paso 6 · `otra_pagina.php`.** También `session_start()` (sin él, `$_SESSION` estaría vacío), y **solo lee**, sin sumar:

```php
if (isset($_SESSION["visitas"])) {
    echo "<p>En contador.php llevas " . $_SESSION["visitas"] . " visitas</p>";
} else {
    echo "<p>Todavía no has visitado el contador</p>";
}
```

> 📒 **Apunta:** cada página que use la sesión necesita su propio `session_start()`. El patrón `if (!isset(...))` sirve para "crear solo la primera vez" y `isset` antes de leer/sumar evita *Warnings*.

---

# 12-B · Listas en la sesión y el asistente con sesiones

En la 12-A guardabas **un dato** (un número, una hora). Pero en `$_SESSION` se puede guardar **cualquier cosa que quepa en una variable**: arrays, arrays de arrays… Eso abre la puerta a dos cosas muy típicas:

- una **lista** que se va llenando (un carrito, un registro de entrenamientos…);
- un **formulario multipaso** donde cada paso guarda sus datos **en el servidor**, sin un solo `hidden`.

## 7. Guardar un array (una lista) en la sesión

Igual que con cualquier array:

```php
// Crear la lista vacía, solo la primera vez
if (!isset($_SESSION["entrenos"])) {
    $_SESSION["entrenos"] = [];
}

// Añadir un elemento al final (los [] vacíos = "al final")
$_SESSION["entrenos"][] = "Sentadilla";
$_SESSION["entrenos"][] = "Press banca";

// Recorrerla
foreach ($_SESSION["entrenos"] as $e) {
    echo "<li>" . htmlspecialchars($e) . "</li>";
}

// ¿Cuántos hay?
echo count($_SESSION["entrenos"]);
```

Cada elemento puede ser, a su vez, un **array asociativo** (un "registro" con varios datos):

```php
$_SESSION["entrenos"][] = [
    "ejercicio" => "sentadilla",
    "series"    => 4,
    "reps"      => 10,
    "peso"      => 60,
];
```

Y para leerlo:

```php
foreach ($_SESSION["entrenos"] as $e) {
    echo $e["ejercicio"] . ": " . $e["series"] . " × " . $e["reps"] . " con " . $e["peso"] . " kg";
}
```

> 📒 **Apunta:** `$_SESSION["lista"][] = $elemento;` añade al final. Primero, `if (!isset($_SESSION["lista"])) $_SESSION["lista"] = [];`. Cada elemento puede ser un array asociativo con varios datos.

## 8. Borrar un elemento de la lista

Cada elemento tiene un **índice** (0, 1, 2…). Con `foreach` puedes tener **el índice y el elemento** a la vez:

```php
foreach ($_SESSION["entrenos"] as $i => $e) {
    // $i = índice (0, 1, 2...), $e = el entreno
}
```

Para borrar uno, se envía **su índice** y se hace `unset`:

```php
$i = $_POST["indice"] ?? "";
if (isset($_SESSION["entrenos"][$i])) {     // ¿existe ese índice? (podrían manipularlo)
    unset($_SESSION["entrenos"][$i]);
}
```

⚠️ Después de un `unset`, **los índices no se renumeran**: si borras el 1 de `[0, 1, 2]`, quedan `[0, 2]`, y el siguiente que añadas será el **3**. No pasa nada, siempre que borres usando **el índice que te da el `foreach`** (no "la posición en la lista"). Si quieres renumerar: `$_SESSION["entrenos"] = array_values($_SESSION["entrenos"]);`.

Y para **vaciar** la lista entera: `$_SESSION["entrenos"] = [];` (o `unset($_SESSION["entrenos"]);`).

> 📒 **Apunta:** `foreach ($lista as $i => $e)` → índice + elemento. Borrar uno → `unset($lista[$i])` (comprobando antes con `isset` que existe). Vaciar → `$lista = []`.

## 9. Varios botones con acciones distintas

Una página puede tener varios formularios, cada uno con su **acción**:

```html
<form method="post"> ... <button name="accion" value="anadir">Añadir</button> </form>
<form method="post"> <button name="accion" value="vaciar">Vaciar lista</button> </form>
```

```php
$accion = $_POST["accion"] ?? "";
if ($accion === "anadir") { ... }
elseif ($accion === "vaciar") { ... }
elseif ($accion === "borrar") { ... }
```

Es lo mismo que el Atrás/Siguiente de la Parte 11.

## 10. ⚠️ F5 después de enviar un formulario

Envía el formulario de añadir y, justo después, pulsa **F5**. El navegador pregunta *"¿Confirmar reenvío del formulario?"*. Si aceptas… **se añade otra vez**. El POST se repite.

Es el mismo problema que el `?reiniciar=1` del ejercicio 1, pero con POST. La solución es el patrón **PRG** (*Post → Redirect → Get*): después de procesar un POST, **redirigir** con `header("Location: ...")`. Lo veremos a fondo en la **Parte 13**. En el ejercicio 2 **vas a ver el problema** (experimento), y lo arreglaremos allí.

## 11. El asistente multipaso, ahora con sesión

Compara con la Parte 11:

| | Con `hidden` (Parte 11) | Con sesión (Parte 12) |
|---|---|---|
| ¿Dónde están los datos? | En el formulario: viajan en **cada** envío | En el **servidor** |
| ¿Qué envía cada formulario? | Sus campos **+ los de todos los otros pasos** | **Solo sus campos** |
| ¿Se pueden manipular con F12? | Sí → hay que **revalidar todo** al final | **No**: lo que se guardó validado, sigue validado |
| ¿En qué paso está? | `hidden` `paso` (manipulable) | `$_SESSION["alta"]["paso"]` (no manipulable) |
| ¿Y si cierra la pestaña? | Lo pierde todo | Sigue ahí mientras dure la sesión |

La idea:

```php
session_start();

// Todo el alta, agrupado bajo una sola clave (así no choca con otras cosas de la sesión)
if (!isset($_SESSION["alta"])) {
    $_SESSION["alta"] = ["paso" => 1, "nombre" => "", "email" => "", ...];
}

// Al enviar el paso 1 con datos correctos:
$_SESSION["alta"]["nombre"] = $nombre;     // se guarda YA validado
$_SESSION["alta"]["email"] = $email;
$_SESSION["alta"]["paso"] = 2;             // y avanza

// Sticky: los value salen de la sesión
value="<?= htmlspecialchars($_SESSION["alta"]["nombre"]) ?>"

// Al terminar: se borra el alta (no toda la sesión)
unset($_SESSION["alta"]);
```

- **Solo se guarda en la sesión lo que ya está validado.** Si hay errores, no se guarda y se muestra el mismo paso.
- El paso actual vive en la sesión: el usuario **no puede saltarse pasos** cambiando un `hidden`.
- Al confirmar, los datos de la sesión **ya están validados** y nadie los ha podido tocar.

> 📒 **Apunta:** multipaso con sesión → cada paso valida **sus** campos y, si están bien, los **guarda en `$_SESSION`** y avanza el paso (también guardado en la sesión). Nada de `hidden`. Al terminar, `unset` de esa parte de la sesión.

## Resumen 12-B

| Quiero… | Código |
|---|---|
| Una lista en la sesión | `if (!isset($_SESSION["x"])) $_SESSION["x"] = [];` |
| Añadir | `$_SESSION["x"][] = $elemento;` |
| Recorrer con índice | `foreach ($_SESSION["x"] as $i => $e)` |
| Borrar uno | `if (isset($_SESSION["x"][$i])) unset($_SESSION["x"][$i]);` |
| Vaciar | `$_SESSION["x"] = [];` |
| Agrupar datos | `$_SESSION["alta"]["nombre"]` |
| Terminar un proceso | `unset($_SESSION["alta"]);` |

## ✏️ Ejercicios 12-B

### Ejercicio 2 · `ejercicio2_entrenos/entrenos.php` (registro de entrenamientos)

Un registro de entrenamientos del día, guardado en `$_SESSION["entrenos"]`. Todo en un solo archivo.

1. **Formulario para añadir** (`accion = anadir`):

   | Campo | Reglas |
   |---|---|
   | ejercicio (desplegable) desde `$ejercicios = ["sentadilla", "press banca", "peso muerto", "dominadas", "remo"]` | obligatorio · en la lista |
   | series (`number`) | entero 1–10 |
   | reps (`number`) | entero 1–50 |
   | peso (`number`, kg) | entero 0–300 (0 = peso corporal) |

   Con errores junto a cada campo y sticky (si hay errores). Si todo está bien, **se añade a la lista** y el formulario queda **vacío** para el siguiente.
2. **La lista**, debajo, en una tabla: `#`, Ejercicio, Series × Reps, Peso, y un botón **Borrar** en cada fila (un mini-formulario con `accion = borrar` y el **índice** en un `hidden`).
   - Si la lista está vacía: *"Todavía no has registrado ningún ejercicio"*.
3. Debajo de la tabla:
   - *"Total: 3 ejercicios · Volumen: 4.200 kg"* (volumen = suma de series × reps × peso de cada uno, con `number_format`).
   - Un botón **Vaciar lista** (`accion = vaciar`).
4. Validaciones con las funciones de `../../../RA3_estructuras_y_formularios/10_validar_datos/validaciones.php`.

**Experimentos:**
- a) Añade 3 ejercicios. Abre otra pestaña con la misma URL. ¿Está la lista? ¿Y en incógnito?
- b) Borra el del medio. Con F12, mira los `hidden` de los botones Borrar: ¿qué índices tienen? Añade otro: ¿qué índice le toca?
- c) Con F12, cambia el índice de un botón Borrar a `99` y púlsalo. ¿Qué pasa? ¿Y si quitas el `isset` antes del `unset`?
- d) Añade un ejercicio y pulsa **F5**. ¿Qué pregunta el navegador? Acepta. ¿Qué ha pasado con la lista?
- e) Abre `C:\xampp\tmp\sess_...` con el Bloc de notas. ¿Cómo se guarda una lista de arrays?

**Preguntas:**
- ¿Por qué hay que comprobar con `isset` que existe la lista antes de añadir? ¿Y que existe el índice antes de borrar?
- ¿Por qué después de borrar, los índices "saltan" un número?
- ¿Por qué F5 añade el ejercicio otra vez? ¿Cómo crees que se arregla?

#### ✅ Conclusiones del ejercicio 2

- **Crear la lista solo una vez:** `if (!isset($_SESSION["entrenos"])) $_SESSION["entrenos"] = [];`. Sin el `if`, la lista se vaciaría en cada carga.
- **Todo llega como texto:** guarda los números con `(int)` (después de validar) para poder calcular y comparar con `===`.
- **Tras añadir bien, vacía las variables** del formulario; si hay errores, no (sticky).
- **Un formulario por fila** para Borrar, con el **índice real** `$i` en un `hidden`. En PHP: `isset` + `unset`. Nunca te fíes del `hidden`.
- **`unset` no renumera** (quedan 0, 2…) y lo siguiente que se añade recibe el índice más alto + 1. `= []` vuelve a empezar desde 0. Para mostrar 1, 2, 3 usa un contador aparte, no `$i + 1`.
- **Vaciar** = `$_SESSION["entrenos"] = [];`, nunca `session_destroy()` (borraría toda la sesión).
- **Acumulador** para totales: `$volumen = 0;` + `$volumen += ...` en el `foreach`. Mostrar con `number_format($n, 0, ",", ".")`.
- **En el archivo de sesión** la lista se guarda serializada: `entrenos|a:2:{i:0;a:4:{s:9:"ejercicio";...;s:6:"series";i:4;...}}`.
- ⚠️ **F5 tras un POST lo repite** (ejercicio duplicado). Se arregla con PRG en la Parte 13.

### 🧭 El ejercicio 2, explicado paso a paso

**La estructura del archivo** (el orden importa):

```
1. session_start + require_once + lista blanca
2. Crear la lista en la sesión (solo la primera vez)
3. Variables del formulario vacías + $errores
4. Si es POST → mirar $accion:  anadir | borrar | vaciar
5. HTML: formulario · tabla (o "no hay nada") · total · Vaciar
```

Primero se **procesa** (paso 4) y después se **pinta** (paso 5): así la tabla ya sale con el ejercicio recién añadido o borrado.

**Paso 1 · Preparar.**

```php
session_start();
require_once "../../../RA3_estructuras_y_formularios/10_validar_datos/validaciones.php";   // ruta hasta el ARCHIVO, no la carpeta
$ejercicios = ["sentadilla", "press banca", "peso muerto", "dominadas", "remo"];

if (!isset($_SESSION["entrenos"])) {
    $_SESSION["entrenos"] = [];          // la lista se crea vacía SOLO la primera vez
}

$ejercicio = ""; $series = ""; $reps = ""; $peso = "";
$errores = [];
```

Sin el `if`, la línea `$_SESSION["entrenos"] = [];` **vaciaría la lista en cada carga**.

**Paso 2 · Añadir.** Recoger → validar → si no hay errores, añadir al final con `[]` y vaciar el formulario.

```php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";

    if ($accion === "anadir") {
        $ejercicio = trim($_POST["ejercicio"] ?? "");
        // ... series, reps, peso igual

        $error = validarOpcion($ejercicio, $ejercicios, "ejercicio");
        if ($error !== null) { $errores["ejercicio"] = $error; }
        // ... validarEnteroRango para series (1-10), reps (1-50), peso (0-300)

        if (empty($errores)) {
            $_SESSION["entrenos"][] = [          // [] = al final
                "ejercicio" => $ejercicio,
                "series"    => (int)$series,     // de "4" (texto) a 4 (número)
                "reps"      => (int)$reps,
                "peso"      => (int)$peso,
            ];
            $ejercicio = ""; $series = ""; $reps = ""; $peso = "";   // formulario limpio
        }
    }
}
```

- Cada entreno es un **array asociativo** dentro de la lista: una lista de arrays.
- `(int)` porque del formulario todo llega como texto, y luego hay que multiplicar y comparar con `===`.
- Con errores **no** se vacían las variables → el formulario mantiene lo escrito (sticky).

**Paso 3 · La tabla.** `if (empty(...))` → mensaje; si no, `foreach` con índice:

```php
<?php foreach ($_SESSION["entrenos"] as $i => $e): ?>
  <tr>
    <td><?= $i + 1 ?></td>                                         <!-- para mostrar -->
    <td><?= htmlspecialchars(ucfirst($e["ejercicio"])) ?></td>
    <td><?= $e["series"] . " × " . $e["reps"] ?></td>
    <td><?= $e["peso"] === 0 ? "Peso corporal" : $e["peso"] . " kg" ?></td>
    <td> ... botón Borrar (paso 5) ... </td>
  </tr>
<?php endforeach; ?>
```

`$i` es el índice (0, 1, 2…) y `$e` el entreno: por eso se lee `$e["series"]`.

**Paso 4 · Total y volumen.** Un **acumulador**: empieza en 0 y en cada vuelta se le suma.

```php
$volumen = 0;
foreach ($_SESSION["entrenos"] as $e) {
    $volumen += $e["series"] * $e["reps"] * $e["peso"];
}
// Total: count($_SESSION["entrenos"])  ·  Volumen: number_format($volumen, 0, ",", ".")
```

**Paso 5 · Borrar uno.** Un **mini-formulario por fila**, cada uno con **su** índice:

```php
<form method="post">
  <input type="hidden" name="indice" value="<?= $i ?>">     <!-- $i real, sin +1 -->
  <button type="submit" name="accion" value="borrar">Borrar</button>
</form>
```

```php
} elseif ($accion === "borrar") {
    $indice = $_POST["indice"] ?? "";
    if (isset($_SESSION["entrenos"][$indice])) {   // ¿existe? (el hidden se puede cambiar con F12)
        unset($_SESSION["entrenos"][$indice]);
    }
}
```

Tras borrar el 1 de `[0,1,2]` quedan `[0,2]` y el siguiente será el 3. No importa: cada botón lleva el índice **real**.

**Paso 6 · Vaciar.** Un botón con `accion = vaciar` (dentro del `else`, solo si hay algo) y:

```php
} elseif ($accion === "vaciar") {
    $_SESSION["entrenos"] = [];    // solo la lista, NO session_destroy()
}
```

> 📒 **Apunta:** una lista en sesión = crear con `if (!isset)` · añadir con `[]` · recorrer con `$i => $e` · borrar con `isset` + `unset` · vaciar con `= []`. Las tres acciones se distinguen con `name="accion"` y un `if / elseif`.

### Ejercicio 3 · `ejercicio3_alta_sesion/alta.php` (el asistente de la Parte 11, con sesión)

Rehaz el **ejercicio 2 de la Parte 11** (mismos 3 pasos + confirmación, mismos campos y reglas) **sin ningún `hidden`**:

1. Todo el alta en **`$_SESSION["alta"]`**: los datos y el **paso actual**.
2. Cada formulario envía **solo sus campos** y la `accion` (Siguiente / Atrás / Confirmar).
3. Si los campos del paso están bien → se guardan en la sesión y avanza. Si no → errores junto al campo, mismo paso, sticky con lo que acaba de escribir.
4. Atrás → cambia el paso en la sesión, sin validar.
5. Sticky (también al volver atrás) leyendo de `$_SESSION["alta"]`.
6. Al confirmar: mensaje final y **`unset($_SESSION["alta"])`**, para que la siguiente alta empiece de cero.
7. Un enlace *"Cancelar alta"* (`?cancelar=1`) que borra el alta y redirige.

**Experimentos:**
- a) Rellena el paso 1, avanza, y **cierra la pestaña**. Ábrela otra vez. ¿En qué paso estás?
- b) Busca con F12 algún `hidden`. ¿Hay alguno? ¿Cómo sabe PHP en qué paso estás?
- c) En el paso 1, ¿hay alguna forma de saltar al paso 3 desde el navegador?
- d) Termina un alta y abre `alta.php` otra vez. ¿Qué sale? ¿Y si quitas el `unset` final?
- e) Pulsa *"Cancelar alta"* a mitad. ¿Qué pasa? ¿Qué URL se queda en la barra?

**Preguntas:**
- ¿Por qué al confirmar ya no hace falta volver a validar todo?
- ¿Por qué se agrupa todo en `$_SESSION["alta"]` en vez de `$_SESSION["nombre"]`, `$_SESSION["plan"]`…?
- ¿Por qué al terminar se hace `unset($_SESSION["alta"])` y no `session_destroy()`?
- ¿Por qué se guarda una copia en `$altaHecha` antes del `unset`?

### 🧭 El ejercicio 3, explicado paso a paso

**La idea en una frase:** la sesión hace de **"memoria" del asistente**. El navegador solo envía los campos del paso que está viendo; todo lo demás (lo que ya rellenó y en qué paso está) lo recuerda el servidor.

**La estructura del archivo:**

```
0. session_start + require_once + listas blancas
1. Funciones validarPaso1 / validarPaso2   (copiadas de la Parte 11)
2. ¿?cancelar=1?  → unset del alta + redirigir + exit
3. Crear $_SESSION["alta"] (solo la primera vez)
4. Variables sticky ← sacadas de la sesión
5. Si es POST → según (paso de la sesión + botón pulsado): validar, guardar, cambiar de paso
6. Decidir qué paso se pinta
7. HTML: un bloque por paso (if / elseif)
```

**Paso 0 y 1 · Preparar y las funciones.** Igual que en la Parte 11. Las funciones `validarPaso1` y `validarPaso2` sirven **sin cambiar nada**: reciben los datos y devuelven el array de errores.

**Paso 2 · Cancelar.** Va **antes** de crear el alta, para que, si se cancela, el paso 3 cree una nueva vacía:

```php
if (isset($_GET["cancelar"])) {
    unset($_SESSION["alta"]);           // solo el alta, no toda la sesión
    header("Location: alta.php");       // URL limpia: F5 no vuelve a cancelar
    exit;
}
```

**Paso 3 · Crear el alta en la sesión.** Todo agrupado bajo **una clave**, y el **paso** también dentro:

```php
if (!isset($_SESSION["alta"])) {
    $_SESSION["alta"] = [
        "paso" => 1,
        "nombre" => "", "email" => "", "edad" => "",
        "plan" => "", "meses" => "", "extras" => [],
    ];
}
$errores = [];
$altaHecha = null;
```

Si el usuario ya estaba a medias, el `if` es falso y **no se toca**: por eso recuerda el paso aunque cierres la pestaña.

**Paso 4 · Variables sticky, desde la sesión.**

```php
$nombre = $_SESSION["alta"]["nombre"];
$email  = $_SESSION["alta"]["email"];
// ... edad, plan, meses, extras
```

Así, al volver atrás o recargar, los campos salen con lo guardado. Si luego hay un POST con errores, estas variables se sobrescriben con lo que acaba de escribir.

**Paso 5 · Procesar el POST.** La clave: **el paso actual sale de la sesión**, no del formulario. Cada `if` comprueba **las dos cosas**: en qué paso está **y** qué botón ha pulsado.

```php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";
    $pasoActual = $_SESSION["alta"]["paso"];

    if ($pasoActual === 1 && $accion === "siguiente") {
        $nombre = trim($_POST["nombre"] ?? "");      // solo los campos de ESTE paso
        $email  = trim($_POST["email"] ?? "");
        $edad   = trim($_POST["edad"] ?? "");
        $errores = validarPaso1($nombre, $email, $edad);

        if (empty($errores)) {                       // bien → GUARDAR y avanzar
            $_SESSION["alta"]["nombre"] = $nombre;
            $_SESSION["alta"]["email"]  = $email;
            $_SESSION["alta"]["edad"]   = $edad;
            $_SESSION["alta"]["paso"]   = 2;
        }                                            // mal → no se guarda nada, sigue en 1

    } elseif ($pasoActual === 2 && $accion === "atras") {
        $_SESSION["alta"]["paso"] = 1;               // Atrás: solo cambia el paso

    } elseif ($pasoActual === 2 && $accion === "siguiente") {
        // igual que el paso 1, con plan, meses, extras (+ is_array) y validarPaso2
        // si está bien → guardar los 3 y paso = 3

    } elseif ($pasoActual === 3 && $accion === "atras") {
        $_SESSION["alta"]["paso"] = 2;

    } elseif ($pasoActual === 3 && $accion === "confirmar") {
        $altaHecha = $_SESSION["alta"];   // copia para el mensaje final
        unset($_SESSION["alta"]);         // la próxima alta empieza de cero
    }
    // Cualquier otra combinación se ignora → no se pueden saltar pasos
}
```

- **Solo entra en la sesión lo validado.** Por eso al confirmar **no se revalida**: lo que hay en la sesión ya pasó las reglas y el usuario no lo puede tocar.
- Si alguien envía `accion=confirmar` estando en el paso 1 (con F12 o a mano), **ningún `if` coincide** y no pasa nada.

**Paso 6 · Qué paso se pinta.**

```php
if ($altaHecha !== null) {
    $paso = 4;                                // alta hecha
} else {
    $paso = $_SESSION["alta"]["paso"];        // el que diga la sesión
}
```

**Paso 7 · El HTML.** El mismo de la Parte 11 (`if ($paso === 1) ... elseif ... else`), pero **quitando todos los `hidden`**:

| Paso | El formulario envía |
|---|---|
| 1 | nombre, email, edad + botón *Siguiente* |
| 2 | plan, meses, extras[] + *Siguiente* / *Atrás* (`formnovalidate`) |
| 3 | **nada más que el botón**: *Confirmar* / *Atrás* (el resumen se pinta desde la sesión) |
| 4 | — mensaje con `$altaHecha["nombre"]`… + enlace *Nueva alta* |

Además, en los pasos 1–3, el enlace `alta.php?cancelar=1`.

**Recorrido completo de un usuario** (lo que pasa en la sesión):

| Acción del usuario | `$_SESSION["alta"]` después | Se ve |
|---|---|---|
| Entra por primera vez | `paso 1`, todo vacío | Paso 1 vacío |
| Siguiente con edad 10 | (sin cambios) | Paso 1 con error en edad y lo escrito |
| Siguiente bien | `paso 2`, nombre/email/edad guardados | Paso 2 |
| Atrás | `paso 1` (datos intactos) | Paso 1 relleno desde la sesión |
| Siguiente → Siguiente bien en el 2 | `paso 3`, todo guardado | Resumen |
| Confirmar | **no existe** (`unset`) | ¡Alta completada! |
| Vuelve a entrar | `paso 1`, todo vacío | Paso 1 vacío |

### ✅ Conclusiones del ejercicio 3

**Probado:** saltar al paso 3 enviando `confirmar` desde el paso 1 → se ignora · errores en el paso 1 y 2 → mismo paso, sticky · recargar en el paso 2 → sigue en el 2 · Atrás → campos rellenos desde la sesión · confirmar → mensaje y el alta desaparece · F5 tras confirmar → paso 1 vacío (no repite nada) · cancelar → `302` a `alta.php` y paso 1 vacío · `extras=hola` (texto, no array) → `is_array` lo ignora.

**Parte 11 (hidden) vs. Parte 12 (sesión):**
- Ya no hay `hidden`: cada formulario envía **solo sus campos**.
- El paso está en la sesión → **no se puede manipular** ni saltar.
- Se guarda **solo lo validado** → al confirmar **no hace falta revalidar**.
- Si cierra la pestaña, **sigue donde estaba**.
- Al terminar, **`unset($_SESSION["alta"])`** (no `session_destroy()`), guardando antes una copia si hay que mostrar los datos.

> 📒 **Apunta:** multipaso con sesión → `$_SESSION["proceso"] = ["paso" => 1, ...datos]` · en el POST se comprueba **paso de la sesión + botón** · validar → si está bien, guardar en la sesión y avanzar · Atrás solo cambia el paso · al final, copia + `unset`.
