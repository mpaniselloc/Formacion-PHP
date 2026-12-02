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
