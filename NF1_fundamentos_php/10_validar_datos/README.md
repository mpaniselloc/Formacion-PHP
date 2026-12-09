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
