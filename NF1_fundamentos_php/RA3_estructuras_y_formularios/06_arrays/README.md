# NF1 · Parte 06 — Arrays

Hasta ahora, cada variable guardaba **un solo valor**. Un **array** guarda **una lista de valores** en una sola variable.

- **06-A:** arrays indexados (listas numeradas) y `foreach`.
- **06-B:** arrays asociativos (con nombre en cada casilla) y arrays de arrays.

*(Los arrays son la base de todo lo que viene: formularios (`$_POST` es un array), sesiones (`$_SESSION`), resultados de la base de datos (NF3) y JSON (NF4).)*

---

# 06-A · Arrays indexados y `foreach`

## 1. ¿Qué es un array?

Imagina que quieres guardar las clases del gimnasio. Sin arrays:

```php
$clase1 = "Spinning";
$clase2 = "Yoga";
$clase3 = "Pilates";
```

¿Y si son 50 clases? 50 variables. Con un array, **una sola variable** guarda toda la lista:

```php
$clases = ["Spinning", "Yoga", "Pilates"];
```

Piénsalo como una **caja con compartimentos numerados**:

```
$clases
┌────────────┬────────────┬────────────┐
│ "Spinning" │   "Yoga"   │ "Pilates"  │
└────────────┴────────────┴────────────┘
      0            1            2          ← ÍNDICE (posición)
```

> 📒
> - **Array** = variable que guarda **una lista** de valores.
> - Se crea con **corchetes** `[ ]` y los valores separados por **comas**.
> - Cada valor tiene un **índice** (su posición).
> - ⚠️ **El primer índice es 0**, no 1.

## 2. Leer un valor: `$array[índice]`

```php
echo $clases[0];    // Spinning
echo $clases[1];    // Yoga
echo $clases[2];    // Pilates
```

Dentro de comillas dobles también funciona:

```php
echo "Hoy toca $clases[1]";    // Hoy toca Yoga
```

### ⚠️ Índice que no existe

```php
echo $clases[5];
```

```
Warning: Undefined array key 5
```

Es un **Warning** (avisa y sigue), igual que con una variable que no existe. **Array key** significa "índice" o "clave".

> 📒 Con 3 valores, los índices son **0, 1 y 2**. El último índice es siempre **el total menos 1**. Pedir uno que no existe → `Warning: Undefined array key`.

## 3. ¿Cuántos hay? `count()`

```php
echo count($clases);    // 3
```

> 📒 `count($array)` → cuántos elementos tiene. El último índice es `count($array) - 1`.

## 4. Añadir, cambiar y ver el array

```php
$clases[] = "Zumba";        // AÑADIR al final (corchetes vacíos)
$clases[1] = "Body Pump";   // CAMBIAR el valor del índice 1 (Yoga se pierde)
```

### Ver todo el array: `print_r` y `var_dump`

`echo` **no sirve** para un array entero:

```php
echo $clases;    // Warning: Array to string conversion → muestra la palabra "Array"
```

Para ver el contenido, mientras programas, usa:

```php
print_r($clases);
```

```
Array
(
    [0] => Spinning
    [1] => Body Pump
    [2] => Pilates
    [3] => Zumba
)
```

`var_dump($clases)` muestra lo mismo pero además el **tipo** y la **longitud** de cada valor.

> 📒
> - `$array[] = valor;` → añade **al final**.
> - `$array[1] = valor;` → **cambia** el de esa posición.
> - `print_r($array)` → ver el array (más limpio). `var_dump($array)` → con tipos.
> - `echo` de un array entero → Warning y sale "Array".
> - Truco: `echo "<pre>"; print_r($array); echo "</pre>";` → en el navegador sale ordenado, con sus saltos de línea.

## 5. Recorrer un array con `for`

Como los índices van de 0 a `count - 1`, un `for` puede recorrerlo:

```php
for ($i = 0; $i < count($clases); $i++) {
    echo "<p>$i: $clases[$i]</p>";
}
```

Fíjate: empieza en **0** y la condición es **`<`** (no `<=`). Con 4 clases, `$i` va de 0 a 3.

## 6. `foreach`: el bucle de los arrays

Recorrer arrays es tan habitual que PHP tiene un bucle **solo para eso**:

```php
foreach ($clases as $clase) {
    echo "<p>$clase</p>";
}
```

Se lee: *"para cada elemento de `$clases`, llámalo `$clase` y haz esto"*.

- En cada vuelta, `$clase` vale **el siguiente elemento**: primero "Spinning", después "Body Pump"...
- **No hay** inicio, ni condición, ni `$i++`: el `foreach` va solo del primero al último. **Imposible** el bucle infinito o pasarse de índice.

### ¿Y si necesito también la posición?

```php
foreach ($clases as $indice => $clase) {
    echo "<p>$indice: $clase</p>";    // 0: Spinning, 1: Body Pump...
}
```

> 📒
> - `foreach ($array as $valor) { ... }` → recorre **todos** los valores.
> - `foreach ($array as $indice => $valor) { ... }` → además, la posición.
> - Nombre típico: array en **plural** (`$clases`), elemento en **singular** (`$clase`).
> - Para recorrer arrays, **siempre `foreach`**. El `for` solo si necesitas algo especial (ir de 2 en 2, al revés...).

## 7. Funciones útiles de arrays

PHP ya trae hechas muchas operaciones con arrays. Las más usadas:

| Función | Qué hace | Ejemplo | Resultado |
|---|---|---|---|
| `count($a)` | Cuántos elementos hay | `count($clases)` | `3` |
| `in_array($valor, $a)` | ¿Está este valor en el array? → bool | `in_array("Yoga", $clases)` | `true` |
| `array_sum($a)` | Suma de todos | `array_sum([60, 65, 70])` | `195` |
| `max($a)` / `min($a)` | El mayor / el menor | `max([60, 75, 70])` | `75` |
| `sort($a)` | Ordena de menor a mayor (o alfabéticamente) | `sort($clases);` | cambia el array |
| `implode($sep, $a)` | Array → **texto**, unido con el separador | `implode(", ", $clases)` | `"Pilates, Spinning, Yoga"` |
| `explode($sep, $texto)` | Texto → **array**, cortando por el separador | `explode(",", "Lunes,Martes")` | `["Lunes", "Martes"]` |

⚠️ Dos detalles:
- `in_array` distingue mayúsculas: `in_array("yoga", ...)` con "Yoga" en el array da **false**.
- `sort` **no devuelve** el array ordenado: **cambia el original**. Se escribe `sort($clases);` solo, **no** `$clases = sort($clases);` (eso guardaría `true` y perderías el array).

> 📒
> - `in_array` → ¿está? (muy usado para validar formularios).
> - `implode` → de array a texto. `explode` → de texto a array. Son opuestos.
> - `sort($a);` cambia el array; no se asigna.
> - Saber hacerlo **a mano** con `foreach` (como el máximo) es lo que demuestra que entiendes los bucles; en un proyecto real, usa la función.

## ✏️ Ejercicios 06-A

Todos en esta carpeta (`06_arrays/`).

### Ejercicio 1 · `clases.php`

1. Crea un array `$clases` con 4 clases del gimnasio: *Spinning, Yoga, Pilates, Crossfit*.
2. Muestra en un `<p>`: *"La primera clase es Spinning y la última es Crossfit"*, leyendo los valores del array por su índice.
3. Muestra cuántas clases hay con `count()`.
4. Añade *"Zumba"* al final y cambia *"Yoga"* por *"Body Pump"*. Haz un `print_r` dentro de un `<pre>` para comprobarlo.
5. Con un `foreach`, muestra la lista en una `<ul>`, con un `<li>` por clase.

**Preguntas:**
- Después de añadir Zumba, ¿la frase *"la última es..."* del paso 2 sigue siendo correcta? ¿Cómo leerías **siempre** el último elemento, aunque el array crezca? *(Pista: `count`.)*
- ¿Qué sale si haces `echo $clases;`? ¿Y `echo $clases[10];`? ¿Son el mismo tipo de error?

> **Conclusiones:**
> - **Siempre el último**, aunque el array crezca: `$clases[count($clases) - 1]`. Con 4 clases es el índice 3; con 5, el 4.
> - `echo $clases;` → `Warning: Array to string conversion` (sale "Array"). `echo $clases[10];` → `Warning: Undefined array key 10`. Los dos son **Warnings** (avisan y siguen), pero por causas distintas: el primero intenta mostrar una lista entera como texto; el segundo pide una casilla que no existe.
> - Para cambiar un valor **sin saber su posición**, se recorre el array buscándolo:
>   ```php
>   foreach ($clases as $indice => $clase) {
>       if ($clase === "Yoga") {
>           $clases[$indice] = "Body Pump";   // se cambia en el ARRAY, usando el índice
>       }
>   }
>   ```
>   ⚠️ Escribir `$clase = "Body Pump";` **no** cambia el array: `$clase` es una **copia** del valor.
> - Se puede abrir y cerrar PHP para mezclar con HTML: `<ul> <?php foreach (...) { ... } ?> </ul>`.

### Ejercicio 2 · `pesos.php` (acumular con `foreach`)

Un socio apunta los kilos que levanta en press de banca cada día de la semana.

1. Crea `$pesos = [60, 65, 70, 62.5, 75];`
2. Con un `foreach`, muestra cada día: *"Día 1: 60 kg"*, *"Día 2: 65 kg"*... *(Ojo: el índice empieza en 0, pero los días en 1.)*
3. En el **mismo** `foreach`, calcula con acumuladores:
   - el **total** de kilos de la semana;
   - cuántos días ha levantado **70 kg o más**.
4. Después del bucle, muestra el total, la **media** (total entre número de días, usando `count`) y los días de 70 kg o más.
5. **Reto:** encuentra el peso **máximo** con el `foreach`, sin usar funciones de PHP. *(Pista: guarda en `$maximo` el primer peso y, en cada vuelta, si el peso es mayor que `$maximo`, cámbialo.)*

**Preguntas:**
- Predice el total y la media antes de ejecutar.
- Si añades un sexto día con `$pesos[] = 80;`, ¿qué tienes que cambiar del resto del código para que todo siga siendo correcto?

> **Conclusiones:**
> - Total **332.5 kg**, media **66.5 kg**, 2 días de 70 kg o más, máximo **75 kg**.
> - ❌ Media con el contador del bucle: `$totalKilos / $dia` divide entre **6**, porque el contador acaba **un paso más allá**. ✅ Con `count($pesos)` siempre es el número real de elementos.
> - ❌ Máximo con `$maximo = $peso;` **dentro** del bucle: lo machaca en cada vuelta y siempre sale **el último**. Funcionaba por casualidad porque el 75 era el último. ✅ Se asigna solo dentro del `if`.
> - `$maximo` debe empezar con el **primer elemento** (`$pesos[0]`). Empezar en 0 funciona con pesos, pero fallaría si todos los valores fueran negativos (temperaturas bajo cero: el máximo saldría 0).
> - Un resultado correcto **no siempre** es código correcto: prueba con otros datos (el mayor al principio, en medio, al final).
> - Con `foreach` y `count`, añadir un día más **no obliga a cambiar nada**: el código se adapta solo al tamaño del array.

### Ejercicio 3 · `inscripciones.php` (funciones de arrays)

En los formularios, a veces los datos llegan como **un texto** separado por comas. Vamos a convertirlo en array y trabajar con él.

1. Crea `$texto = "Yoga,Spinning,Pilates,Crossfit";`
2. Conviértelo en un array `$clases` con `explode` y muéstralo con `print_r` dentro de un `<pre>`.
3. Con `in_array`, comprueba si se ofrece *"Pilates"* y si se ofrece *"Zumba"*, y muestra para cada una *"Sí tenemos Pilates"* o *"No tenemos Zumba"*. *(Usa el ternario.)*
4. Ordena el array alfabéticamente con `sort`.
5. Muéstralo en una sola línea con `implode`, separado por `" | "`: *"Crossfit | Pilates | Spinning | Yoga"*.
6. Vuelve a `pesos.php` (o copia el array aquí) y calcula el total y el máximo con **`array_sum`** y **`max`**. ¿Coinciden con los de tu `foreach`?

**Preguntas:**
- ¿Qué devuelve `in_array("pilates", $clases)` (en minúscula)? ¿Por qué?
- ¿Qué pasa si escribes `$clases = sort($clases);`? Pruébalo con un `var_dump($clases)` después.

> **Conclusiones:**
> - `explode(",", $texto)` → `["Yoga", "Spinning", "Pilates", "Crossfit"]`. `sort` lo deja `Crossfit, Pilates, Spinning, Yoga`.
> - `implode` pega **exactamente** el separador que le das: con `"|"` sale `Crossfit|Pilates|Spinning|Yoga`; con `" | "`, con espacios. Lo mismo que con `.=`: los espacios los pones tú.
> - `array_sum` y `max` dan lo mismo que el `foreach`: **332.5** y **75**.
> - `in_array("pilates", ...)` → **false**: distingue mayúsculas. ⚠️ El mensaje "No tenemos Pilates" sería **mentira** para el usuario: sí lo tenemos, escrito de otra forma. Con datos de formularios, antes de comparar hay que **normalizar** el texto (lo veremos en la Parte 10).
> - `$clases = sort($clases);` → `var_dump` da `bool(true)`: `sort` ordena el array original y **devuelve true**. Al asignarlo, **pierdes el array**.

---

# 06-B · Arrays asociativos y arrays de arrays

## 8. Array asociativo: casillas con nombre

En un array indexado, las casillas se llaman 0, 1, 2... Para guardar **los datos de un socio** eso es confuso: ¿qué era `$socio[1]`, la edad o el email?

En un **array asociativo**, cada casilla tiene un **nombre** (la **clave**) que tú eliges:

```php
$socio = [
    "nombre" => "Marc",
    "edad"   => 35,
    "pagada" => true,
];
```

```
$socio
┌──────────┬──────────┬──────────┐
│  "Marc"  │    35    │   true   │
└──────────┴──────────┴──────────┘
  "nombre"    "edad"    "pagada"      ← CLAVE (en vez de 0, 1, 2)
```

> 📒
> - **Clave** `=>` **valor**. La flecha `=>` se lee "vale".
> - Las claves son textos, entre comillas.
> - Se escribe **una clave por línea** para que se lea bien. La coma después del último elemento es opcional.
> - Indexado → posición (`[0]`). Asociativo → nombre (`["edad"]`).

## 9. Leer, cambiar y añadir

```php
echo $socio["nombre"];          // Marc
$socio["edad"] = 36;            // CAMBIAR (la clave ya existe)
$socio["email"] = "m@gym.com";  // AÑADIR (la clave no existía)
```

Funciona igual que una variable: si la clave **existe**, se cambia; si **no existe**, se crea.

### ⚠️ Dentro de comillas dobles

```php
echo "Hola " . $socio["nombre"];      // ✅ concatenando (lo más claro)
echo "Hola {$socio['nombre']}";       // ✅ entre llaves { }
echo "Hola $socio['nombre']";         // ❌ Parse error
```

> 📒 Para meter un valor de un array asociativo en un texto: **concatenar** (lo más seguro) o rodearlo de **llaves** `{$socio['nombre']}`.

### Clave que no existe

```php
echo $socio["telefono"];                     // Warning: Undefined array key "telefono"
echo $socio["telefono"] ?? "Sin teléfono";   // ✅ Sin teléfono
isset($socio["telefono"]);                   // false → ¿existe (y no es null)?
```

> 📒 Antes de leer una clave que **quizá no exista**: `??` para un valor por defecto, o `isset()` para preguntar. **Esto se usa siempre con formularios** (`$_POST["nombre"] ?? ""`).

## 10. Recorrer un asociativo: `foreach` con clave

```php
foreach ($socio as $clave => $valor) {
    echo "<p>$clave: $valor</p>";
}
```

```
nombre: Marc
edad: 36
pagada: 1        ← true se muestra como 1 (Parte 03)
email: m@gym.com
```

Es el mismo `foreach ($array as $indice => $valor)` de la 06-A: ahora, en vez de un número, `$clave` es el **nombre** de la casilla.

## 11. Arrays de arrays: una lista de socios

Un socio es un array asociativo. **Varios socios** son un array indexado **de** arrays asociativos:

```php
$socios = [
    ["nombre" => "Marc",  "edad" => 35, "cuota" => 30],
    ["nombre" => "Laura", "edad" => 28, "cuota" => 80],
    ["nombre" => "Pau",   "edad" => 62, "cuota" => 30],
];
```

```
$socios
  [0] → ["nombre" => "Marc",  "edad" => 35, "cuota" => 30]
  [1] → ["nombre" => "Laura", "edad" => 28, "cuota" => 80]
  [2] → ["nombre" => "Pau",   "edad" => 62, "cuota" => 30]
```

Para leer un dato: **primero la posición, después la clave**:

```php
echo $socios[1]["nombre"];    // Laura
```

Y para recorrerlos, un `foreach` donde **cada vuelta es un socio entero**:

```php
foreach ($socios as $socio) {
    echo "<p>" . $socio["nombre"] . " tiene " . $socio["edad"] . " años</p>";
}
```

> 📒
> - Array de arrays = **una lista** (indexado) **de fichas** (asociativos). Es como una **tabla**: cada fila es un socio y cada clave es una columna.
> - `$socios[1]["nombre"]` → fila 1, columna "nombre".
> - ⭐ **Es exactamente lo que devuelve la base de datos** en NF3 (`fetchAll`) y lo que trae un JSON en NF4. Si dominas esto, tienes media NF3 hecha.

## ✏️ Ejercicios 06-B

### Ejercicio 1 · `ficha_socio.php`

1. Crea un array asociativo `$socio` con estas claves: `nombre`, `edad`, `actividad`, `cuota` (con decimales) y `activo` (bool, `true`). Una clave por línea.
2. Muestra una ficha con un `<h2>` con el nombre y debajo un `<p>` por dato: *"Edad: 35 años"*, *"Actividad: Spinning"*, *"Cuota: 29.90€"*... Usa **concatenación**.
3. El socio cumple años: **suma 1** a la edad con `++`. Añade una clave nueva, `telefono`.
4. Con un `foreach ($socio as $clave => $valor)`, muestra todos los datos en una `<ul>` con un `<li>` por dato: *"edad: 36"*.
5. Muestra el email con `??`, sin haber creado nunca la clave `email`: *"Email: no indicado"*.

**Preguntas:**
- En el paso 4, ¿qué sale para la clave `activo`? ¿Por qué? ¿Cómo harías que saliera *"Sí"*? *(Pista: Parte 04.)*
- ¿Qué pasa si escribes `echo "Hola $socio['nombre']";`? ¿Qué tipo de error es?

> **Conclusiones:**
> - Para que un bool salga como texto: ternario → `($socio["activo"] ? "Sí" : "No")`. Dentro del `foreach`, un `if ($clave === "activo")` permite tratar esa clave de forma especial.
> - `29.90` se muestra como `29.9`: los float **pierden los ceros finales**. Para precios: `number_format($precio, 2)` → `"29.90"`; en formato español, `number_format($precio, 2, ",", ".")` → `"29,90"`.
> - Los **teléfonos se guardan como texto** (`"666666666"`), no como número: un número que empieza por 0 se interpreta como **octal** (`0612345670` → `103402424`) o da Parse error, y `"+34 666..."` no es un número.
> - `??` solo sustituye el valor, no el texto que lo rodea: `"Email: " . ($socio["email"] ?? "no indicado")`. Así, si el email existe, también sale con su etiqueta.
> - Dentro de una `<ul>` solo puede haber `<li>`: el `<hr>` y el email van **fuera**.
> - `echo "Hola $socio['nombre']";` → **Parse error**. Lo correcto es `{$socio['nombre']}`. ⚠️ `${socio['nombre']}` funciona, pero está **obsoleto** desde PHP 8.2 (`Deprecated: Using ${var} in strings is deprecated`).

### Ejercicio 2 · `socios.php` (array de arrays)

1. Crea `$socios`, un array con **4 socios**. Cada uno es un array asociativo con `nombre`, `edad`, `cuota` y `activo`. Que al menos uno sea mayor de 60 y otro esté inactivo.
2. Muestra sin bucle: *"La cuota de Laura es 80€"*, leyendo directamente `$socios[posición]["clave"]`.
3. Con un `foreach`, muestra los socios en una **tabla HTML** (`<table>`): una fila de cabecera (`<th>`) con *Nombre, Edad, Cuota, Estado* y una fila (`<tr>`) por socio. En *Estado* debe salir *"Activo"* o *"Inactivo"*.
4. En el **mismo** `foreach`, calcula con acumuladores el **total de cuotas** de los socios **activos** y **cuántos** socios activos hay.
5. Debajo de la tabla, muestra: *"Socios activos: X. Ingresos del mes: Y€"* (con tus números).
6. Añade un quinto socio con `$socios[] = [...]` **antes** del `foreach`. ¿Tienes que tocar algo más?

**Preguntas:**
- ¿Qué sale con `echo $socios[1];`? ¿Por qué?
- Si en un socio olvidas la clave `cuota`, ¿qué pasa en la tabla? ¿Cómo lo evitarías? *(Pista: 06-B, sección 9.)*

> **Conclusiones:**
> - `$socios[2]["nombre"]` → primero la **posición** (fila), después la **clave** (columna).
> - Cabecera automática: `foreach ($socios[0] as $clave => $valor)` recorre el primer socio y usa sus **claves** como nombres de columna.
> - **`foreach` dentro de `foreach`** (bucles anidados): el de fuera recorre los **socios** (filas) y el de dentro, los **datos** de cada socio (celdas).
> - Los acumuladores van en el `foreach` de **socios**, no en el de celdas: allí se sumarían una vez por cada celda.
> - Dentro del bucle, el socio es un array asociativo: `$valor["activo"]`, `$valor["cuota"]`.
> - Con `$socios[] = [...]` antes del bucle, la tabla y los totales se actualizan **solos**.
> - `echo $socios[1];` → `Warning: Array to string conversion`: `$socios[1]` es el socio **entero**, no un dato.
> - Si falta una clave en un socio: a esa fila le falta una celda y `$valor["cuota"]` da `Warning: Undefined array key`. Se evita con `$valor["cuota"] ?? 0`.

---

## 🧭 Resumen de la Parte 06

| Quiero... | Escribo |
|---|---|
| Una lista | `$clases = ["Yoga", "Pilates"];` |
| Una ficha con nombres | `$socio = ["nombre" => "Marc", "edad" => 35];` |
| Una lista de fichas (tabla) | `$socios = [ [...], [...] ];` |
| Leer | `$clases[0]` · `$socio["nombre"]` · `$socios[1]["nombre"]` |
| Añadir al final | `$clases[] = "Zumba";` |
| Añadir/cambiar una clave | `$socio["email"] = "...";` |
| Cuántos hay | `count($array)` |
| Recorrer | `foreach ($array as $valor)` · `foreach ($array as $clave => $valor)` |
| Clave que quizá no existe | `$socio["email"] ?? "no indicado"` · `isset($socio["email"])` |
| Ver el array (depurar) | `echo "<pre>"; print_r($array); echo "</pre>";` |

> 📒 **Errores típicos con arrays:**
> - El primer índice es **0**; el último, `count - 1`.
> - `echo $array;` → `Array to string conversion`. Para ver un array: `print_r`.
> - Clave o índice que no existe → `Undefined array key`. Usa `??` o `isset`.
> - `"$socio['nombre']"` → Parse error. Usa `{$socio['nombre']}` o concatena.
> - En un `foreach`, `$valor` es una **copia**: para cambiar el array, usa `$array[$clave]`.
> - `sort($array);` sin asignar.
