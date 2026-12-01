# NF1 · Parte 05 — Bucles

Un **bucle** repite un bloque de código **mientras** se cumpla una condición. Sirve para no copiar la misma línea diez veces.

- **05-A:** `while` y `do...while`.
- **05-B:** `for`, `break` y `continue`.

*(El `foreach`, el bucle para recorrer listas, lo veremos en la Parte 06 con los arrays.)*

---

# 05-A · `while` y `do...while`

## 1. ¿Para qué sirve un bucle?

Sin bucle, para contar del 1 al 5:

```php
echo "<p>1</p>";
echo "<p>2</p>";
echo "<p>3</p>";
echo "<p>4</p>";
echo "<p>5</p>";
```

¿Y del 1 al 1000? Imposible copiarlo a mano. Con un bucle son **4 líneas**, cuente hasta 5 o hasta 1000.

> 📒 Bucle = repetir un bloque de código mientras una condición sea `true`. Cada repetición se llama **vuelta** (o **iteración**).

## 2. `while`: "mientras pase esto, repite"

```php
$i = 1;                 // 1. INICIO: desde dónde empiezo

while ($i <= 5) {       // 2. CONDICIÓN: ¿sigo?
    echo "<p>$i</p>";
    $i++;               // 3. CAMBIO: avanzo un paso
}
```

Resultado: 1, 2, 3, 4, 5 (cada uno en su `<p>`).

Se parece mucho al `if`, con una diferencia:

- `if` → si la condición es true, ejecuta el bloque **una vez**.
- `while` → si la condición es true, ejecuta el bloque y **vuelve arriba a preguntar otra vez**.

### Cómo lo lee PHP (traza)

Una **traza** es seguir el código vuelta a vuelta, apuntando cuánto vale cada variable. Es **la mejor forma de entender un bucle** y cae en los exámenes.

| Vuelta | `$i` al empezar | ¿`$i <= 5`? | Qué muestra | `$i` al acabar |
|---|---|---|---|---|
| 1 | 1 | true | 1 | 2 |
| 2 | 2 | true | 2 | 3 |
| 3 | 3 | true | 3 | 4 |
| 4 | 4 | true | 4 | 5 |
| 5 | 5 | true | 5 | 6 |
| — | 6 | **false** → sale | — | — |

Fíjate: cuando el bucle termina, `$i` vale **6**, no 5. Ha sumado 1 más y por eso la condición ha dado false.

> 📒 **Las 3 piezas de todo bucle:**
> 1. **Inicio:** la variable contador empieza en un valor (`$i = 1;`).
> 2. **Condición:** mientras sea true, se repite (`$i <= 5`).
> 3. **Cambio:** dentro del bucle, el contador avanza (`$i++`).
>
> Si falta una pieza, el bucle falla.

## 3. ⚠️ El bucle infinito

Si **olvidas el cambio** (`$i++`), `$i` vale 1 para siempre, la condición siempre es true y el bucle **nunca termina**:

```php
$i = 1;
while ($i <= 5) {
    echo "<p>$i</p>";
    // ← falta $i++
}
```

El navegador se queda cargando hasta que PHP se rinde (en XAMPP, a los 120 segundos):

```
Fatal error: Maximum execution time of 120 seconds exceeded
```

> 📒 **Bucle infinito** = la condición nunca llega a ser false. Causa típica: olvidar el `$i++`. Si la página se queda cargando sin parar, sospecha de un bucle.

## 4. Acumular dentro del bucle

Un bucle sirve para algo más que contar: puede **ir sumando** o **ir juntando texto** en cada vuelta.

```php
$dia = 1;
$minutosTotales = 0;          // el acumulador empieza en 0, FUERA del bucle

while ($dia <= 3) {
    $minutosTotales += 45;    // cada día entreno 45 minutos
    $dia++;
}

echo "Total: $minutosTotales minutos";   // Total: 135 minutos
```

> 📒 **Acumulador** = variable que se crea **antes** del bucle (a 0 o a `""`) y que **dentro** del bucle va creciendo con `+=` o `.=`.
> ⚠️ Si lo creas **dentro** del bucle, se pone a 0 en cada vuelta y pierdes lo acumulado.

## 5. `do...while`: primero hace, después pregunta

```php
$i = 10;

do {
    echo "<p>$i</p>";
    $i++;
} while ($i <= 5);     // ← ojo: lleva ; al final
```

Muestra **10**, aunque 10 no sea `<= 5`. ¿Por qué? Porque `do...while` **ejecuta primero** el bloque y **pregunta después**.

| | `while` | `do...while` |
|---|---|---|
| ¿Cuándo pregunta? | **Antes** de cada vuelta | **Después** de cada vuelta |
| Mínimo de vueltas | **0** (si la condición es false desde el principio) | **1** (siempre entra una vez) |
| Punto y coma | No lleva | `while (...);` **sí** lleva |

> 📒 `do...while` = se ejecuta **al menos una vez**. Se usa poco; lo normal es `while` o `for`.

## ✏️ Ejercicios 05-A

Todos en esta carpeta (`05_bucles/`).

### Ejercicio 1 · `series.php`

Un socio hace **4 series** de sentadillas, de **12 repeticiones** cada una.

1. Crea `$serie = 1;`, `$totalSeries = 4;`, `$repeticiones = 12;` y un acumulador `$totalRepeticiones = 0;`.
2. Con un `while`, muestra en un `<p>` por vuelta: *"Serie 1 de 4 completada"*, *"Serie 2 de 4 completada"*... hasta la 4.
3. Dentro del bucle, suma las repeticiones de esa serie a `$totalRepeticiones`.
4. **Después** del bucle (fuera de las llaves), muestra: *"¡Ejercicio terminado! Has hecho 48 repeticiones."*
5. Debajo, haz `var_dump($serie);`.

**Preguntas:**
- Antes de ejecutar, **predice** qué valor saldrá en el `var_dump($serie)`. ¿Has acertado? ¿Por qué ese valor?
- ¿Qué pasaría si escribieras `$totalRepeticiones = 0;` **dentro** del bucle, en vez de fuera?

> **Conclusiones:**
> - Al salir del bucle, `$serie` vale **5**: es el valor que hace la condición false (`5 <= 4`). El contador siempre acaba **un paso más allá** del último valor válido.
> - Con `$totalRepeticiones = 0;` **dentro** del bucle, se pondría a 0 al empezar cada vuelta, y al final valdría solo **12** (la última serie), no 48.
> - Si creas una variable como `$totalSeries`, **úsala**: `while ($serie <= $totalSeries)` y `"de $totalSeries"`. Así, para cambiar a 5 series, solo tocas una línea.

### Ejercicio 2 · `ahorro.php`

Hasta ahora sabíamos cuántas vueltas daría el bucle (4 series). Pero el `while` brilla cuando **no sabes** cuántas vueltas hará falta: repite **hasta que** pase algo.

Un socio quiere pagar la **cuota anual de 300€** y ahorra **45€ cada mes**. ¿Cuántos meses necesita?

1. Crea `$cuotaAnual = 300;`, `$ahorroMensual = 45;`, `$ahorrado = 0;` y `$meses = 0;`.
2. Con un `while`, mientras lo ahorrado **no llegue** a la cuota: suma el ahorro del mes, suma 1 a los meses y muestra *"Mes 1: llevas 45€"*, *"Mes 2: llevas 90€"*...
3. Después del bucle, muestra: *"Necesitas X meses. Te sobran Y€."* (los euros que sobran son lo ahorrado menos la cuota; calcúlalo tú).

**Preguntas:**
- Antes de ejecutar, haz en la libreta la **traza** (la tabla vuelta a vuelta). ¿Cuántos meses salen y cuánto sobra?
- **Sin ejecutarlo:** ¿qué pasaría si `$ahorroMensual` valiera `0`? ¿Por qué?

> **Conclusiones:**
> - Traza: 45, 90, 135, 180, 225, 270, 315 → **7 meses**, sobran **15€**.
> - La condición es `$ahorrado < $cuotaAnual` ("mientras **no llegue**"). Con `<=`, si un mes justo llegaras a 300€, haría **un mes de más**.
> - Con `$ahorroMensual = 0`, `$ahorrado` siempre vale 0, la condición siempre es true → **bucle infinito**. La variable de la condición **tiene que cambiar** dentro del bucle y **acercarse** a hacerla false.
> - `"Te sobran " . ($ahorrado - $cuotaAnual) . "€"`: en PHP 8 los paréntesis **no son obligatorios** aquí, porque `+ - * / %` se calculan **antes** que el `.`. En cambio, el ternario y el `??` van **después** del `.`, y ahí los paréntesis **sí** son obligatorios. Costumbre: ponerlos siempre, porque no cuestan nada y se lee mejor.

### Ejercicio 3 · `cuenta_atras.php`

Un bucle también puede ir **hacia atrás**, con `--`.

1. Crea `$segundos = 10;` y un acumulador de texto `$texto = "";`.
2. Con un `while`, recorre de **10 a 1**. En cada vuelta añade a `$texto` (con `.=`) el número seguido de `" · "`.
3. Después del bucle, añade `"¡YA!"` y muestra **una sola vez** en un `<p>`: *"10 · 9 · 8 · 7 · 6 · 5 · 4 · 3 · 2 · 1 · ¡YA!"*
4. Debajo, escribe el mismo bucle con **`do...while`**, pero empezando con `$segundos = 0;`, y muestra su resultado en otro `<p>`. Haz lo mismo con el `while` empezando también en 0.

**Preguntas:**
- ¿Cuál es la condición correcta del bucle: `$segundos > 0` o `$segundos >= 0`? ¿Qué cambia?
- Empezando en 0, ¿qué muestra el `while` y qué muestra el `do...while`? ¿Por qué son distintos?

> **Conclusiones:**
> - Bucle hacia atrás: inicio **alto**, cambio con `--`, condición con `>`. Con `$segundos <= 1` y empezando en 10, `10 <= 1` es false → **0 vueltas** y ningún error: el bucle simplemente no hace nada.
> - El acumulador se **llena dentro** del bucle y se **muestra fuera**. Con el `echo` dentro, el texto sale repetido y creciendo.
> - `> 0` frente a `>= 0`: con `>= 0` da **una vuelta de más** y sale `... 1 · 0 · ¡YA!`. La diferencia está siempre en el **valor límite**: haz la traza de la última vuelta.
> - Empezando en 0:
>
> | Bucle | Pregunta | Vueltas | Muestra |
> |---|---|---|---|
> | `while` | **antes**: `0 > 0` false | 0 | `¡YA!` |
> | `do...while` | **después**: `-1 > 0` false | 1 | `0 · ¡YA!` |
>
> - Para ver la diferencia entre dos versiones, cambia **solo una cosa** (aquí, el valor inicial) y deja el resto igual.
