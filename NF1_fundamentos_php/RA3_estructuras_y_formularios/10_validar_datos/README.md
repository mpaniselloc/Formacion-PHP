# NF1 · Parte 10 — Validar datos

En la Parte 09 solo comprobabas una cosa: **¿está vacío?** Pero un campo puede estar relleno y ser **incorrecto**: una edad `"abc"`, un email `"marc@"`, 500 sesiones, o una clase que no existe. **Validar** es comprobar que cada dato tiene **el formato y los valores que esperas** antes de usarlo.

- **10-A:** cómo validar cada tipo de dato (longitud, números, email, valores de una lista).
- **10-B:** errores al lado de cada campo y reutilizar las validaciones con funciones.

---

# 10-A · Validar cada tipo de dato

## 1. ¿Por qué validar en el servidor si el HTML ya tiene `required`, `type="email"`, `min`...?

El HTML tiene validaciones propias:

```html
<input type="email" name="email" required>
<input type="number" name="edad" min="14" max="99">
```

Son útiles para el **usuario** (le avisan antes de enviar), pero **no protegen nada**:

- Con **F12** (herramientas de desarrollo) se pueden borrar o cambiar.
- Se puede enviar a tu PHP **sin pasar por tu formulario** (lo viste cambiando la URL en la Parte 09).
- Un `<select>` también se puede manipular: se cambia el `value` de una opción y llega lo que el usuario quiera.

> 📒 **Validación en el HTML = comodidad para el usuario. Validación en PHP = seguridad.** La de PHP es **obligatoria**; la del HTML, opcional.

## 2. Un campo, varias comprobaciones: `if / elseif`

En la Parte 09 usabas **un `if` separado por campo** (para ver todos los errores a la vez). Eso sigue igual. Lo nuevo es que **dentro de un mismo campo** hay varias comprobaciones, y ahí sí va **`elseif`**:

```php
if ($nombre === "") {
    $errores[] = "El nombre es obligatorio";
} elseif (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 40) {
    $errores[] = "El nombre debe tener entre 2 y 40 caracteres";
}
```

Si está vacío, no tiene sentido decir también "es demasiado corto": **un error por campo**, el primero que falle.

> 📒 **Campos distintos → `if` separados** (se ven todos los errores). **Mismo campo → `if / elseif`**: primero "obligatorio", después "formato". Un error por campo.

## 3. Longitud de un texto: `mb_strlen`

```php
mb_strlen("Íñigo");   // 5  ✅
strlen("Íñigo");      // 7  ❌ cuenta bytes: Í y ñ ocupan 2 cada una
```

Es lo que viste en la Parte 07: con tildes y ñ, siempre la versión **`mb_`**.

## 4. Números enteros: `filter_var(..., FILTER_VALIDATE_INT)`

Todo llega como **string**. Para saber si `"35"` es un número entero de verdad (y no `"abc"`, `"3.5"` o `"1e3"`):

```php
$edadValida = filter_var($edad, FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 14, "max_range" => 99]
]);
```

`filter_var` **devuelve el número convertido a `int`** si es válido y está en el rango, o **`false`** si no:

| Llega | Resultado (rango 1–10) | |
|---|---|---|
| `"5"` | `int(5)` | ✅ |
| `" 5 "` | `int(5)` | ✅ ignora los espacios |
| `"+5"` | `int(5)` | ✅ |
| `"3.5"` | `false` | ❌ no es entero |
| `"abc"` | `false` | ❌ |
| `"1e1"` | `false` | ❌ notación científica |
| `"05"` | `false` | ❌ cero delante |
| `"11"`, `"0"`, `"-3"` | `false` | ❌ fuera del rango |

Se comprueba **siempre** con `=== false`:

```php
if ($edadValida === false) {
    $errores[] = "La edad debe ser un número entre 14 y 99";
}
```

⚠️ ¿Por qué `=== false` y no `!$edadValida`? Si el rango incluye el 0, `filter_var("0", ...)` devuelve `int(0)`, que es **válido**. Pero `!0` es `true` → lo tratarías como error. Con `=== false` solo cuenta como error el `false` de verdad.

⚠️ ¿Y `is_numeric`? Dice que **sí** a `"3.5"`, `"1e3"` o `" 5"`: comprueba "parece un número", no "es un entero". Para edades, sesiones, cantidades... `filter_var` con `FILTER_VALIDATE_INT`.

> 📒
> - Entero con rango → `filter_var($x, FILTER_VALIDATE_INT, ["options" => ["min_range" => A, "max_range" => B]])`.
> - Devuelve el **`int`** si es válido, **`false`** si no. Compara con **`=== false`** (el 0 es válido y `!0` es true).
> - `is_numeric` acepta `"3.5"` y `"1e3"`: **no** sirve para enteros.

## 5. Email: `filter_var(..., FILTER_VALIDATE_EMAIL)`

```php
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errores[] = "El email no tiene un formato válido";
}
```

| Llega | Resultado |
|---|---|
| `marc@gym.com` | ✅ devuelve el email |
| `MARC@GYM.COM` | ✅ |
| `marc@gym` | ❌ `false` (falta el dominio: `.com`, `.es`...) |
| `marc@`, `marc.gym.com` | ❌ `false` |
| `marc @gym.com` | ❌ `false` (espacio) |
| `iñigo@gym.com` | ❌ `false` (no acepta ñ ni tildes) |

Es mucho mejor que lo de la Parte 07 (`str_contains` de `@` y `.`), que daba por bueno `"@."`.

⚠️ Comprueba el **formato**, no que el email **exista**. Para eso habría que enviar un correo de confirmación.

> 📒 Email → `filter_var($email, FILTER_VALIDATE_EMAIL) === false` → no válido. Valida el **formato**, no que exista.

## 6. Un valor de una lista: `in_array` (lista blanca)

El desplegable solo ofrece *yoga, pilates, spinning, crossfit*... pero con F12 alguien puede enviar `"boxeo"` o `"<script>"`. Se comprueba que el valor esté en la lista de **permitidos**:

```php
$clasesValidas = ["yoga", "pilates", "spinning", "crossfit"];

if ($clase === "") {
    $errores[] = "Elige una clase";
} elseif (!in_array($clase, $clasesValidas, true)) {
    $errores[] = "La clase elegida no existe";
}
```

El tercer parámetro **`true`** hace que `in_array` compare con `===` (valor y tipo). Ponlo siempre.

**Bonus:** con el mismo array puedes **generar las opciones** del desplegable con un `foreach`. Así la lista está en un solo sitio: si añades una clase, sale en el formulario **y** se acepta en la validación.

```php
<?php foreach ($clasesValidas as $c): ?>
    <option value="<?= $c ?>" <?= $clase === $c ? "selected" : "" ?>><?= ucfirst($c) ?></option>
<?php endforeach; ?>
```

> 📒 **Lista blanca:** un array con los valores permitidos + `in_array($valor, $permitidos, true)`. Lo que no está en la lista, se rechaza. Sirve para select, radios y checkbox.

## Resumen: cómo validar cada dato

| Dato | Comprobación | Función |
|---|---|---|
| Obligatorio | `trim($x) === ""` | `trim` |
| Longitud | `mb_strlen($x) < min \|\| > max` | `mb_strlen` |
| Entero con rango | `filter_var(..., FILTER_VALIDATE_INT, [...]) === false` | `filter_var` |
| Email | `filter_var(..., FILTER_VALIDATE_EMAIL) === false` | `filter_var` |
| Valor de una lista | `!in_array($x, $permitidos, true)` | `in_array` |

## ✏️ Ejercicios 10-A

Todos en esta carpeta (`10_validar_datos/`).

### Ejercicio 1 · `registro.php` (todo en un solo archivo)

Un registro de socio con validación completa. Puedes partir de la estructura de `reserva.php` (Parte 09).

1. Formulario `method="post"`, `action=""`, con:
   - **nombre** (texto), **email** (`type="email"`), **edad** (`type="number"`), **clase** (desplegable con `-- Elige una clase --` y las 4 clases), **sesiones** (`type="number"`).
2. Validaciones en PHP (un error por campo, con `if / elseif`):

   | Campo | Reglas |
   |---|---|
   | nombre | obligatorio · entre 2 y 40 caracteres |
   | email | obligatorio · formato válido |
   | edad | obligatoria · entero entre 14 y 99 |
   | clase | obligatoria · tiene que estar en `$clasesValidas` |
   | sesiones | obligatorias · entero entre 1 y 10 |

3. Si todo es correcto: *"Registro completado: Marc (35 años), marc@gym.com — 3 sesiones de pilates"* + enlace *"Registrar otro socio"*.
4. Si no: los errores en rojo encima del formulario, y el formulario **sticky** (todos los campos).
5. Las opciones del desplegable, generadas con `foreach` desde `$clasesValidas`.

**Experimentos:**
- a) En la edad, prueba `abc`, `3.5`, `13`, `100` y `35`. ¿Te deja el navegador enviarlos? Abre **F12**, cambia el `type="number"` por `type="text"` y vuelve a probar. ¿Qué dice PHP?
- b) En el email, prueba `marc@gym` y `marc@gym.com`. Después cambia en F12 el `type="email"` por `type="text"` y prueba `marc@`.
- c) Con F12, cambia el `value` de una opción del desplegable a `boxeo` y envía. ¿Qué pasa? ¿Y si quitas el `in_array`?
- d) Pon en el `<input>` de las sesiones `min="1" max="10"` y prueba `15`. ¿Quién te para? Ahora bórralo con F12. ¿Quién te para ahora?

**Preguntas:**
- ¿Por qué hay que validar en PHP aunque el HTML ya tenga `required`, `type="email"` o `min`/`max`?
- ¿Por qué se compara `filter_var(...) === false` y no `!filter_var(...)`?
- ¿Por qué dentro de un mismo campo se usa `elseif`, pero entre campos distintos `if` separados?

### ✅ Conclusiones del ejercicio 1

**Cómo se construye (en orden):**
1. Variables a `""`, `$errores = []` y la lista blanca `$clasesValidas`.
2. `if (POST)` → recoger con `trim($_POST["x"] ?? "")` → validar cada campo (vacío primero, formato después).
3. `?>` y, **justo después**, `<!DOCTYPE html>` (nada antes).
4. `if (POST && empty($errores)):` confirmación + enlace · `else:` errores + formulario · `endif;`.
5. El desplegable, con `foreach` desde `$clasesValidas`.
6. Sticky: `value="<?= htmlspecialchars($x) ?>"` en los input y un ternario con `selected` en el `option`.

**Lo que salió en los experimentos:**
| Prueba | Quién la para |
|---|---|
| Edad `3.5`, sesiones `15` con `min`/`max` | El **navegador**… hasta que se cambia con F12 |
| Edad `13` / `100` (sin `min`/`max`) | **PHP** (`filter_var` con rango) |
| Email `marc@gym` | Pasa en el navegador · **PHP** lo rechaza |
| Clase `boxeo` desde F12 | **PHP** con `in_array`. Sin él, ¡se registra "Boxeo"! |

**Errores típicos que aparecieron:**
- `id` puesto en el `<label>` en vez de en el campo: `for` del label → `id` del input.
- Erratas silenciosas: `<lable>`, `type="emial"` (el navegador lo trata como `text` sin avisar).
- Líneas en blanco entre `?>` y `<!DOCTYPE>`: se envían antes del DOCTYPE.
- Olvidar `htmlspecialchars` en la confirmación: `<b>Ana</b>` salía en negrita (XSS). Validar ≠ escapar.
- `htmlspecialchars` en el texto del `option` pero no en el `value`: el atributo es donde más importa.

> 📒 **Apunta:**
> - El HTML valida por **comodidad**; PHP valida por **seguridad**. F12, curl o Postman se saltan el HTML.
> - `filter_var` devuelve **el dato** o `false` → compara siempre con `=== false` (un `0` válido haría fallar a `!`).
> - Dentro de un campo, `elseif` (un error por campo); entre campos, `if` separados (todos los errores a la vez).
> - `?>` solo cuando viene HTML. Dos instrucciones PHP seguidas pueden ir en el mismo bloque (`<?php else: if (...): ?>`).
> - El formulario va **fuera** del `if (POST)`: la primera visita siempre es GET.

---

# 10-B · Errores al lado de cada campo y validar con funciones

En la 10-A los errores salían todos juntos en una lista encima del formulario. Funciona, pero el usuario tiene que leer *"La edad debe ser…"* y buscar él dónde está la edad. Lo habitual es poner **cada error al lado de su campo**. Y si tienes varios formularios, repetir los mismos `if` en todos es copiar y pegar: mejor meter las validaciones en **funciones**.

## 7. El array de errores con clave: `$errores["campo"]`

Hasta ahora añadías errores así:

```php
$errores[] = "La edad es obligatoria";       // clave automática: 0, 1, 2...
```

Ahora, en vez de dejar que PHP numere, **le pones tú la clave**: el nombre del campo.

```php
$errores["edad"] = "La edad es obligatoria"; // clave "edad"
```

Así el array queda:

```php
[
    "nombre" => "El nombre es obligatorio",
    "edad"   => "La edad debe ser un número entre 14 y 99",
]
```

Lo que **no cambia**:
- `empty($errores)` sigue diciendo si hay algún error.
- `foreach ($errores as $error)` sigue recorriéndolos todos, si quieres la lista.

Lo que **ganas**: puedes preguntar por el error **de un campo concreto**.

> 📒 **Apunta:** `$errores[] = ...` → clave numérica automática. `$errores["edad"] = ...` → clave elegida por ti. Con clave, cada campo tiene como mucho **un** error (si asignas otra vez la misma clave, se sobrescribe).

## 8. Mostrar el error al lado de su campo

Debajo (o al lado) de cada campo:

```php
<input type="number" id="edad" name="edad" value="<?= htmlspecialchars($edad) ?>">
<span class="error"><?= htmlspecialchars($errores["edad"] ?? "") ?></span>
```

¿Por qué `?? ""`? Porque si la edad es correcta, **no existe** la clave `"edad"` en el array, y leer una clave que no existe da un *Warning: Undefined array key*. Con `?? ""` imprime vacío y listo (es el mismo truco que con `$_POST`).

Y con un poco de CSS en el `<head>`:

```html
<style>
  .error { color: red; }
</style>
```

### Extra: marcar el campo en rojo

`isset($errores["edad"])` es `true` solo si la edad tiene error. Con un ternario añades una clase al `input`:

```php
<input ... class="<?= isset($errores["edad"]) ? "campo-error" : "" ?>">
```

```css
.campo-error { border: 2px solid red; }
```

> 📒 **Apunta:** error de un campo → `$errores["campo"] ?? ""`. ¿Tiene error ese campo? → `isset($errores["campo"])`.

## 9. Validar varias opciones: checkboxes `name="x[]"`

Con checkboxes que comparten `name="dias[]"` llega un **array** (o nada, si no marcan ninguno):

```php
$dias = $_POST["dias"] ?? [];      // [] si no marcan ninguno
```

Ojo: aquí **no** se usa `trim` (es un array, no un texto).

Validar un array es comprobar **dos cosas**:

```php
$diasValidos = ["lunes", "martes", "miercoles", "jueves", "viernes"];

if (empty($dias)) {
    $errores["dias"] = "Elige al menos un día";
} elseif (count($dias) > 3) {
    $errores["dias"] = "Como máximo 3 días";
} else {
    foreach ($dias as $d) {
        if (!in_array($d, $diasValidos, true)) {
            $errores["dias"] = "Hay un día que no existe";
        }
    }
}
```

- `empty($dias)` con un array **sí** es seguro: `[]` está vacío (el problema de `empty` era con el texto `"0"`).
- `count($dias)` dice cuántos marcó.
- El `foreach` con `in_array` comprueba que **cada** valor está en la lista blanca (con F12 se puede cambiar el `value` de un checkbox, igual que el de un `select`).

**Sticky** en checkboxes y radios: en vez de `selected` se usa **`checked`**:

```php
<?php foreach ($diasValidos as $d): ?>
  <label>
    <input type="checkbox" name="dias[]" value="<?= htmlspecialchars($d) ?>"
      <?= in_array($d, $dias, true) ? "checked" : "" ?>>
    <?= htmlspecialchars(ucfirst($d)) ?>
  </label>
<?php endforeach; ?>
```

- **Checkbox** (puede haber varios marcados) → `in_array($d, $dias, true) ? "checked" : ""`.
- **Radio** (solo uno) → `$e === $entrenador ? "checked" : ""`, igual que el `selected` del desplegable.

> 📒 **Apunta:** `select` → `selected`. `radio` y `checkbox` → `checked`. Un checkbox `x[]` llega como **array**: `?? []`, sin `trim`, `empty` + `count` + `in_array` para cada valor.

## 10. Validaciones en funciones

En `registro.php` la comprobación de la edad y la de las sesiones eran **casi iguales**: solo cambiaban el rango y el texto. Eso pide a gritos una función:

```php
function validarEnteroRango(string $valor, int $min, int $max, string $campo): ?string
{
    if ($valor === "") {
        return "$campo es obligatorio";
    }
    $rango = ["options" => ["min_range" => $min, "max_range" => $max]];
    if (filter_var($valor, FILTER_VALIDATE_INT, $rango) === false) {
        return "$campo debe ser un número entre $min y $max";
    }
    return null;   // null = no hay error
}
```

**La idea:** la función **devuelve el mensaje de error** si algo falla, o **`null`** si todo está bien.

- `?string` en el tipo de retorno significa *"devuelve un string **o** null"* (el `?` delante del tipo lo hace "anulable").
- Un `return` **termina la función**: en cuanto encuentra un error, lo devuelve y no sigue mirando. Hace el mismo papel que el `elseif`.

Usarla:

```php
$error = validarEnteroRango($edad, 14, 99, "La edad");
if ($error !== null) {
    $errores["edad"] = $error;
}

$error = validarEnteroRango($sesiones, 1, 10, "Las sesiones");
if ($error !== null) {
    $errores["sesiones"] = $error;
}
```

Una función, dos campos. Si mañana cambias el mensaje, lo cambias **en un solo sitio**.

> 📒 **Apunta:** función de validación → recibe el valor (y las reglas) y devuelve **el error o `null`**. `?string` = string o null. Se comprueba con `!== null`.

## 11. Las funciones en su propio archivo: `require_once`

Para usar las mismas funciones en varios formularios, se ponen en un archivo aparte (por ejemplo `validaciones.php`) y se cargan arriba del todo:

```php
<?php
require_once "validaciones.php";   // trae las funciones de ese archivo
```

| | Si el archivo no existe… | ¿Lo carga dos veces? |
|---|---|---|
| `include` | Warning, y sigue | Sí |
| `require` | **Error fatal**, se para | Sí |
| `require_once` | **Error fatal**, se para | **No** (si ya lo cargó, no repite) |

Para funciones se usa **`require_once`**: si falta el archivo, la página no puede funcionar (mejor parar), y cargar dos veces el mismo archivo de funciones daría *"Cannot redeclare function"*.

> 📒 **Apunta:** funciones en `validaciones.php` + `require_once "validaciones.php";` arriba. `require` = obligatorio (si falta, error fatal). `_once` = solo una vez.

## Resumen 10-B

| Quiero… | Código |
|---|---|
| Guardar el error de un campo | `$errores["edad"] = "..."` |
| Mostrarlo al lado del campo | `<?= htmlspecialchars($errores["edad"] ?? "") ?>` |
| Saber si un campo tiene error | `isset($errores["edad"])` |
| Recoger checkboxes `x[]` | `$_POST["x"] ?? []` (sin `trim`) |
| Sticky en radio / checkbox | `checked` (con `===` o `in_array`) |
| Validación reutilizable | función que devuelve `?string` (error o `null`) |
| Cargar las funciones | `require_once "validaciones.php";` |

## ✏️ Ejercicios 10-B

### Ejercicio 2 · `entrenamiento.php` + `validaciones.php`

Reserva de **entrenador personal**. Todo en `entrenamiento.php` (formulario en la misma página), con las funciones de validación en `validaciones.php`.

1. **Campos del formulario:**

   | Campo | Tipo | Reglas |
   |---|---|---|
   | nombre | `text` | obligatorio · entre 2 y 40 caracteres |
   | email | `email` | obligatorio · formato válido |
   | edad | `number` | obligatoria · entero entre 16 y 80 |
   | entrenador | **radio**, desde `$entrenadores = ["laura", "sergio", "nuria"]` | obligatorio · en la lista |
   | dias | **checkbox** `dias[]`, desde `$diasValidos = ["lunes", "martes", "miercoles", "jueves", "viernes"]` | al menos 1 · como máximo 3 · todos en la lista |

2. **`validaciones.php`** con estas funciones (cada una devuelve el error o `null`):
   - `validarTexto(string $valor, int $min, int $max, string $campo): ?string`
   - `validarEmail(string $email): ?string`
   - `validarEnteroRango(string $valor, int $min, int $max, string $campo): ?string`
   - `validarOpcion(string $valor, array $permitidos, string $campo): ?string`
   - `validarVarias(array $valores, array $permitidos, int $max, string $campo): ?string`
3. **Errores al lado de cada campo**, en rojo (`$errores["campo"] ?? ""`), y el campo con error con borde rojo.
4. Encima del formulario, solo si hay errores: *"Revisa los campos marcados en rojo"*.
5. **Sticky** en todos los campos (radio y checkboxes con `checked`).
6. Si todo es correcto:
   *"Reserva confirmada: Marc (35 años), marc@gym.com — entrenador/a Laura los días lunes, miércoles"* (los días con `implode`) + enlace *"Hacer otra reserva"*.

**Experimentos:**
- a) No marques ningún día. Después marca 4. ¿Qué error sale en cada caso?
- b) Con F12, cambia el `value` de un checkbox a `domingo`, márcalo y envía.
- c) Comenta el `require_once` y recarga. ¿Qué error da? Cámbialo por `include` y vuelve a probar. ¿Qué diferencia hay?
- d) Escribe `require_once "validaciones.php";` **dos veces** seguidas. ¿Pasa algo? ¿Y si las dos fueran `require`?
- e) Quita el `?? ""` de uno de los errores y envía el formulario con ese campo **bien**. ¿Qué sale?

**Preguntas:**
- ¿Qué ventaja tiene `$errores["edad"]` frente a `$errores[]`?
- ¿Por qué la función devuelve `null` cuando no hay error, y no `""` o `true`?
- ¿Por qué con un checkbox `x[]` se usa `?? []` y no `?? ""`? ¿Y por qué aquí sí se puede usar `empty`?

### ✅ Conclusiones del ejercicio 2

**Cómo se construye (en orden):**
1. `validaciones.php`: una función por **tipo de dato**, que devuelve el error (`string`) o `null`. Sin `?>` al final.
2. `entrenamiento.php`: `require_once "validaciones.php";` → variables (`$dias = []`) → `$errores = []` → listas blancas.
3. `if (POST)`: recoger (`$dias = $_POST["dias"] ?? []` + `is_array`) → por cada campo: `$error = validarX(...); if ($error !== null) { $errores["campo"] = $error; }`.
4. HTML: `if (POST && empty($errores)):` confirmación (con `implode`) · `else:` aviso + formulario · `endif;`.
5. En cada campo: `<span class="error">` con `$errores["campo"] ?? ""` y el borde con `isset($errores["campo"])`.
6. Sticky: `value` en los textos, `checked` con `===` en el radio y `checked` con `in_array` en los checkboxes.

**Lo que salió en los experimentos:**
| Prueba | Resultado |
|---|---|
| 0 días / 4 días | *"al menos una"* / *"como máximo 3"* |
| Checkbox con `value="domingo"` (F12) | *"Hay una opción no válida"*: la lista blanca lo frena |
| Sin `require_once` | En GET no pasa nada; al enviar → *Call to undefined function* |
| Archivo mal escrito con `require_once` | *Fatal error* al momento, no se ve ni el formulario |
| Archivo mal escrito con `include` | Solo *Warning*: la página sigue y falla más tarde, al enviar |
| `require_once` × 2 | Nada: la segunda vez no lo carga |
| `require` × 2 | *Cannot redeclare validarTexto()* |
| Sin `?? ""` en un error | *Warning: Undefined array key* cuando ese campo está bien |
| `dias=lunes` (sin `[]`) por curl | Sin `is_array` → *TypeError*; con `is_array` → error normal |

**Errores típicos que aparecieron:**
- Llamar a `validarEntero` cuando la función es `validarEnteroRango`: *Call to undefined function*. Al estar dentro del `if (POST)`, en GET no falla: **hay que probar todos los caminos**.
- Mensajes con `"$campo es obligatorio"` → *"La edad es obligatorio"*. En una función reutilizable, mensaje neutro: *"El campo $campo…"*.
- `in_array` sin `true` (compara con `==`) y con los parámetros al revés: primero **la aguja**, después **el pajar**.
- En `validarVarias`, recorrer `$permitidos` en vez de **lo que ha enviado el usuario**.
- `ucfirst` en el `value`: `"Laura"` ≠ `"laura"` → la lista blanca lo rechaza. `value` tal cual; `ucfirst` solo en el texto visible.
- `name="dia"` en vez de `name="dias[]"`: no llega a `$_POST["dias"]`, y sin `[]` solo llega el último.
- `foreach ($entrenadores as $entrenador)`: la variable del bucle machaca la del usuario.
- Varios radios con el mismo `id`: el `label` siempre marca el primero.
- `var_dump` en el bloque PHP de arriba: se imprime antes del `<!DOCTYPE>`.

> 📒 **Apunta:**
> - Una función de validación por **tipo de dato**; los parámetros la adaptan a cada campo. Devuelve **error o `null`** (`?string`).
> - `$errores["campo"]` → mostrar con `?? ""`, decidir con `isset`.
> - `require_once` para archivos de funciones: si falta, para en seguida; y nunca lo carga dos veces.
> - Lo que llega de `$_POST` puede ser lo que el usuario quiera: si esperas un array, `is_array`.
> - La variable del `foreach` nunca con el mismo nombre que otra que uses.
