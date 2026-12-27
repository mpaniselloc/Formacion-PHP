# NF1 · Parte 04 — Condicionales

Un **condicional** permite que el programa **tome decisiones**: hacer una cosa u otra según se cumpla o no una condición.

- **04-A:** `if`, `else`, `elseif`.
- **04-B:** `switch`, `match`, operador ternario y `??`.

---

# 04-A · `if`, `else`, `elseif`

## 1. `if`: "si pasa esto, haz esto"

```php
if (condición) {
    // se ejecuta SOLO si la condición es true
}
```

```php
$cuotaPagada = true;

if ($cuotaPagada) {
    echo "<p>Bienvenido al gimnasio</p>";
}
```

- `if` = "si".
- Entre **paréntesis** `( )`, la condición: cualquier cosa que dé **true o false** (todo lo de la Parte 03).
- Entre **llaves** `{ }`, lo que se hace si es true.
- Si es false, PHP **se salta** el bloque entero y sigue después de la `}`.

> 📒
>
> - La condición va entre `( )`; el código a ejecutar entre `{ }`.
> - **No** se pone `;` después de `if (...)` ni después de `}`.
> - Lo de dentro de las llaves se **sangra** (tabulador) para ver qué está dentro.

## 2. `else`: "y si no, haz esto otro"

```php
if ($cuotaPagada) {
    echo "<p>Bienvenido al gimnasio</p>";
} else {
    echo "<p>Tienes la cuota pendiente</p>";
}
```

`else` = "si no". **Siempre** se ejecuta uno de los dos bloques, nunca los dos ni ninguno.

> 📒 `if` + `else` = **dos caminos**. Se ejecuta exactamente uno.
> `else` **no lleva condición**: recoge "todo lo demás".

## 3. `elseif`: más de dos caminos

```php
$edad = 65;

if ($edad < 15) {
    echo "Infantil";
} elseif ($edad <= 20) {
    echo "Joven";
} elseif ($edad <= 60) {
    echo "Adulto";
} else {
    echo "Senior";
}
```

### Cómo lo lee PHP (MUY IMPORTANTE)

PHP comprueba las condiciones **de arriba abajo**, y **en cuanto una es true** ejecuta su bloque y **se salta todas las demás**.

Con `$edad = 65`:

```
¿65 < 15?   → false → sigo
¿65 <= 20?  → false → sigo
¿65 <= 60?  → false → sigo
else        → "Senior"  ✔
```

Con `$edad = 18`:

```
¿18 < 15?   → false → sigo
¿18 <= 20?  → true  → "Joven" ✔ → FIN, no miro nada más
```

Fíjate: en el segundo `elseif` no hace falta poner `$edad >= 15 && $edad <= 20`. Si hemos llegado ahí es porque el primero fue false, así que **ya sabemos** que la edad es 15 o más.

> 📒
>
> - Se comprueba **de arriba abajo**. **La primera** que sea true gana; las demás ni se miran.
> - Por eso **el orden importa**: las condiciones más concretas o pequeñas, primero.
> - Termina con un `else` para recoger los casos que no hayas previsto.
> - `elseif` (junto) y `else if` (separado) funcionan igual en PHP.

### Trampa: el orden equivocado

```php
if ($edad <= 60) {
    echo "Adulto";
} elseif ($edad <= 20) {   // ❌ NUNCA llega aquí
    echo "Joven";
}
```

Con 18 años: `18 <= 60` ya es true → sale "Adulto". El `elseif` de "Joven" es **código muerto**: nunca se ejecutará.

## 4. `if` independientes frente a `elseif`

```php
// Dos if SEPARADOS: se comprueban LOS DOS, pueden ejecutarse ambos
if ($edad > 18) { echo "Mayor de edad. "; }
if ($edad > 60) { echo "Senior. "; }
// Con 65 → "Mayor de edad. Senior."

// if + elseif: UNA sola cadena, solo se ejecuta UNO
if ($edad > 60) { echo "Senior"; }
elseif ($edad > 18) { echo "Mayor de edad"; }
// Con 65 → "Senior"
```

> 📒 `if` separados → **varias** cosas pueden cumplirse. `elseif` → **solo una** (son opciones excluyentes).

## ✏️ Ejercicios 04-A

Todos en esta carpeta (`04_condicionales/`).

### Ejercicio 1 · `nivel.php`

El gimnasio clasifica a sus socios según las veces que han venido este mes.

1. Crea `$asistencias` con un número.
2. Con una cadena `if / elseif / else`, muestra en un `<p>` el nivel:

| Asistencias | Nivel |
|---|---|
| 0 | Inactivo |
| de 1 a 7 | Ocasional |
| de 8 a 15 | Habitual |
| más de 15 | Fanático |

3. Pruébalo con: `0`, `1`, `7`, `8`, `15`, `16`, `30`.

**Pregunta:** ¿por qué probar justo esos números? ¿Qué tienen en común 7, 8, 15 y 16?

**Reto:** que **ninguna** condición lleve `&&`.

> **Conclusiones:**
> - 7/8 y 15/16 son los **valores frontera** (donde cambia el nivel): ahí es donde fallan los `>` / `>=`.
> - El `else` final recoge **todo** lo que no cumple lo anterior, también valores absurdos: con `-3` sale "Fanático".
> - **Reto:** cada `elseif` solo se alcanza si lo de arriba fue false, así que basta con el límite superior: `== 0` → `<= 7` → `<= 15` → `else`. Ojo: ahora `-3` da "Ocasional". Al quitar condiciones cambia lo que pasa con los valores no previstos (se resolverá validando los datos, Parte 10).

### Ejercicio 2 · `avisos.php`

Cuando un socio pasa la tarjeta, la pantalla muestra **todos los avisos que le correspondan**.

1. Variables:
   ```php
   $cuotaPagada = false;
   $asistencias = 0;
   $edad = 65;
   ```
2. Avisos:
   - Si **no** tiene la cuota pagada → *"⚠️ Tienes la cuota pendiente"*
   - Si sus asistencias son 0 → *"Este mes aún no has venido, ¡te esperamos!"*
   - Si tiene **más de** 60 años → *"Recuerda que tienes descuento senior"*
3. Decide: ¿**tres `if` separados** o **una cadena `if / elseif`**? Con estos valores deben salir los tres avisos.
4. Debajo (separado con `echo "<hr>";`), escribe la **otra** versión y compara.

**Preguntas:** ¿por qué elegiste esa estructura? En la otra versión, ¿cuántos avisos salen, cuál y por qué?

> **Conclusiones:**
> - Con `if` separados salen los **3** avisos. Con la cadena solo sale **el de la cuota**: es la primera condición true, y las demás ya no se leen.
> - Para elegir: *"¿puede cumplirse más de una a la vez?"* Sí → `if` separados. No → cadena `elseif`.
> - El `else` final es **opcional**.
> - Si la variable ya es bool, no la compares: `if (!$cuotaPagada)` mejor que `if ($cuotaPagada == false)`.

---

# 04-B · `switch`, `match`, ternario y `??`

## 5. `switch`: comparar UNA variable con varios valores fijos

Cuando todas las condiciones son "¿la variable vale X?", una cadena `elseif` se hace pesada:

```php
if ($dia == "lunes") { ... }
elseif ($dia == "martes") { ... }
elseif ($dia == "miercoles") { ... }
```

`switch` hace lo mismo de forma más ordenada:

```php
$dia = "martes";

switch ($dia) {
    case "lunes":
        echo "Spinning";
        break;
    case "martes":
        echo "Yoga";
        break;
    default:
        echo "No hay clase";
}
```

- `switch ($dia)` → "mira lo que vale `$dia`".
- `case "lunes":` → "si vale lunes, empieza aquí". Ojo: lleva **dos puntos `:`**, no `;`.
- `break;` → "**para y sal del switch**".
- `default:` → "si no coincide ningún case" (como el `else`).

### ⚠️ Sin `break`, se "cuela" en el siguiente

```php
$dia = "lunes";

switch ($dia) {
    case "lunes":
        echo "Spinning ";     // sin break...
    case "martes":
        echo "Yoga ";         // ...sigue ejecutando aquí
        break;
}
// Resultado: "Spinning Yoga "
```

PHP entra en el `case` que coincide y **ejecuta todo hacia abajo** hasta encontrar un `break`, sin volver a mirar los `case`.

### Agrupar casos (aprovechar que se cuela)

```php
switch ($dia) {
    case "sabado":
    case "domingo":
        echo "Fin de semana";
        break;
    default:
        echo "Día laborable";
}
```

> 📒
> - `switch` = comparar **una** variable con **valores fijos** (no rangos).
> - Cada `case` termina en `break;`. Sin `break` → se ejecuta también el siguiente.
> - `case` sin código seguidos = **mismo resultado para varios valores**.
> - `default` = el `else` del switch.
> - `switch` compara con `==` (flexible, no mira el tipo).

## 6. `match` (PHP 8): el switch moderno

```php
$clase = match ($dia) {
    "lunes", "miercoles" => "Spinning",
    "martes"             => "Yoga",
    default              => "No hay clase",
};
echo $clase;
```

Diferencias con `switch`:

| | `switch` | `match` |
|---|---|---|
| Compara con | `==` (flexible) | `===` (estricto) |
| `break` | Necesario | No existe, nunca se cuela |
| Devuelve un valor | No | **Sí** (se guarda en una variable) |
| Si no coincide nada y no hay `default` | No hace nada | **Error** (`UnhandledMatchError`) |
| Varios valores | `case` seguidos | Separados por comas |

> 📒
> - `match` **devuelve** un valor → `$resultado = match (...) { ... };` (¡con `;` al final!).
> - `valor => resultado`, separados por comas.
> - Estricto (`===`) y sin `break`.

## 7. Operador ternario: un `if/else` en una línea

```php
// Con if/else:
if ($cuotaPagada) {
    $mensaje = "Al día";
} else {
    $mensaje = "Pendiente";
}

// Con ternario:
$mensaje = $cuotaPagada ? "Al día" : "Pendiente";
```

Se lee: **condición `?` valor si true `:` valor si false**.

```
$cuotaPagada  ?  "Al día"  :  "Pendiente"
  ¿pagada?       sí →          no →
```

> 📒
> - `condición ? siTrue : siFalse`
> - Solo para elegir entre **dos valores** sencillos. Si hay más lógica, usa `if`.
> - No encadenes ternarios: se vuelve ilegible.

## 8. `??`: valor por defecto si no existe o es null

```php
$telefono = null;
echo $telefono ?? "Sin teléfono";   // Sin teléfono
```

`a ?? b` → "usa `a`; si **no existe** o es **null**, usa `b`".

Lo usarás muchísimo con formularios:

```php
$nombre = $_POST["nombre"] ?? "";   // si no han enviado nombre, cadena vacía
```

> 📒 `??` = "o, si no hay nada, esto otro". Evita el aviso *Undefined array key*.

## ✏️ Ejercicios 04-B

### Ejercicio 1 · `clase.php`

1. Crea `$dia` con un día de la semana, en minúsculas y sin acento (por ejemplo `"miercoles"`).
2. Con un `switch`, muestra en un `<p>` la clase de ese día:

| Día | Clase |
|---|---|
| lunes, miercoles | Spinning |
| martes | Yoga |
| jueves | Pilates |
| viernes | Zumba |
| cualquier otro | Gimnasio cerrado |

*Lunes y miércoles tienen la misma clase: agrúpalos.*

3. Pruébalo con `"lunes"`, `"miercoles"`, `"viernes"` y `"sabado"`.
4. **Experimento:** quita el `break` de **Yoga**, pon `$dia = "martes"` y mira qué sale. ¿Qué ha pasado y por qué? Después vuelve a ponerlo.

> **Conclusiones:**
> - Sin el `break` de Yoga, con "martes" sale **Yoga y Pilates**: entra en su `case`, ejecuta hacia abajo y no para hasta el `break` de Pilates.
> - `case "lunes": case "miercoles":` seguidos = mismo resultado para los dos.
> - El `break` del `default` (el último) es opcional: después ya no hay nada donde colarse. Ponerlo no hace daño.
> - `switch` distingue mayúsculas: `"Lunes"` no es `"lunes"` → cae en `default`.

### Ejercicio 2 · `abono.php` (`match`)

1. Crea `$tipoAbono` con uno de estos valores: `"mensual"`, `"trimestral"` o `"anual"`.
2. Con un **`match`**, guarda en `$precio` lo que cuesta:

| Abono | Precio |
|---|---|
| mensual | 30 |
| trimestral | 80 |
| anual | 300 |
| cualquier otro | 0 |

3. Muestra: *"El abono mensual cuesta 30€"* (con los valores de tus variables).
4. **Experimento:** quita la línea `default`, pon `$tipoAbono = "semanal"` y mira qué pasa. Apunta el error. Después vuelve a poner el `default`.

**Pregunta:** ¿qué diferencia hay con el `switch` cuando ningún valor coincide y no hay `default`?

> **Conclusiones:**
> - Sin `default` y con un valor no previsto: `Fatal error: Uncaught UnhandledMatchError: Unhandled match case 'semanal'`.
> - `switch` sin coincidencia **no hace nada**; `match` **da error**. Es **exhaustivo**: como siempre tiene que devolver un valor, si no encuentra ninguno no puede seguir.
> - Por eso, con datos que vienen del usuario, `match` siempre con `default`.

### Ejercicio 3 · `estado.php` (operador ternario)

1. Crea `$cuotaPagada = true;` y `$asistencias = 1;`
2. Con un **ternario**, guarda en `$estado` el texto `"Al día"` si la cuota está pagada o `"Pendiente"` si no. Muéstralo: *"Estado de la cuota: Al día"*.
3. Muestra *"Has venido 1 vez este mes"*, pero que diga **"vez"** si `$asistencias` es 1 y **"veces"** en cualquier otro caso. Usa un ternario **dentro** del `echo`, con concatenación.
4. Prueba con `$asistencias` = `1`, `0` y `5`, y con `$cuotaPagada = false`.

*Pista: dentro de una concatenación, el ternario va **entre paréntesis**: `"..." . ($condicion ? "a" : "b") . "..."`.*

**Pregunta:** reescribe en la libreta el paso 2 con un `if / else`. ¿Cuántas líneas ocupa cada versión?

> **Conclusiones:**
> - `$estado = $cuotaPagada ? "Al día" : "Pendiente";` → 1 línea frente a las 5 del `if / else`.
> - Para "vez/veces" la condición tiene que ser `== 1` (o mejor `=== 1`): **solo** el 1 es singular. Con algo como `<= 1`, el 0 diría "0 vez".
> - Truco: poner el espacio **dentro** del texto del ternario (`" vez"`) para no duplicar espacios.

### Ejercicio 4 · `perfil.php` (operador `??`)

1. Crea `$nombre = "Marc";` y `$apodo = null;`. **No** crees ninguna variable `$telefono`.
2. Muestra cada dato en un `<p>` usando `??` para dar un valor por defecto:
   - `$nombre` → si no hay, *"Anónimo"*
   - `$apodo` → si no hay, *"Sin apodo"*
   - `$telefono` → si no hay, *"Sin teléfono"*
3. **Experimento:** debajo, añade `echo $telefono;` **sin** `??`, y después otro `echo` con un `<p>` cualquiera. ¿Qué mensaje sale? ¿Se muestra el `<p>` de después?

**Pregunta:** compara este mensaje con el *Parse error* (Parte 01) y el *Fatal error* (Parte 03). ¿En qué se diferencia?

> **Conclusiones:**
> - ⚠️ El `.` va **antes** que el `??`. Sin paréntesis, `"<p>" . $telefono ?? "Sin teléfono"` se lee como `("<p>" . $telefono) ?? ...` → sale el Warning y se pierde el `</p>`.
> - Correcto: `"<p>" . ($telefono ?? "Sin teléfono") . "</p>"` (igual que el ternario: dentro de una concatenación, entre paréntesis).
> - Alternativa más legible: guardarlo antes → `$tel = $telefono ?? "Sin teléfono";`
>
> **La familia de errores de PHP:**
>
> | Tipo | Cuándo | Ejemplo | ¿Sigue la página? |
> |---|---|---|---|
> | **Parse error** | Al **leer** el archivo | Falta un `;` | ❌ No se ejecuta **nada** |
> | **Fatal error** | Al **ejecutar** esa línea | `"Total: " + 14.0` | ⛔ Se ejecuta lo de antes y **se para** ahí |
> | **Warning** | Al **ejecutar** esa línea | Variable que no existe | ✅ Avisa y **sigue** |

---

## 🧭 Resumen de la Parte 04: ¿qué uso en cada caso?

| Situación | Herramienta |
|---|---|
| Rangos o condiciones distintas (`>=`, `&&`...) | `if / elseif / else` |
| Varias comprobaciones que pueden cumplirse **a la vez** | varios `if` **separados** |
| Una variable comparada con valores **fijos** | `switch` (o mejor `match`) |
| Obtener un **valor** según otro valor, estricto | `match` |
| Elegir entre **dos** valores en una línea | ternario `? :` |
| Valor por defecto si la variable no existe o es `null` | `??` |

> 📒 Dentro de una concatenación, el ternario y el `??` van **siempre entre paréntesis**.
