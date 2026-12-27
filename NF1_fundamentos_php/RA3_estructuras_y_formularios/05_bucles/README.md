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

---

# 05-B · `for`, `break` y `continue`

## 6. `for`: las 3 piezas en una sola línea

Recuerda las 3 piezas de todo bucle: **inicio**, **condición** y **cambio**. En el `while` van en 3 sitios distintos. El `for` las junta en **una línea**, separadas por **punto y coma**:

```php
//    inicio    condición   cambio
for ($i = 1;   $i <= 5;    $i++) {
    echo "<p>$i</p>";
}
```

Hace **exactamente lo mismo** que este `while`:

```php
$i = 1;                  // inicio
while ($i <= 5) {        // condición
    echo "<p>$i</p>";
    $i++;                // cambio
}
```

### Cómo lo lee PHP

```
1. Ejecuta el INICIO        ($i = 1)          ← solo UNA vez, al principio
2. Comprueba la CONDICIÓN   ($i <= 5)         → si es false, sale
3. Ejecuta el BLOQUE        (echo ...)
4. Ejecuta el CAMBIO        ($i++)
5. Vuelve al paso 2
```

Fíjate: el cambio (`$i++`) se ejecuta **al final** de cada vuelta, **después** del bloque, aunque se escriba arriba.

> 📒
> - `for (inicio; condición; cambio) { ... }`
> - Dentro del paréntesis van **dos `;`**, no tres. Después del `)` **no** va `;`.
> - Ventaja: es **imposible olvidar el `$i++`**, porque está en la misma línea.

### `for` o `while`: ¿cuál uso?

| Uso | Cuándo | Ejemplo |
|---|---|---|
| `for` | **Sé cuántas vueltas** voy a dar | 4 series, 7 días, del 1 al 10 |
| `while` | **No sé cuántas vueltas**: repito **hasta que** pase algo | Ahorrar hasta llegar a 300€ |

> 📒 Sé cuántas vueltas → `for`. Repito hasta que pase algo → `while`.

### Otras formas de contar

```php
for ($i = 10; $i >= 1; $i--) { ... }     // hacia atrás: 10, 9, ... 1
for ($i = 0; $i <= 20; $i += 5) { ... }  // de 5 en 5: 0, 5, 10, 15, 20
```

## 7. `break`: salir del bucle ya

`break` **corta el bucle** en ese momento, aunque la condición siga siendo true. Ya lo conoces del `switch`: allí también significa "sal de aquí".

```php
for ($dia = 1; $dia <= 7; $dia++) {
    if ($dia == 4) {
        echo "<p>Día $dia: lesión. Se acaba la semana.</p>";
        break;                   // sale del for: los días 5, 6 y 7 no se ejecutan
    }
    echo "<p>Día $dia: entreno</p>";
}
```

Muestra los días 1, 2 y 3 como entreno, y el 4 con la lesión. Después, nada más.

> 📒 `break` = **salir del bucle** inmediatamente. Lo de después del `break` (y las vueltas que quedaban) no se ejecuta.

## 8. `continue`: saltar esta vuelta

`continue` **se salta el resto de esta vuelta** y pasa a la **siguiente**. El bucle **no** se acaba.

```php
for ($dia = 1; $dia <= 7; $dia++) {
    if ($dia == 3) {
        continue;                // el día 3 no se muestra, pero sigue con el 4
    }
    echo "<p>Día $dia: entreno</p>";
}
```

Muestra los días 1, 2, 4, 5, 6 y 7.

> 📒
> | | ¿Qué hace? | ¿Sigue el bucle? |
> |---|---|---|
> | `break` | Sale del bucle | ❌ No, se acaba |
> | `continue` | Se salta **esta** vuelta | ✅ Sí, sigue con la siguiente |
>
> Los dos van casi siempre **dentro de un `if`**: sin `if`, se ejecutarían en la primera vuelta.

⚠️ Cuidado con `continue` dentro de un **`while`**: si el `$i++` va **después** del `continue`, nunca se ejecuta en esa vuelta y tienes un **bucle infinito**. En el `for` no pasa, porque el cambio está en la cabecera.

## 9. Bucles que generan HTML

Un bucle puede generar trozos de página. Esto lo usaremos mucho con formularios:

```php
echo "<select name='edad'>";
for ($edad = 16; $edad <= 20; $edad++) {
    echo "<option value='$edad'>$edad años</option>";
}
echo "</select>";
```

Genera un desplegable con 5 opciones (16 a 20 años) sin escribirlas a mano.

> 📒 Lo que va **antes** y **después** del bucle (`<select>`, `</select>`) sale **una vez**. Lo de **dentro**, una vez **por vuelta**.

## ✏️ Ejercicios 05-B

### Ejercicio 1 · `plan.php`

Plan de entrenamiento de una semana.

1. Con un `for`, recorre los días del **1 al 7** y muestra un `<p>` por día: *"Día 1: Brazo"*, *"Día 2: Pierna"*...
2. Los días **pares** son de *Pierna* y los **impares** de *Brazo*. Usa `%` (Parte 03) y el **ternario** (Parte 04) para decidirlo.
3. Debajo, escribe **el mismo plan con un `while`** y comprueba que sale igual.

**Preguntas:**
- ¿Cuántas líneas ocupa cada versión? ¿Cuál es mejor para este caso y por qué?
- En el `while`, ¿qué pasa si pones el `$dia++` **antes** del `echo` en vez de después? Predice primero y después pruébalo.

> **Conclusiones:**
> - El ternario dentro de la concatenación, entre paréntesis: `"Día " . $i . ": " . ($i % 2 == 0 ? "Pierna" : "Brazo")`. Con el ternario, 3 líneas; con `if/else`, 7.
> - Para 7 días (vueltas conocidas), mejor `for`: las 3 piezas en una línea y no se puede olvidar el `$i++`.
> - Con el `$dia++` **antes** del `echo` salen los días **2 al 8**: no solo falta el 1, también **sobra el 8**. En la última vuelta, `$dia` vale 7, pasa la condición, sube a 8 y se muestra. En el `while`, el **orden** dentro del bloque importa.
> - Nombres de contador: `$i` es lo habitual en un `for` corto, pero un nombre con significado (`$dia`) se lee mejor que `$x` o `$y`.

### Ejercicio 2 · `horario.php` (`continue` y HTML)

El gimnasio abre de **8 a 21 h**, pero cierra de **14 a 15 h** para comer.

1. Con un `for`, genera un desplegable `<select name="hora">` con una `<option>` por hora: *"08:00"*, *"09:00"*... hasta *"21:00"*.
2. Usa **`continue`** para saltarte las **14** y las **15** (en **una sola** condición).
3. Debajo del desplegable, muestra cuántas horas hay disponibles con un **contador** que vaya sumando dentro del bucle.

*Pista: para que salga "08:00" y no "8:00", puedes comprobar si la hora es menor que 10 y añadir el "0" delante con el ternario.*

**Preguntas:**
- ¿Cuántas horas disponibles salen? Predice primero.
- Si pones el contador **antes** del `if` con el `continue`, ¿qué número sale? ¿Por qué?

> **Conclusiones:**
> - Formato con cero delante: `$texto = ($h < 10 ? "0" . $h : $h) . ":00";` → 8 da `"08:00"` y 16 da `"16:00"`.
> - Comillas dentro de un texto: lo fácil son **simples dentro de dobles** (`"<option value='$h'>"`). También se puede **escapar** con `\"`, pero se lee peor.
> - De 8 a 21 son 14 horas; sin la 14 y la 15 quedan **12**.
> - `continue` solo se salta **lo que viene después** de él. Con el contador **antes** del `if`, las horas saltadas ya se han contado y sale **14**.

### Ejercicio 3 · `saldo.php` (`break`)

Un socio tiene **100€** de saldo en su tarjeta y quiere reservar hasta **10 clases** de **15€** cada una.

1. Crea `$saldo = 100;`, `$precioClase = 15;` y un contador `$reservadas = 0;`.
2. Con un `for` de la clase **1 a la 10**, en cada vuelta:
   - Si el saldo **no llega** para pagar la clase, muestra *"Clase X: saldo insuficiente (te quedan Y€)"* y **sal del bucle con `break`**.
   - Si llega, resta el precio, suma 1 a las reservadas y muestra *"Clase X reservada. Te quedan Y€"*.
3. Después del bucle, muestra: *"Has reservado N clases."*

**Preguntas:**
- Antes de ejecutar, haz la traza: ¿cuántas clases se reservan y cuánto sobra?
- ¿Qué pasaría si **primero** restaras el precio y **después** comprobaras el saldo? Predice qué saldo saldría en la última clase.
- ¿Qué pasaría si quitaras el `break`? ¿Seguiría reservando clases?

> **Conclusiones:**
> - Traza: 85, 70, 55, 40, 25, 10 → **6 clases**, sobran **10€**. La 7 da "saldo insuficiente" y el `break` corta.
> - "Tener suficiente" es `$saldo >= $precioClase`: con 15€ justos **sí** se puede pagar (valor límite).
> - Primero **comprobar**, después **actuar**. Si restas antes de comprobar, en la clase 7 el saldo queda en **−5€**.
> - Sin el `break` no se reservan más clases (el saldo sigue en 10€), pero el aviso sale **4 veces** (clases 7 a 10). El `break` evita **vueltas inútiles**.
> - El resumen final ("Has reservado 6 clases") va **fuera** del bucle, después de la `}` que lo cierra. Dentro, saldría una vez por vuelta.

---

## 🧭 Resumen de la Parte 05

| Quiero... | Uso |
|---|---|
| Repetir sabiendo **cuántas vueltas** | `for` |
| Repetir **hasta que** pase algo | `while` |
| Que se ejecute **al menos una vez** | `do...while` |
| **Salir** del bucle ya | `break` |
| **Saltarme** esta vuelta y seguir | `continue` |
| Ir sumando o juntando texto | **acumulador**, creado **antes** del bucle |

> 📒 **Errores típicos con bucles:**
> - Olvidar el `$i++` → **bucle infinito**.
> - Condición al revés (`<=` contando hacia atrás) → **0 vueltas**, sin error.
> - `>` frente a `>=` → una vuelta **de más o de menos**: mira el **valor límite**.
> - El acumulador **dentro** del bucle → se reinicia en cada vuelta.
> - Un `echo` de resumen **dentro** del bucle → sale repetido.
> - Ante la duda: **haz la traza**, sobre todo de la **primera** y la **última** vuelta.
