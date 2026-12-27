# RA2 · PHP integrado en HTML — Solucionario

> Respuestas de [preguntas/RA2.md](../preguntas/RA2.md), con la misma numeración.

## A · Tipo test

**1.** ¿Qué hace `<?= $nombre ?>`?

✅ **c)** Muestra el valor de `$nombre`, igual que `<?php echo $nombre; ?>`

Es la forma corta de `echo`, muy cómoda dentro del HTML.

**2.** ¿Cómo empieza siempre el nombre de una variable en PHP?

✅ **c)** Con `$`

Después del `$` va una letra o un guion bajo, nunca un número: `$1socio` no es válido.

**3.** ¿Qué diferencia hay entre `==` y `===`?

✅ **b)** `===` compara valor y tipo; `==` convierte los tipos antes de comparar

`"5" == 5` es `true`, pero `"5" === 5` es `false` porque uno es texto y el otro entero.

**4.** ¿Qué operador une dos cadenas en PHP?

✅ **b)** El punto `.`

En PHP `+` siempre es una suma. Es un error típico si vienes de JavaScript.

**5.** ¿De qué tipo es el resultado de `10 / 4`?

✅ **b)** `float`

Vale 2.5. La división devuelve `int` solo cuando los dos son enteros y el resultado es exacto, como `10 / 5`.

**6.** ¿Cuánto vale `17 % 5`?

✅ **c)** 2

`%` es el **resto** de la división entera: 17 = 5 × 3 + 2.

**7.** ¿Qué valor tiene `(int) "12abc"`?

✅ **b)** 12

El *cast* se queda con el número del principio. Si el texto no empieza por un número, da 0.

**8.** ¿Qué diferencia hay entre comillas dobles y simples?

✅ **b)** Con dobles se sustituyen las variables; con simples se escriben tal cual

Con `$n = "Ana"`: `"Hola $n"` da `Hola Ana` y `'Hola $n'` da `Hola $n`.

**9.** ¿Qué valor NO se considera falso en un `if`?

✅ **c)** `"false"`

`"false"` es un texto no vacío, así que cuenta como verdadero. Son falsos `false`, `0`, `0.0`, `""`, `"0"`, `[]` y `null`.

**10.** Una variable creada fuera de una función, ¿se puede usar dentro directamente?

✅ **a)** No, salvo que se pase como parámetro o se use `global`

Cada función tiene su propio **ámbito**. Lo más limpio es pasar el dato como parámetro.

**11.** ¿Qué hace `declare(strict_types=1)`?

✅ **c)** Impide que PHP convierta solo los tipos escalares al llamar a funciones con tipos declarados

Con él, pasar `"5"` a una función que pide `int` da un `TypeError`. Debe ser la primera instrucción del archivo.

**12.** ¿Qué función muestra el valor **y el tipo** de una variable?

✅ **a)** `var_dump()`

Es la más útil para depurar: `var_dump("8")` muestra `string(1) "8"`.

**13.** ¿Para qué sirve `htmlspecialchars()`?

✅ **d)** Para que los caracteres especiales se muestren como texto y no como HTML

Cambia `<` por `&lt;`, etc., y evita que un usuario cuele etiquetas o scripts (XSS). Las consultas SQL se protegen con consultas preparadas.

**14.** ¿Cuál es la salida de `echo 5 <=> 8;`?

✅ **d)** -1

El operador nave espacial da -1 si el de la izquierda es menor, 0 si son iguales y 1 si es mayor.

## B · Preguntas cortas

**15.** ¿Qué es el tipado dinámico?

Que no hay que declarar el tipo de una variable: PHP lo decide según el valor, y puede cambiar durante el programa. Las funciones y propiedades, en cambio, sí pueden declarar tipos.

**16.** Nombra los tipos simples de PHP con un ejemplo de cada uno.

- `string`: `"Ana"`
- `int`: `18`
- `float`: `12.5`
- `bool`: `true`
- `null`: `null` (sin valor)

Los arrays y los objetos sirven para agrupar información.

**17.** ¿Qué diferencia hay entre `$a = 5`, `$a == 5` y `$a === 5`?

- `=` **asigna** 5 a `$a`.
- `==` **compara el valor**, convirtiendo tipos si hace falta.
- `===` **compara valor y tipo**.

**18.** ¿Qué hace el operador ternario? Escribe un ejemplo.

Elige entre dos valores según una condición: `condición ? si_true : si_false`.

`$tipo = $edad < 30 ? "joven" : "senior";`

**19.** ¿Qué hace el operador `??`?

Devuelve el valor de la izquierda si existe y no es `null`; si no, el de la derecha. `$_GET["q"] ?? ""` evita el aviso cuando la clave no existe.

**20.** ¿Qué diferencia hay entre `++$i` y `$i++`?

Los dos suman 1. `++$i` suma y devuelve el valor **nuevo**; `$i++` devuelve el valor **antiguo** y después suma. Si la instrucción está sola en una línea, da igual.

**21.** ¿Qué hace `return` y en qué se diferencia de `echo`?

`return` termina la función y **devuelve** un valor a quien la llamó, sin mostrar nada. `echo` **muestra** un texto. Con `return` puedes guardar el resultado o seguir operando con él.

**22.** ¿Qué significan `&&`, `||` y `!`?

- `&&` (y): verdadero si **las dos** condiciones lo son.
- `||` (o): verdadero si lo es **al menos una**.
- `!` (no): invierte el valor.

**23.** ¿Qué es una superglobal? Pon tres ejemplos.

Un array de PHP que se puede usar en cualquier sitio, también dentro de las funciones: `$_GET`, `$_POST`, `$_SESSION`, `$_COOKIE`, `$_SERVER`.

**24.** ¿Qué tipos de comentarios se pueden escribir en un archivo PHP con HTML? ¿Cuáles llegan al navegador?

En PHP: `//`, `#` y `/* … */`. **No llegan** al navegador. En HTML: `<!-- … -->`. **Sí llega**, y se ve en el código fuente.

## C · Leer y corregir código

**25.** ¿Qué se muestra?

**Se envía al navegador:**

```
<p>Taquilla T-7</p>
<p>Correcto</p>
```

- `(int) "007"` da el entero 7: se pierden los ceros.
- `$a` es `true`, porque `==` convierte `"007"` en 7.
- `$b` es `false`, porque uno es `string` y el otro `int`.
- `true && !false` es `true`, así que sale «Correcto».

**26.** ¿Qué se muestra?

**Se envía al navegador:**

```
20 - 30
```

La `$cuota` de dentro es otra variable, local de la función. `return` devuelve 20, pero la de fuera sigue valiendo 30.

**27.** ¿Qué se muestra?

**Se envía al navegador:**

```
5 6 7
```

`$i++` muestra el valor antiguo (5) y después suma. Ya vale 6. `++$i` suma primero y muestra 7.

**28.** ¿Qué se muestra?

**Se envía al navegador:**

```
Total: 50 €<br>Total: $precio
```

`*` se calcula antes que `.`, y 12.5 × 4 = 50. En la segunda línea hay comillas simples, así que la variable no se sustituye.

**29.** ¿Qué se muestra?

**Se envía al navegador:**

```
bool(true)
bool(false)
bool(false)
string(6) "vacío"
```

- `"10" == 10`: iguales al convertir.
- `"10" === 10`: tipos distintos.
- `"abc" == 0`: en **PHP 8** es `false`; en PHP 7 era `true`.
- `??` devuelve la derecha. Mide 6 porque `strlen` cuenta bytes y la `í` ocupa 2.

**30.** ¿Qué se muestra?

**Se envía al navegador:**

```
Hola, Ana / Adiós, Luis
```

`$saludo` tiene un valor por defecto: se usa cuando no se pasa el segundo argumento.

**31.** Este código tiene un error. ¿Cuál es y cómo se arregla?

Hay **dos** errores. Falta el `;` después de `20` (*Parse error*, no se ejecuta nada). Además, para unir textos se usa `.` y no `+`: en PHP 8, sumar `"Total: "` da un `TypeError`. Correcto: `echo "Total: " . $total;`.

**32.** El nombre lo ha escrito un usuario. ¿Qué se envía al navegador?

**Se envía al navegador:**

```
&lt;b&gt;Ana&lt;/b&gt;
```

El navegador muestra en pantalla el texto `<b>Ana</b>` tal cual, sin ponerlo en negrita. Sin `htmlspecialchars` lo interpretaría como HTML.

## D · Preguntas tipo examen (5 puntos)

**33.** Analiza este fragmento:

**Se envía al navegador:**

```
<p>3</p>
<p>Coinciden</p>
```

- a) `$texto` es `string`, `$precio` es `float`, `$entero` es `int` e `$igual` es `bool`.
- b) No: **corta** los decimales. 3.9 pasa a 3. Para redondear está `round()`.
- c) `3` y `Coinciden`. `==` convierte `"3.90"` al número 3.9. Con `===` saldría «No coinciden».

**34.** Analiza este fragmento:

**Se envía al navegador:**

```
<p>10</p>
<p>15</p>
```

- a) El parámetro recibe una **copia** del valor. La función devuelve 15, pero nadie guarda ese resultado.
- b) `10` y `15`.
- c) Guardando lo que devuelve: `$total = sumar($total);`.

**35.** Calcula lo que se muestra y explica cada paso:

**Se envía al navegador:**

```
<p>Total: 50 €</p>
<p>Envío gratis</p>
```

3 × 19.5 = 58.5. Como `$socio` es `true`, se restan 8.5 y queda 50. Se cumplen las dos partes de la condición (`50 >= 50` y `50 < 100`), así que sale «Envío gratis».

**36.** Un compañero dice: «Con PHP puedo mezclar código y HTML, así que da igual cómo lo haga». Explica qué hace PHP con el HTML que está fuera de sus etiquetas, y di dos buenas prácticas al mezclarlos.

Todo lo que está fuera de `<?php … ?>` se envía tal cual; lo de dentro se ejecuta y se envía su salida.

Buenas prácticas:

- Hacer los cálculos arriba y dejar en el HTML solo `<?= … ?>`, `if` y `foreach` sencillos.
- Usar `htmlspecialchars()` con los datos que vienen de fuera.

**37.** Analiza este fragmento:

**Se envía al navegador:**

```
<p>Ref: 0150/150</p>
<p>Distintos</p>
```

- a) Se obtiene el entero 150 y se pierde el cero inicial. `$codigo` no cambia.
- b) `==` da `true`, porque convierte el texto en número. `===` da `false`, porque uno es `string` y el otro `int`.
- c) `Ref: 0150/150` y `Distintos`: con `&&` hacen falta las dos condiciones.

**38.** Analiza este fragmento:

**Se envía al navegador:**

```
<p>5</p>
<p>40</p>
<p>10</p>
```

- a) Hace que dentro de la función se use la variable **de fuera**, no una local.
- b) `5`, `40` y `10`: la función ha cambiado la variable global.
- c) `function aplicar(float $precio, float $descuento): float { return $precio - $descuento; }`. Así se ve qué datos necesita y no cambia nada por sorpresa.

**39.** Analiza este fragmento:

**Se envía al navegador:**

```
<p>Sin plan</p>
<p>0</p>
<p>Anónimo</p>
```

- a) Si la variable no existe o es `null`. El 0 no es `null`.
- b) Si el valor es **falso** (`""`, `0`, `null`…). Es un ternario abreviado.
- c) `Sin plan`, `0` y `Anónimo`.

**40.** Explica qué muestra este código y por qué:

**Se envía al navegador:**

```
3.5|3|1|49|no
```

- a) 3.5 (división), 3 (división entera), 1 (resto), 49 (7 al cuadrado) y «no», porque `2 > 5` es falso.
- b) `float` e `int`.
- c) Para saber si un número es par (`$n % 2 === 0`) o hacer algo cada cierto número de vueltas.

**41.** Analiza esta función:

**Se envía al navegador:**

```
[Completo][Quedan 3]
```

- a) Nunca: `return` termina la función antes.
- b) `[Completo][Quedan 3]`. `$texto = mensaje(3)` no muestra nada, solo guarda el resultado.
- c) Que recibe un entero y devuelve un texto.

**42.** Un usuario ha escrito su comentario en un formulario y se muestra así:

**Se envía al navegador:**

```
<div><h1>¡Hola!</h1></div>
<div>&lt;h1&gt;¡Hola!&lt;/h1&gt;</div>
```

- a) En el primero, la etiqueta `<h1>` real. En el segundo, `&lt;h1&gt;…`, con los caracteres convertidos.
- b) En el primero, un título grande. En el segundo, el texto `<h1>¡Hola!</h1>`.
- c) **XSS**: que alguien introduzca un `<script>` que se ejecute en el navegador de otros.

**43.** Este archivo da un error y no muestra nada:

- a) Falta `;` en la segunda línea. `=` asigna en vez de comparar. Con comillas simples no se sustituye `$nombre`.
- b) El `;` que falta: es un *Parse error*, y PHP no ejecuta nada del archivo.
- c) Corregido:

```php
<?php
$nombre = "Ana";
$edad = 18;
if ($edad >= 18) {
    echo "Hola $nombre";
}
```

**44.** Analiza cómo se guardan estos valores:

**Se envía al navegador:**

```
50 11 50
```

- a) `$b = $a` hace una **copia**. `$c = &$a` es una **referencia**: dos nombres para la misma variable.
- b) `50 11 50`. Al cambiar `$c` cambia también `$a`; `$b` es independiente.
- c) `$c` sería otra copia y se mostraría `10 11 50`.

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Se dispone del siguiente fragmento PHP integrado en una página:

**Se envía al navegador:**

```
<p>Lote: L12</p>
<p>Aceptado</p>
```

- a) `$entrada` contiene la cadena `"012"`. Al aplicar `(int)`, PHP obtiene el entero 12 y se pierde el cero inicial. `$unidades` es `int`; `$correcto` y `$mismoTipo` son `bool`.
- b) `$unidades === 12` es `true`: coinciden valor y tipo. `$entrada === $unidades` es `false`: una es `string` y la otra `int`. `!` invierte ese `false`, así que la condición es `true && true` y el ternario elige «Aceptado».
- c) `Lote: L12` y `Aceptado`. El punto une la cadena `"L"` con el número.

**Idea clave:** `===` exige el mismo valor **y** el mismo tipo.

**46.** **(Simulacro 1 · Pregunta 2)** Analiza este fragmento:

**Se envía al navegador:**

```
<p>Abierto</p>
<p>Cerrado</p>
<p>Abierto</p>
```

- a) No la modifica. Las dos variables se llaman igual, pero pertenecen a **ámbitos distintos**: la de dentro es local y solo existe mientras se ejecuta la función.
- b) El primero muestra «Abierto». El segundo, «Cerrado», porque `return` devuelve el valor local al lugar de la llamada y `<?= ?>` lo imprime. El tercero vuelve a mostrar «Abierto»: la variable externa no ha cambiado.

**Idea clave:** `return` **devuelve** un valor; no lo muestra ni cambia las variables de fuera.

**47.** **(Simulacro 2 · Pregunta 1)** Se dispone del siguiente fragmento:

**Se envía al navegador:**

```
<p>Precio: 25 €</p>
<p>Normal</p>
```

- a) `(int)` toma el número del principio de la cadena y descarta el resto: 25. `$texto` es `string`, `$precio` es `int`, y `$barato` e `$igual` son `bool`.
- b) `25 < 30` es `true`. `"25 euros" == 25` es `false` en PHP 8: como la cadena no es un número completo, se comparan como textos, `"25 euros"` y `"25"`. La condición es `true && false`, es decir, `false`.
- c) `Precio: 25 €` y `Normal`.

**Idea clave:** `&&` necesita que **las dos** condiciones sean verdaderas.

**48.** **(Simulacro 2 · Pregunta 2)** Analiza este fragmento:

**Se envía al navegador:**

```
<p>10</p>
<p>20</p>
```

- a) No. El parámetro recibe una **copia** del valor. Dentro de la función se cambia esa copia, que es local.
- b) El primero muestra `10` y el segundo `20`, el valor devuelto que se ha guardado en `$resultado`. Sin `return`, la función no devolvería nada y, como declara `: int`, PHP lanzaría un `TypeError`.

**Idea clave:** para aprovechar lo que calcula una función hay que **guardar o mostrar** lo que devuelve.

**49.** **(Simulacro 3 · Pregunta 1)** Se dispone del siguiente fragmento:

**Se envía al navegador:**

```
<p>Nota: 8.5</p>
<p>Apto</p>
```

- a) `(float)` convierte la cadena `"7.5"` en el número decimal 7.5. `$media` es `float`; `$aprobado` y `$exacta`, `bool`.
- b) `7.5 >= 5` es `true`. `"7.5" === 7.5` es `false`, porque compara un `string` con un `float`. Con `||` basta con que una sea verdadera, así que la condición es `true`.
- c) `Nota: 8.5` y `Apto`. Con `&&` sería `true && false`, y se mostraría «No apto».

**Idea clave:** `||` necesita **una** condición verdadera; `&&` las necesita todas.

**50.** **(Simulacro 3 · Pregunta 2)** Analiza este fragmento:

**Se envía al navegador:**

```
<p>Color: Azul</p>
<p>Color: Rojo</p>
<p>Rojo</p>
```

- a) Son variables distintas. El parámetro es local y toma el valor que se pasa en cada llamada: primero `"Azul"` y después el valor de la variable externa, `"Rojo"`.
- b) `Color: Azul`, `Color: Rojo` y `Rojo`. La línea posterior al `return` **no se ejecuta nunca**, porque `return` termina la función.

**Idea clave:** que dos variables se llamen igual no significa que sean la misma.

**51.** **(Simulacro 4 · Pregunta 1)** Se dispone del siguiente fragmento:

**Se envía al navegador:**

```
<p>Libres: 40</p>
<p>Pasar</p>
```

- a) PHP convierte automáticamente `"100"` en el entero 100 para poder restar, y da 40. `$aforo` **sigue siendo** una cadena. `$libres` es `int`; `$lleno` y `$numerico`, `bool`.
- b) `40 === 0` es `false`. `is_int("100")` es `false`, porque mira el tipo y es un `string`. Al negar las dos, queda `true && true`: verdadero.
- c) `Libres: 40` y `Pasar`.

**Idea clave:** PHP convierte tipos al operar, pero la variable original conserva el suyo.

**52.** **(Simulacro 4 · Pregunta 2)** Analiza este fragmento:

**Se envía al navegador:**

```
<p>2</p>
<p>3</p>
<p>3</p>
```

- a) Sí. `global $contador` hace que la función trabaje con la variable del ámbito global, en vez de crear una local.
- b) `2`, `3` y `3`: cada llamada suma 1 a la misma variable. Sin `global`, `$contador` sería una variable local sin valor inicial: saldría un aviso (*Undefined variable*), cada llamada devolvería 1 y el último párrafo mostraría 1.

**Idea clave:** el ámbito solo se cruza de forma explícita (`global`, parámetros o `return`); lo recomendable son los parámetros.
