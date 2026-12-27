# RA3 · Estructuras de programación y formularios — Solucionario

> Respuestas de [preguntas/RA3.md](../preguntas/RA3.md), con la misma numeración.

## A · Tipo test

**1.** ¿Qué bucle es el más cómodo para recorrer un array asociativo?

✅ **b)** `foreach`

`foreach ($array as $clave => $valor)` da las dos cosas sin usar índices.

**2.** ¿Cuántas veces, como mínimo, se ejecuta un `do … while`?

✅ **c)** Una

Comprueba la condición **al final**, así que el bloque se ejecuta al menos una vez. Un `while` puede no ejecutarse nunca.

**3.** ¿Qué pasa si en un `switch` olvidas un `break`?

✅ **c)** Se siguen ejecutando los `case` siguientes

`break` es lo que corta. Sin él, el programa «cae» en el siguiente caso.

**4.** ¿Qué índice tiene el último elemento de un array normal de 5 elementos?

✅ **d)** 4

Se empieza a contar en 0. Por eso los bucles usan `$i < count($array)` y no `<=`.

**5.** ¿Qué hace `$lista[] = "remo";`?

✅ **c)** Añade `"remo"` al final del array

Los corchetes vacíos significan «la siguiente posición libre».

**6.** En un formulario, ¿qué atributo decide el nombre de la clave en `$_POST`?

✅ **c)** `name`

Sin `name`, el campo **no se envía**. El `id` sirve para la etiqueta `label`, CSS y JavaScript.

**7.** ¿Dónde viajan los datos con `method="get"`?

✅ **b)** En la URL

Se ven en la barra de direcciones: `buscar.php?q=yoga`. Va bien para búsquedas, no para contraseñas.

**8.** ¿Qué llega al servidor si el usuario no marca un checkbox?

✅ **c)** Nada: la clave no existe

Por eso se lee con `??` o se comprueba con `isset()`.

**9.** Un `<input type="text" name="nombre">` se envía vacío. ¿Qué devuelve `isset($_POST["nombre"])`?

✅ **a)** `true`

El campo sí llega, con una cadena vacía. Para saber si está vacío hay que comparar con `""` después de `trim()`.

**10.** ¿Para qué sirve `trim()`?

✅ **a)** Para quitar los espacios del principio y del final

Así `"   "` se queda en `""` y podemos detectar que no han escrito nada.

**11.** ¿Qué función valida que un correo tiene formato correcto?

✅ **c)** `filter_var($correo, FILTER_VALIDATE_EMAIL)`

Devuelve el correo si es válido y `false` si no. Solo mira el formato, no si el correo existe.

**12.** ¿Para qué se pone `name="deportes[]"` en varios checkboxes?

✅ **a)** Para recibir todos los marcados en un array

En PHP, `$_POST["deportes"]` será un array. Sin los corchetes solo llegaría el último marcado.

**13.** ¿Es suficiente el atributo `required` para validar un formulario?

✅ **a)** No, el servidor tiene que comprobar los datos otra vez

Se puede quitar con las herramientas del navegador o enviar la petición sin formulario.

**14.** ¿Qué diferencia hay entre `break` y `continue` en un bucle?

✅ **a)** `break` sale del bucle; `continue` salta a la siguiente vuelta

`break` también se usa en `switch`, pero en un bucle lo termina del todo.

## B · Preguntas cortas

**15.** ¿Cuándo usarías `for`, `while` y `foreach`?

- `for`: cuando sabes cuántas vueltas vas a dar.
- `while`: cuando repites **mientras** se cumpla algo y no sabes cuántas veces.
- `foreach`: para recorrer un array.

**16.** ¿Qué partes tiene `for ($i = 0; $i < 5; $i++)`?

- `$i = 0`: inicio, se hace una sola vez.
- `$i < 5`: condición, se comprueba antes de cada vuelta.
- `$i++`: se hace al final de cada vuelta.

Da 5 vueltas, con `$i` de 0 a 4.

**17.** ¿Qué es un acumulador y qué es un contador?

El **contador** suma 1 cada vez (`$n++`) y sirve para saber cuántos hay. El **acumulador** suma un valor (`$total += $precio`) y sirve para saber el total. Los dos se ponen a 0 **antes** del bucle.

**18.** ¿Qué diferencia hay entre un array indexado y uno asociativo?

El **indexado** usa números como clave: `["yoga", "remo"]`, `$a[0]`. El **asociativo** usa nombres: `["nombre" => "Ana"]`, `$a["nombre"]`.

**19.** Compara GET y POST en tres puntos.

- **Dónde van los datos:** GET en la URL; POST en el cuerpo.
- **Uso:** GET para consultar o buscar; POST para enviar o modificar datos.
- **Guardar o compartir el enlace:** GET sí; POST no.

POST no cifra nada: para eso hace falta **HTTPS** en los dos casos.

**20.** ¿Para qué sirven `action` y `method` en un formulario?

`action` dice **a qué archivo** se envían los datos y `method` **cómo** (GET o POST). Si no se pone `method`, se usa GET. Si no se pone `action`, se envía a la misma página.

**21.** ¿Qué diferencia hay entre `isset()`, `empty()` y `??`?

- `isset($x)`: ¿existe y no es `null`?
- `empty($x)`: ¿no existe o es un valor «falso» (`""`, `0`, `"0"`, `[]`…)?
- `$x ?? "por defecto"`: da un valor si no existe o es `null`.

Cuidado: `empty("0")` es `true`.

**22.** ¿Qué ventajas tiene usar funciones?

Escribes el código una vez y lo reutilizas, el programa se lee mejor, y si hay que corregir algo se cambia en un solo sitio.

**23.** ¿Qué diferencia hay entre validar presencia, formato y reglas de negocio? Pon un ejemplo.

Con la edad de un socio:

- **Presencia:** el campo ha llegado y no está vacío.
- **Tipo y formato:** es un número entero.
- **Regla de negocio:** está entre 16 y 99.

**24.** ¿Cuándo se usa `htmlspecialchars()` con los datos de un formulario?

Al **mostrarlos** en HTML. No es una validación: evita que lo que escribió el usuario se interprete como etiquetas o scripts.

## C · Leer y corregir código

**25.** ¿Qué se muestra?

**Se envía al navegador:**

```
115
```

Se suman los que son 25 o más: 50 + 25 + 40 = 115. El 25 entra porque la condición es `>=`.

**26.** ¿Qué se muestra?

**Se envía al navegador:**

```
Esterilla: 4<br>Goma: 2<br>
```

En la Mancuerna, `continue` salta a la siguiente vuelta y no llega al `echo`.

**27.** ¿Qué se muestra?

**Se envía al navegador:**

```
30 45
```

Entra en `"medio"` y, como no hay `break`, sigue con `"premium"`. Ahí sí hay `break` y termina.

**28.** ¿Qué se muestra?

**Se envía al navegador:**

```
1 4
```

`$i` vale 1, 4 y 7. Al llegar a 7, `break` termina el bucle antes del `echo`.

**29.** ¿Qué se muestra?

**Se envía al navegador:**

```
2 de 3, el último es Luis
```

Es un array de arrays. Ana y Luis tienen menos de 30. `$socios[2]` es el tercero, porque se cuenta desde 0.

**30.** ¿Por qué este bucle no termina nunca?

Falta `$i++`. `$i` vale siempre 0 y la condición es siempre verdadera. PHP lo cortará al llegar al límite de tiempo de ejecución.

**31.** El usuario escribe `  Ana ` en el nombre y no marca «novedades». Escribe el código que recoge los dos campos sin avisos.

```php
$nombre = trim($_POST["nombre"] ?? "");      // "Ana"
$novedades = $_POST["novedades"] ?? "0";     // "0"
```

`??` va **dentro** de `trim()`: si va fuera, `trim()` recibe la clave inexistente y salta el aviso igual.

**32.** ¿Qué se muestra?

**Se envía al navegador:**

```
2: Edad no válida | Plan no válido
```

`"abc"` no es un entero y `"oro"` no está en la lista de valores permitidos. Guardar los errores en un array permite mostrarlos todos a la vez.

## D · Preguntas tipo examen (5 puntos)

**33.** Analiza el código:

**Se envía al navegador:**

```
100
```

- a) 60 → 80 (en la segunda vuelta) → 80 (45 no es mayor) → 100.
- b) `100`.
- c) Si todos los números fueran negativos, empezando con 0 el resultado sería 0, que ni siquiera está en el array.

**34.** Un formulario permite reservar una clase. El usuario elige «yoga», deja vacío el comentario y no marca la casilla:

- a) `clase` = `"yoga"` y `comentario` = `""`. `avisar` **no llega**.
- b) Con un valor por defecto para cada campo:

```php
$clase = $_POST["clase"] ?? "";
$comentario = trim($_POST["comentario"] ?? "");
$avisar = $_POST["avisar"] ?? "0";
```

- c) Que `clase` esté en la lista de clases permitidas (un `<select>` también se puede manipular), que el comentario no pase de una longitud, que `avisar` sea `"0"` o `"1"`, y que el usuario tenga permiso y quede plaza.

**35.** Escribe una función `clasificar(int $edad): string` que devuelva «menor» (menos de 18), «joven» (18 a 29) o «senior» (30 o más). Explica por qué importa el orden de las condiciones.

```php
function clasificar(int $edad): string {
    if ($edad < 18) {
        return "menor";
    } elseif ($edad < 30) {
        return "joven";
    }
    return "senior";
}
```

Las condiciones se comprueban de arriba abajo y se queda con la primera que se cumple. Si pusiéramos antes `$edad < 30`, alguien de 15 años saldría como «joven».

**36.** Este código recibe una búsqueda por GET. Encuentra tres problemas y corrígelo.

1. Si no existe `q`, salta un aviso. Falta `??`.
2. `=` **asigna**: deja `$q` vacío y la condición nunca se cumple. Hay que usar `===`.
3. Muestra lo que ha escrito el usuario sin escapar (XSS). Falta `htmlspecialchars()`.

```php
$q = trim($_GET["q"] ?? "");
if ($q === "") {
    echo "Escribe algo";
} else {
    echo "Buscando: " . htmlspecialchars($q);
}
```

**37.** Analiza este código, que procesa las valoraciones de una clase:

**Se envía al navegador:**

```
23/3
```

- a) Salta a la siguiente vuelta sin ejecutar lo que queda del bloque.
- b) 8, 10 y 5. Se muestra `23/3`.
- c) Se leería `$notas[5]`, que no existe: saldría un aviso (*Undefined array key 5*). Los índices van de 0 a 4.

**38.** Un formulario de búsqueda envía los datos por GET:

- a) `buscar.php?texto=yoga&nivel=`. `nivel` llega, pero vacío.
- b) Con valores por defecto:

```php
$texto = trim($_GET["texto"] ?? "");
$nivel = $_GET["nivel"] ?? "";
```

- c) Porque solo consulta datos: se puede guardar el enlace, compartirlo y recargar sin problema.

**39.** Analiza el código:

**Se envía al navegador:**

```
49.5
```

- a) `"Goma"` y `2`.
- b) 20 → 40 → 55.
- c) `49.5`: 55 es mayor que 50, así que se aplica un 10 % de descuento.

**40.** Un formulario de encuesta tiene tres casillas con `name="dias[]"` y valores `lunes`, `martes` y `jueves`. El usuario marca lunes y jueves.

- a) Un array: `["lunes", "jueves"]`.
- b) La clave `dias` no existe.
- c) Se filtra con una lista de permitidos:

```php
$dias = $_POST["dias"] ?? [];
$dias = is_array($dias) ? array_intersect($dias, ["lunes", "martes", "jueves"]) : [];
echo count($dias) . ": " . implode(", ", $dias);
```

Como solo quedan valores de la lista, no hace falta `htmlspecialchars` aquí.

**41.** Sigue la ejecución de este bucle:

**Se envía al navegador:**

```
3 intentos, queda 10
```

- a) Vuelta 1: 70, 1. Vuelta 2: 40, 2. Vuelta 3: 10, 3. `10 >= 30` es falso y termina.
- b) `3 intentos, queda 10`.
- c) Con `do … while` se ejecutaría una vez y quedaría -20. Con `while` no entraría y seguiría en 10.

**42.** Se quiere validar el alta de un socio con `nombre` (obligatorio, máximo 30 caracteres), `edad` (entero de 16 a 99) y `email`.

- a) Una solución posible:

```php
$errores = [];
$nombre = trim($_POST["nombre"] ?? "");
$edad = filter_var($_POST["edad"] ?? "", FILTER_VALIDATE_INT);
$email = trim($_POST["email"] ?? "");

if ($nombre === "" || mb_strlen($nombre) > 30) {
    $errores["nombre"] = "El nombre es obligatorio (máximo 30 caracteres)";
}
if ($edad === false || $edad < 16 || $edad > 99) {
    $errores["edad"] = "La edad debe estar entre 16 y 99";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores["email"] = "El correo no es válido";
}
```

- b) Para que el usuario los vea y corrija todos a la vez.
- c) Comprobar lo que depende de los datos guardados (por ejemplo, que el correo no exista), guardar y redirigir.

**43.** Analiza la función:

**Se envía al navegador:**

```
Luis / No existe
```

- a) Que devuelve un texto o `null`.
- b) `Luis / No existe`.
- c) Saldría en la primera vuelta: solo miraría al primer socio y nunca encontraría a Luis.

**44.** Analiza este código con `switch`:

**Se envía al navegador:**

```
12-6-8
```

- a) Se deja caer a propósito en `"domingo"`: los dos días comparten precio.
- b) `12-6-8`. En el primer caso no hace falta `break`, porque `return` ya sale de la función.
- c) 8: seguiría por `default` y cambiaría `$p`.

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Analiza el siguiente código, que procesa una colección de importes:

**Se envía al navegador:**

```
140
```

- a) `$i` empieza en 0 y aumenta en 1 al final de cada vuelta: 0, 1, 2, 3 y 4. Cuando vale 5, la condición `5 < 5` es falsa y el bucle termina.
- b) Solo se suman los importes mayores que 50:

| Índice | Valor | ¿Se suma? | Total |
|---|---|---|---|
| 0 | 12 | No | 0 |
| 1 | 60 | Sí | 60 |
| 2 | 35 | No | 60 |
| 3 | 80 | Sí | 140 |
| 4 | 50 | No (no es mayor que 50) | 140 |

Se muestra `140`.

- c) `$i` valdría siempre 0 y la condición sería siempre verdadera: un bucle infinito, que se cortaría al llegar al límite de tiempo de ejecución.

**Idea clave:** en un `while`, algo dentro del bucle tiene que acercar la condición a ser falsa.

**46.** **(Simulacro 1 · Pregunta 2)** Un formulario permite pedir un libro. El usuario escribe «Quijote» y lo envía sin marcar la casilla:

- a) `$_POST["titulo"]` contendrá la cadena `"Quijote"`. La clave `domicilio` no existe, porque las casillas sin marcar no se envían. Marcada, valdría la cadena `"1"`.
- b) Con el operador `??`:

```php
$titulo = $_POST["titulo"] ?? "";
$domicilio = $_POST["domicilio"] ?? "0";
```

- c) Que `titulo` no esté vacío (con `trim()`), que corresponda a un libro existente y que `domicilio` solo sea `"0"` o `"1"`. El atributo `required` ayuda en el navegador, pero no sustituye la validación del servidor.

**Idea clave:** un valor por defecto evita el aviso, pero **no valida** el dato.

**47.** **(Simulacro 2 · Pregunta 1)** Analiza el siguiente código, que procesa temperaturas:

**Se envía al navegador:**

```
2
```

- a) `$i` empieza en 4, la última posición, y baja de uno en uno hasta 0. Cuando vale -1, `-1 >= 0` es falso y termina. El array se recorre **de atrás hacia delante**.
- b) Se cuentan los menores que 0: -5 (índice 4) y -2 (índice 1). El 0 no cuenta. Se muestra `2`.
- c) El bucle terminaría cuando `$i` valiera 0 y no se miraría la primera posición. Aquí el resultado sería el mismo, porque 18 no es negativo, pero el código estaría mal: con otros datos fallaría.

**Idea clave:** hay que comprobar siempre la primera y la última posición de un bucle.

**48.** **(Simulacro 2 · Pregunta 2)** Un formulario permite apuntarse a una excursión. El usuario escribe «3» en las plazas y no elige ningún transporte:

- a) Llega `plazas` con la **cadena** `"3"`: todo lo que viene de un formulario es texto, aunque el campo sea `number`. `transporte` no existe, porque no se ha elegido ninguna opción.
- b) Con valores por defecto:

```php
$plazas = $_POST["plazas"] ?? "";
$transporte = $_POST["transporte"] ?? "";
```

- c) Que `plazas` sea un entero de 1 o más, con `filter_var($plazas, FILTER_VALIDATE_INT)`, y que no supere las plazas libres. Que `transporte` sea `"bus"` o `"tren"`; si está vacío, mostrar el error «Elige un transporte». `min` y `required` se pueden saltar desde el navegador.

**Idea clave:** los botones de radio se comportan como las casillas: si no se elige ninguno, no se envía nada.

**49.** **(Simulacro 3 · Pregunta 1)** Analiza el siguiente código, que procesa las horas de una semana:

**Se envía al navegador:**

```
4 horas en 3 días
```

- a) En cada vuelta, `$dia` contiene la clave (`"lunes"`, `"martes"`…) y `$cantidad` su valor (8, 5…). Termina cuando se han recorrido los cuatro elementos.
- b) Lunes (8 − 7 = 1), jueves (9 − 7 = 2) y viernes (1). El martes no cumple la condición. Se muestra `4 horas en 3 días`.
- c) `foreach` avanza solo hasta el final. Además, las claves son textos: `$horas[0]` no existe en este array.

**Idea clave:** `foreach` es la forma natural de recorrer un array asociativo.

**50.** **(Simulacro 3 · Pregunta 2)** Un formulario permite elegir los idiomas de un curso. El usuario escribe su correo y marca «Inglés» y «Francés»:

- a) `correo` con el texto escrito e `idiomas` con un array: `["en", "fr"]`. Los corchetes del nombre hacen que PHP cree el array. Si no marca ninguno, la clave `idiomas` no existe.
- b) El valor por defecto de `idiomas` es un array vacío, para poder recorrerlo:

```php
$correo = trim($_POST["correo"] ?? "");
$idiomas = $_POST["idiomas"] ?? [];
```

- c) Que el correo tenga un formato válido con `FILTER_VALIDATE_EMAIL`, que `idiomas` sea un array con al menos un elemento y que todos sus valores estén en la lista permitida (`en`, `fr`, `de`).

**Idea clave:** el valor por defecto debe ser del mismo tipo que el dato que se espera.

**51.** **(Simulacro 4 · Pregunta 1)** Analiza el siguiente código, que busca en una lista de códigos:

**Se envía al navegador:**

```
2 / 3
```

- a) `$i` empieza en 0 y sube de uno en uno. El bucle termina si se acaba el array **o** si ya se ha encontrado un valor (`$pos` deja de valer -1).
- b) Se comprueban 15 (resto 3), 22 (resto 2) y 8 (resto 0). Se guarda la posición 2 y `$i` pasa a 3. Se muestra `2 / 3`. El 40 y el 31 no se miran.
- c) Se recorrería todo el array y se mostraría `-1 / 5`: el -1 indica «no encontrado».

**Idea clave:** en una búsqueda no hace falta seguir cuando ya se ha encontrado el resultado.

**52.** **(Simulacro 4 · Pregunta 2)** Un buscador de viviendas usa este formulario. El usuario deja «Todas» y escribe 700 en el precio:

- a) Llegan en `$_GET`, porque el método es `get`. `zona` existe con la cadena vacía y `max` vale `"700"`. `mascotas` no existe. La URL es `buscar.php?zona=&max=700`.
- b) Con valores por defecto:

```php
$zona = $_GET["zona"] ?? "";
$max = $_GET["max"] ?? "";
$mascotas = $_GET["mascotas"] ?? "0";
```

- c) Que `zona` esté vacía o sea una de las permitidas; que `max` esté vacío o sea un entero positivo; que `mascotas` sea `"0"` o `"1"`. Los datos de la URL se pueden cambiar a mano, así que la consulta SQL debe ser preparada.

**Idea clave:** «llega vacío» y «no llega» son casos distintos, y hay que tratar los dos.
