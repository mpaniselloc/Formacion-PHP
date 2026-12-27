# NF1 · Parte 11 — Formularios multipaso

Hasta ahora, todos los formularios eran de **una sola pantalla**: rellenas, envías, y listo. Pero muchos formularios reales van **por pasos**: datos personales → elegir plan → resumen → confirmar. Es lo que se llama un **formulario multipaso** (o *asistente*, *wizard*).

El reto es que los datos del paso 1 **tienen que llegar** hasta el final, aunque el usuario ya esté en el paso 3.

- **11-A:** por qué PHP "olvida" los datos entre páginas, y cómo llevarlos de un paso a otro con **campos ocultos**.
- **11-B:** todo el asistente en **un solo archivo**, con botón **Atrás**, errores por campo y sticky.

---

# 11-A · Llevar los datos de un paso a otro

## 1. El problema: PHP no tiene memoria entre peticiones

Ya lo viste en la Parte 09: **cada petición es una página nueva**. Cuando PHP termina de generar una página, **olvida todas sus variables**.

```
Paso 1 ──(envía nombre, email)──► Paso 2 ──(envía plan)──► Paso 3
                                  ✅ tiene nombre,           ❌ solo tiene plan
                                     email                    ¿y el nombre? ¡perdido!
```

- El **paso 2** recibe por `$_POST` lo que se envió desde el paso 1: nombre y email. ✅
- Pero el formulario del paso 2 **solo tiene** el campo plan. Cuando se envía al paso 3, **solo viaja el plan**.
- El paso 3 ya no sabe ni el nombre ni el email.

> 📒 **Apunta:** el protocolo HTTP **no tiene memoria** (se dice que es *sin estado*). Un formulario **solo envía los campos que tiene dentro**. Lo que no esté en el formulario, no llega.

## 2. La solución: campos ocultos (`type="hidden"`)

Si el formulario del paso 2 tiene que enviar también el nombre y el email… **pues se los ponemos dentro**, pero **ocultos**, para que el usuario no los vea:

```php
<!-- paso2.php: el formulario del paso 2 -->
<form action="paso3.php" method="post">
    <!-- Los datos del paso 1 viajan escondidos -->
    <input type="hidden" name="nombre" value="<?= htmlspecialchars($nombre) ?>">
    <input type="hidden" name="email"  value="<?= htmlspecialchars($email) ?>">

    <!-- El campo nuevo de este paso -->
    <label for="plan">Plan</label>
    <select id="plan" name="plan"> ... </select>

    <button type="submit">Siguiente</button>
</form>
```

Así, cuando se envía al paso 3, llegan **nombre, email y plan**: es como ir pasando una mochila de un paso al siguiente, y en cada paso se añade algo más.

- El `htmlspecialchars` en el `value` es **igual de importante** que en un campo visible: si el nombre lleva unas comillas `"`, sin él se rompería el atributo… y el dato llegaría cortado al paso siguiente.
- Con **F12** se ven perfectamente (ya lo viste en la Parte 09: `hidden` **no es secreto**). Solo no se muestran en la página.

> 📒 **Apunta:** `<input type="hidden" name="x" value="<?= htmlspecialchars($x) ?>">` → lleva el dato `x` al paso siguiente sin mostrarlo. **Cada paso** tiene que llevar los datos de **todos** los pasos anteriores.

## 3. Arrays en campos ocultos (checkboxes)

Un checkbox `name="extras[]"` llega como **array**. Un `hidden` solo puede guardar **un** valor… así que se pone **un `hidden` por cada elemento**, todos con el mismo `name="extras[]"`:

```php
<?php foreach ($extras as $x): ?>
    <input type="hidden" name="extras[]" value="<?= htmlspecialchars($x) ?>">
<?php endforeach; ?>
```

Si `$extras = ["toalla", "taquilla"]`, genera:

```html
<input type="hidden" name="extras[]" value="toalla">
<input type="hidden" name="extras[]" value="taquilla">
```

…y en el paso siguiente `$_POST["extras"]` vuelve a ser `["toalla", "taquilla"]`.

> 📒 **Apunta:** un array se lleva con **un `hidden` por elemento** y `name="x[]"`, generados con `foreach`.

## 4. ⚠️ Los datos ocultos se pueden manipular: valida otra vez al final

En el paso 1 validaste el email. Perfecto. Pero en el paso 2 viaja en un `hidden`… y con **F12** se puede cambiar su `value` antes de enviar al paso 3. El paso 3 recibiría un email que **nadie ha validado**.

```
Paso 1: email "marc@gym.com" ✅ validado
Paso 2: <input type="hidden" name="email" value="marc@gym.com">
        └─ con F12 → value="<script>…</script>" 😈
Paso 3: recibe un email sin validar ❌
```

**Regla:** el paso final (el que **hace** algo con los datos: guardar, confirmar, cobrar…) **vuelve a validar todo**, aunque ya se validara en pasos anteriores. Por eso tener las validaciones en **funciones** (Parte 10) es tan útil: validar todo otra vez son solo unas líneas.

> 📒 **Apunta:** todo lo que llega de `$_POST` puede estar manipulado, **también los `hidden`**. El último paso **valida todo de nuevo** antes de dar nada por bueno.

## 5. Reutilizar las funciones de la Parte 10

No hace falta copiar `validaciones.php`: se puede cargar desde su carpeta con una **ruta relativa**:

```php
require_once "../10_validar_datos/validaciones.php";
```

- `..` = **subir una carpeta** (de `11_formularios_multipaso/` a `RA3_estructuras_y_formularios/`).
- Después se baja a `10_validar_datos/` y se coge el archivo.

> 📒 **Apunta:** `..` en una ruta = la carpeta de arriba. `"../10_validar_datos/validaciones.php"` = sube una carpeta, entra en `10_validar_datos` y coge `validaciones.php`.

**Si el archivo está una carpeta más abajo**, hay que subir **dos** veces. En esta parte cada ejercicio va en su propia subcarpeta (por ejemplo `11_formularios_multipaso/ejercicio1_tres_archivos/`), así que la ruta es:

```php
require_once "../../10_validar_datos/validaciones.php";
//             ↑  ↑ sube de ejercicio1_tres_archivos/ a 11_formularios_multipaso/, y de ahí a NF1_fundamentos_php/
```

> 📒 Cada `../` sube **una** carpeta. Cuenta cuántas carpetas hay entre el archivo que incluye y el que quieres cargar.

## Resumen 11-A

| Quiero… | Cómo |
|---|---|
| Que un dato llegue al paso siguiente | `<input type="hidden" name="x" value="<?= htmlspecialchars($x) ?>">` |
| Llevar un array | un `hidden` por elemento, `name="x[]"`, con `foreach` |
| Estar seguro de los datos al final | validar **todo** otra vez en el último paso |
| Usar las funciones de otra carpeta | `require_once "../carpeta/archivo.php";` |

## ✏️ Ejercicios 11-A

### Ejercicio 1 · `alta_paso1.php` → `alta_paso2.php` → `alta_paso3.php`

Un alta de socio en **3 archivos**, uno por paso, todos en la carpeta **`ejercicio1_tres_archivos/`**. Las validaciones, con `require_once "../../10_validar_datos/validaciones.php";`.

1. **`alta_paso1.php`** — formulario (`action="alta_paso2.php"`, POST) con:
   - **nombre** (texto, 2–40) y **email**.
2. **`alta_paso2.php`**:
   - Recoge y **valida** nombre y email.
   - Si hay errores: los muestra en rojo + un enlace *"Volver al paso 1"* (`alta_paso1.php`). **No** muestra el formulario del paso 2.
   - Si no: formulario (`action="alta_paso3.php"`) con nombre y email en **`hidden`** y un desplegable **plan** desde `$planes = ["basico", "premium", "total"]`.
3. **`alta_paso3.php`**:
   - Recoge nombre, email y plan, y **vuelve a validar los tres**.
   - Si hay errores: los muestra + enlace *"Empezar de nuevo"*.
   - Si no: *"Alta completada: Marc (marc@gym.com) — plan Premium"*.

**Experimentos:**
- a) En el paso 2, abre F12 y busca los `hidden`. ¿Se ven? ¿Puedes cambiarlos?
- b) En el paso 2, cambia con F12 el `value` del email oculto a `marc@` y envía. ¿Qué dice el paso 3? ¿Y si el paso 3 **no** volviera a validar?
- c) Borra con F12 el `hidden` del nombre y envía. ¿Qué pasa en el paso 3?
- d) Abre directamente `alta_paso3.php` en el navegador (sin pasar por los pasos). ¿Qué sale?
- e) Escribe en el paso 1 un nombre con comillas: `Marc "el fuerte"`. ¿Llega entero al paso 3? Quita el `htmlspecialchars` del `hidden` del nombre y repite.

**Preguntas:**
- ¿Por qué el paso 3 no "recuerda" el nombre si no va en un `hidden`?
- ¿Por qué hay que validar otra vez en el paso 3 si ya se validó en el paso 2?
- ¿Qué inconveniente tiene este sistema de 3 archivos si el usuario se equivoca en el paso 1?

### ✅ Conclusiones del ejercicio 1

**Cómo quedó:**
- `alta_paso1.php`: solo HTML (no hace falta `<?php`: PHP no tiene nada que hacer), con `action="alta_paso2.php"`.
- `validar_paso1.php`: recoge y valida nombre + email. **No imprime nada**. Lo usan los pasos 2 y 3 con `require "validar_paso1.php";` (después de cargar las funciones y crear `$errores`), así la validación se escribe **una vez**.
- `alta_paso2.php`: `require "validar_paso1.php"` → errores + *"Volver al paso 1"*, **o** formulario con los `hidden` + el plan.
- `alta_paso3.php`: vuelve a validar **todo** (nombre, email y plan con `validarOpcion`) → errores + *"Empezar de nuevo"*, **o** confirmación.
- Aquí **no** se usa `if (POST)`: son páginas que **solo reciben**. Si llegan vacías (abiertas directamente), los errores *"obligatorio"* son correctos.

**Lo que salió en los experimentos:**
| Prueba | Resultado |
|---|---|
| Ver los `hidden` con F12 / Ctrl+U | Se ven y se pueden cambiar o borrar: `hidden` ≠ secreto |
| Email oculto cambiado a `marc@` | El paso 3 lo rechaza porque **vuelve a validar**. Sin eso, daría el alta con un email inválido |
| `hidden` del nombre borrado | *"El campo nombre es obligatorio"*: lo que no está en el formulario no viaja |
| Abrir `alta_paso3.php` directamente | 3 errores *"obligatorio"*, sin Warnings (`?? ""`) |
| `Marc "el fuerte"` sin `htmlspecialchars` en el `hidden` | La comilla cierra el `value`: al paso 3 solo llega `Marc`, **sin ningún error** |

**Errores típicos que aparecieron:**
- `action="alta_paso2"` sin `.php` → **404**: el `action` es el nombre exacto del archivo.
- `$_POST["nombre"]` sin `?? ""` → *Warning: Undefined array key* al abrir la página directamente.
- `!empty($erorres)` (mal escrito) → **siempre** daba "sin errores", sin ningún aviso: `empty` e `isset` no se quejan de variables que no existen.
- `value=<?= ... ?>` **sin comillas** → el valor se corta en el primer espacio.
- `ucfirst` en el `value` del plan → no coincide con la lista blanca.
- Repetir los `if` del plan en vez de usar `validarOpcion` (y sin el `true` en `in_array`).
- Un `?>` dentro de un comentario `//` → cierra PHP y el resto del archivo sale como texto.
- `include "alta_paso2.php"` para reutilizar su validación **no sirve**: `include` trae el archivo **entero**, también su HTML. Lo que se reutiliza va en un archivo que **solo** tiene ese código.

> 📒 **Apunta:**
> - Un formulario solo envía lo que tiene dentro: para llevar datos, `hidden` (con comillas y `htmlspecialchars`).
> - `hidden` se ve y se cambia con F12: el último paso **valida todo otra vez**.
> - Página que **solo recibe** datos → sin `if (POST)`, siempre `?? ""`.
> - Para reutilizar código entre páginas: un archivo **sin HTML** y `require`. Cada `../` sube una carpeta.

---

# 11-B · Todo el asistente en un solo archivo

Con 3 archivos, si el usuario se equivoca en el paso 1, solo le podemos dar un enlace para **volver a empezar** (y pierde lo que había escrito). Con un **solo archivo** podemos hacer lo mismo que en la Parte 10: errores junto a cada campo, sticky… y además un botón **Atrás**.

## 6. ¿En qué paso estamos? Un `hidden` con el número de paso

El archivo tiene que saber **de qué paso viene** el formulario que acaba de recibir. Para eso, cada formulario lleva un `hidden` más:

```html
<input type="hidden" name="paso" value="2">   <!-- "este formulario es el del paso 2" -->
```

Y arriba, en PHP, se decide **qué paso mostrar** ahora:

```php
$paso = 1;                                  // primera visita: paso 1

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pasoEnviado = $_POST["paso"] ?? "1";   // ¿de qué paso viene?

    // ...recoger TODOS los datos (los de este paso y los ocultos)...

    if ($pasoEnviado === "1") {
        // validar los campos del paso 1
        $paso = empty($errores) ? 2 : 1;    // bien → avanza; mal → se queda
    } elseif ($pasoEnviado === "2") {
        // validar los campos del paso 2
        $paso = empty($errores) ? 3 : 2;
    }
}
```

Y abajo, en el HTML, se muestra **solo el formulario de ese paso**:

```php
<?php if ($paso === 1): ?>
    ...formulario del paso 1...
<?php elseif ($paso === 2): ?>
    ...formulario del paso 2...
<?php elseif ($paso === 3): ?>
    ...resumen + Confirmar...
<?php else: ?>
    ...¡Hecho!...
<?php endif; ?>
```

> 📒 **Apunta:** `$paso` = el paso que se va a **mostrar**. `$_POST["paso"]` = el paso del que **viene** el formulario. Si los datos de ese paso están bien, `$paso` avanza; si no, se queda y se muestran los errores.

## 7. Cada formulario lleva **todos** los datos de los otros pasos

Esto es lo más importante (y donde más se falla): como solo viaja lo que está dentro del formulario, **cada paso tiene que llevar en `hidden` los datos de todos los demás pasos**, no solo de los anteriores.

| Formulario del… | Campos visibles | `hidden` |
|---|---|---|
| Paso 1 | nombre, email, edad | plan, meses, extras (¡si vuelve atrás desde el 2, no se pueden perder!) + `paso=1` |
| Paso 2 | plan, meses, extras | nombre, email, edad + `paso=2` |
| Paso 3 (resumen) | — | **todo** + `paso=3` |

¿Por qué el paso 1 lleva los del paso 2? Porque con el botón **Atrás** el usuario puede volver del paso 2 al 1. Si el formulario del paso 1 no los lleva, al avanzar otra vez al 2 **habría perdido** el plan que ya había elegido.

## 8. Dos botones en un formulario: Atrás y Siguiente

Un `<button>` también puede tener `name` y `value`. **Solo se envía el del botón que se ha pulsado**:

```html
<button type="submit" name="accion" value="atras">← Atrás</button>
<button type="submit" name="accion" value="siguiente">Siguiente →</button>
```

```php
$accion = $_POST["accion"] ?? "siguiente";

if ($pasoEnviado === "2") {
    if ($accion === "atras") {
        $paso = 1;                       // volver: SIN validar
    } else {
        // validar paso 2...
        $paso = empty($errores) ? 3 : 2;
    }
}
```

- **Atrás no valida**: el usuario quiere corregir algo de antes, no tiene sentido decirle que el paso actual está mal.
- ⚠️ Pulsar **Enter** en un campo de texto "pulsa" el **primer** botón del formulario. Si el primero es *Atrás*, Enter haría retroceder. Por eso, o se pone *Siguiente* primero, o se acepta ese comportamiento sabiendo que existe.

> 📒 **Apunta:** varios botones → mismo `name`, distinto `value`. PHP recibe **solo el pulsado**: `$_POST["accion"]`. Atrás = cambiar de paso **sin validar**.

## 9. El paso final valida todo

En el resumen (paso 3), al pulsar **Confirmar**, se validan **todos los campos de todos los pasos** (los `hidden` se pueden haber manipulado, punto 4). Solo si todo está bien, `$paso = 4` (¡hecho!). Si algo falla… lo más claro es volver al paso donde está el error.

## 10. Lo que este sistema no resuelve (y por qué existen las sesiones)

Funciona, pero tiene límites:
- Todos los datos **viajan arriba y abajo** en cada paso, visibles con F12 y manipulables (por eso hay que revalidar todo).
- Si el usuario **cierra la pestaña** o recarga desde la barra de direcciones, **lo pierde todo**.
- Con muchos pasos y muchos campos, la lista de `hidden` se hace larga.

La solución profesional es guardar los datos **en el servidor**, no en el formulario: eso son las **sesiones** (`$_SESSION`), en la **Parte 12**.

## Resumen 11-B

| Quiero… | Cómo |
|---|---|
| Saber de qué paso viene el formulario | `<input type="hidden" name="paso" value="2">` → `$_POST["paso"]` |
| Decidir qué paso mostrar | `$paso` (avanza si no hay errores) + `if ($paso === 1): … elseif …` |
| No perder datos al ir atrás o adelante | cada formulario lleva en `hidden` **los datos de todos los otros pasos** |
| Botones Atrás / Siguiente | `name="accion"` con distinto `value` |
| Estar seguro al final | validar **todo** al confirmar |

## ✏️ Ejercicios 11-B

### Ejercicio 2 · `alta.php` (todo el asistente en un solo archivo)

Alta de socio en **3 pasos + confirmación**, en un solo archivo, en la carpeta **`ejercicio2_un_archivo/`**, con las funciones de `../../10_validar_datos/validaciones.php`.

**Paso 1 · Datos personales**
| Campo | Reglas |
|---|---|
| nombre | obligatorio · 2–40 caracteres |
| email | obligatorio · formato válido |
| edad | obligatoria · entero 16–80 |

Botón: *Siguiente →*

**Paso 2 · Plan**
| Campo | Reglas |
|---|---|
| plan (radio) desde `$planes = ["basico", "premium", "total"]` | obligatorio · en la lista |
| meses (`number`) | obligatorio · entero 1–12 |
| extras (checkbox `extras[]`) desde `$extrasValidos = ["toalla", "taquilla", "nutricionista"]` | **opcional** (0 permitido) · si marca alguno, todos en la lista |

Botones: *← Atrás* y *Siguiente →*

**Paso 3 · Resumen**
- Muestra todos los datos (extras con `implode`, o *"sin extras"* si no hay ninguno).
- Botones: *← Atrás* y *Confirmar alta*.
- Al confirmar, **valida todo otra vez**.

**Paso 4 · Hecho**
- *"¡Alta completada! Bienvenido/a, Marc. Plan Premium durante 6 meses."* + enlace *"Nueva alta"*.

**Requisitos comunes:**
- Errores junto a cada campo (`$errores["campo"]`), con borde rojo.
- Sticky en todos los campos, **también al volver atrás**.
- Cada formulario lleva en `hidden` los datos de **todos los otros pasos** + su `paso`.
- Un indicador arriba: *"Paso 2 de 3"*.

> 💡 Los extras son **opcionales**, pero `validarVarias` da error si el array está vacío. Piensa cómo usarla solo cuando haga falta.

**Experimentos:**
- a) Rellena el paso 1, avanza, elige plan y extras, pulsa **Atrás**, cambia la edad y avanza otra vez. ¿Sigue el plan elegido? Quita los `hidden` del paso 2 del formulario del paso 1 y repite.
- b) En el paso 2, escribe `20` meses y pulsa **Atrás**. ¿Te deja volver? ¿Por qué?
- c) En el resumen, cambia con F12 el `hidden` de la edad a `5` y pulsa **Confirmar**. ¿Qué pasa?
- d) Cambia con F12 el `hidden` de `paso` a `3` estando en el paso 1, y envía. ¿Qué ocurre? ¿Es un problema?
- e) En el paso 1, pulsa **Enter** dentro de un campo de texto. Y en el paso 2, ¿qué botón "pulsa" el Enter?

**Preguntas:**
- ¿Por qué el formulario del paso 1 tiene que llevar los datos del paso 2 en `hidden`?
- ¿Por qué el botón Atrás no valida?
- ¿Qué diferencia hay entre `$paso` y `$_POST["paso"]`?
- ¿Qué problemas de este sistema resolverían las sesiones?

### ✅ Conclusiones del ejercicio 2

**Cómo está construido `alta.php`:**
1. Variables de **todos** los pasos, vacías (`$extras = []`), listas blancas y **`$paso = 1`**.
2. Dos funciones, **`validarPaso1()`** y **`validarPaso2()`**, que devuelven un **array de errores** (vacío = todo bien). Cada paso se valida en dos momentos (al avanzar y al confirmar), así que se escribe **una sola vez**.
3. Los extras son **opcionales**: `validarVarias` solo se llama `if (!empty($extras))`.
4. En POST: `$pasoEnviado = $_POST["paso"]`, `$accion = $_POST["accion"]`, se recoge **todo** y se decide el paso:
   - desde 1 → valida el 1 → 2 o 1;
   - desde 2 → Atrás: 1 (sin validar) · Siguiente: valida el 2 → 3 o 2;
   - desde 3 → Atrás: 2 · Confirmar: valida **todo** (`array_merge`) → vuelve al paso que falla, o **4 (hecho)**.
5. HTML: `if ($paso === 1): … elseif (2) … elseif (3) … else … endif;`. Cada formulario lleva su `paso` y los datos de **todos los otros pasos** en `hidden`.
6. *Siguiente* va **antes** que *Atrás* (Enter pulsa el primer botón), y *Atrás* lleva **`formnovalidate`**.

**Lo que salió en los experimentos:**
| Prueba | Resultado |
|---|---|
| Atrás desde el paso 2 y volver a avanzar | El plan y los extras siguen marcados (viajan en los `hidden` del paso 1) |
| …quitando esos `hidden` del paso 1 | El plan y los meses **se pierden** |
| Atrás con `20` meses | Deja volver: Atrás no valida |
| Atrás con `2.5` sin `formnovalidate` | El navegador bloquea el envío: no deja ni volver |
| Edad oculta cambiada a `5` y Confirmar | Vuelve al **paso 1** con el error junto a la edad |
| `paso=3` forzado desde el paso 1 | Hace de *Confirmar*: valida todo y lleva al paso 2 con sus errores. Saltarse pasos no sirve |
| Enter en el paso 2 | Pulsa *Siguiente* (el primero). Con *Atrás* primero, Enter retrocedería |

> 📒 **Apunta:**
> - Un archivo, varios pasos: `$paso` (qué se **muestra**) ≠ `$_POST["paso"]` (de dónde **viene**).
> - Cada formulario lleva en `hidden` los datos de **todos los otros pasos**, no solo de los anteriores.
> - Varios botones: mismo `name`, distinto `value`. **Atrás no valida** (+ `formnovalidate`).
> - Al confirmar, **valida todo** y lleva al usuario al paso del error. El número de paso también se puede manipular.
> - Una función por paso que devuelve un **array de errores** + `array_merge` para juntarlos.

---

## 📌 Resumen de la Parte 11

| Concepto | Clave |
|---|---|
| HTTP sin memoria | Un formulario solo envía lo que tiene dentro |
| `type="hidden"` | Lleva datos al paso siguiente. Con comillas y `htmlspecialchars`. **No es secreto** |
| Arrays en `hidden` | Un `hidden` por elemento con `name="x[]"` (`foreach`) |
| Revalidar | El último paso valida **todo**: los `hidden` y el número de paso se pueden manipular |
| Página que solo recibe | Sin `if (POST)`, siempre `?? ""` |
| Reutilizar código | Archivo **sin HTML** + `require` · `../` sube una carpeta |
| Un solo archivo | `$paso` + `hidden` `paso` + botones `accion` (Atrás / Siguiente / Confirmar) |
| Límites | Los datos viajan en cada petición y se pierden al cerrar la pestaña → **sesiones (Parte 12)** |
