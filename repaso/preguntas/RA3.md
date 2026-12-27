# RA3 · Estructuras de programación y formularios

> Contesta en la libreta antes de mirar el [solucionario](../solucionario/RA3.md).

## A · Tipo test

**1.** ¿Qué bucle es el más cómodo para recorrer un array asociativo?

- a) `while`
- b) `foreach`
- c) `for`
- d) `switch`

**2.** ¿Cuántas veces, como mínimo, se ejecuta un `do … while`?

- a) Ninguna
- b) Depende del array
- c) Una
- d) Dos

**3.** ¿Qué pasa si en un `switch` olvidas un `break`?

- a) Se sale del `switch`
- b) Da un error de sintaxis
- c) Se siguen ejecutando los `case` siguientes
- d) Se repite el mismo `case`

**4.** ¿Qué índice tiene el último elemento de un array normal de 5 elementos?

- a) 6
- b) 5
- c) 0
- d) 4

**5.** ¿Qué hace `$lista[] = "remo";`?

- a) Borra el último elemento
- b) Cambia el primer elemento
- c) Añade `"remo"` al final del array
- d) Vacía el array

**6.** En un formulario, ¿qué atributo decide el nombre de la clave en `$_POST`?

- a) `type`
- b) `value`
- c) `name`
- d) `id`

**7.** ¿Dónde viajan los datos con `method="get"`?

- a) En una cookie
- b) En la URL
- c) En el cuerpo de la petición
- d) En la sesión

**8.** ¿Qué llega al servidor si el usuario no marca un checkbox?

- a) `0`
- b) Una cadena vacía
- c) Nada: la clave no existe
- d) `false`

**9.** Un `<input type="text" name="nombre">` se envía vacío. ¿Qué devuelve `isset($_POST["nombre"])`?

- a) `true`
- b) `null`
- c) Un error
- d) `false`

**10.** ¿Para qué sirve `trim()`?

- a) Para quitar los espacios del principio y del final
- b) Para quitar todos los espacios
- c) Para cortar el texto a una longitud
- d) Para poner en minúsculas

**11.** ¿Qué función valida que un correo tiene formato correcto?

- a) `htmlspecialchars($correo)`
- b) `strlen($correo)`
- c) `filter_var($correo, FILTER_VALIDATE_EMAIL)`
- d) `isset($correo)`

**12.** ¿Para qué se pone `name="deportes[]"` en varios checkboxes?

- a) Para recibir todos los marcados en un array
- b) Para enviarlos por GET
- c) Para que sea obligatorio
- d) Para que solo se pueda marcar uno

**13.** ¿Es suficiente el atributo `required` para validar un formulario?

- a) No, el servidor tiene que comprobar los datos otra vez
- b) Sí, el navegador lo garantiza
- c) Sí, si se usa POST
- d) Solo con HTTPS

**14.** ¿Qué diferencia hay entre `break` y `continue` en un bucle?

- a) `break` sale del bucle; `continue` salta a la siguiente vuelta
- b) `continue` sale del bucle; `break` salta la vuelta
- c) Son iguales
- d) `break` solo funciona en `switch`

## B · Preguntas cortas

**15.** ¿Cuándo usarías `for`, `while` y `foreach`?

**16.** ¿Qué partes tiene `for ($i = 0; $i < 5; $i++)`?

**17.** ¿Qué es un acumulador y qué es un contador?

**18.** ¿Qué diferencia hay entre un array indexado y uno asociativo?

**19.** Compara GET y POST en tres puntos.

**20.** ¿Para qué sirven `action` y `method` en un formulario?

**21.** ¿Qué diferencia hay entre `isset()`, `empty()` y `??`?

**22.** ¿Qué ventajas tiene usar funciones?

**23.** ¿Qué diferencia hay entre validar presencia, formato y reglas de negocio? Pon un ejemplo.

**24.** ¿Cuándo se usa `htmlspecialchars()` con los datos de un formulario?

## C · Leer y corregir código

**25.** ¿Qué se muestra?

```php
<?php
$minutos = [10, 50, 25, 40, 5];
$total = 0;
$i = 0;
while ($i < count($minutos)) {
    if ($minutos[$i] >= 25) {
        $total += $minutos[$i];
    }
    $i++;
}
echo $total;
```

**26.** ¿Qué se muestra?

```php
<?php
$stock = ["Esterilla" => 4, "Mancuerna" => 0, "Goma" => 2];
foreach ($stock as $producto => $unidades) {
    if ($unidades === 0) {
        continue;
    }
    echo "$producto: $unidades<br>";
}
```

**27.** ¿Qué se muestra?

```php
<?php
$plan = "medio";
switch ($plan) {
    case "basico":
        echo "20 ";
    case "medio":
        echo "30 ";
    case "premium":
        echo "45 ";
        break;
    default:
        echo "0 ";
}
```

**28.** ¿Qué se muestra?

```php
<?php
for ($i = 1; $i <= 10; $i += 3) {
    if ($i == 7) {
        break;
    }
    echo $i . " ";
}
```

**29.** ¿Qué se muestra?

```php
<?php
$socios = [
    ["nombre" => "Ana", "edad" => 18],
    ["nombre" => "Pepe", "edad" => 65],
    ["nombre" => "Luis", "edad" => 26],
];
$jovenes = 0;
foreach ($socios as $socio) {
    if ($socio["edad"] < 30) {
        $jovenes++;
    }
}
echo $jovenes . " de " . count($socios) . ", el último es " . $socios[2]["nombre"];
```

**30.** ¿Por qué este bucle no termina nunca?

```php
<?php
$i = 0;
while ($i < 3) {
    echo $i;
}
```

**31.** El usuario escribe `  Ana ` en el nombre y no marca «novedades». Escribe el código que recoge los dos campos sin avisos.

```html
<form action="alta.php" method="post">
  <input type="text" name="nombre">
  <input type="checkbox" name="novedades" value="1">
  <button>Enviar</button>
</form>
```

**32.** ¿Qué se muestra?

```php
<?php
$_POST = ["edad" => "abc", "plan" => "oro"];   // simulamos el envío
$errores = [];
$edad = $_POST["edad"] ?? "";
$plan = $_POST["plan"] ?? "";
if (filter_var($edad, FILTER_VALIDATE_INT) === false) {
    $errores[] = "Edad no válida";
}
if (!in_array($plan, ["basico", "premium"], true)) {
    $errores[] = "Plan no válido";
}
echo count($errores) . ": " . implode(" | ", $errores);
```

## D · Preguntas tipo examen (5 puntos)

**33.** Analiza el código:

```php
<?php
$pesos = [60, 80, 45, 100];
$mayor = $pesos[0];
foreach ($pesos as $peso) {
    if ($peso > $mayor) {
        $mayor = $peso;
    }
}
echo $mayor;
```

- a) ¿Qué valores va tomando `$mayor`?
- b) ¿Qué se muestra?
- c) ¿Por qué es mejor empezar con `$pesos[0]` que con 0?

**34.** Un formulario permite reservar una clase. El usuario elige «yoga», deja vacío el comentario y no marca la casilla:

```html
<form action="reservar.php" method="post">
  <select name="clase">
    <option value="yoga">Yoga</option>
    <option value="spinning">Spinning</option>
  </select>
  <input type="text" name="comentario">
  <input type="checkbox" name="avisar" value="1">
  <button>Reservar</button>
</form>
```

- a) ¿Qué claves llegan en `$_POST` y con qué valor?
- b) Escribe las líneas que recuperan los tres campos sin avisos.
- c) ¿Qué comprobarías antes de guardar la reserva?

**35.** Escribe una función `clasificar(int $edad): string` que devuelva «menor» (menos de 18), «joven» (18 a 29) o «senior» (30 o más). Explica por qué importa el orden de las condiciones.

**36.** Este código recibe una búsqueda por GET. Encuentra tres problemas y corrígelo.

```php
<?php
$q = $_GET["q"];
if ($q = "") {
    echo "Escribe algo";
}
echo "Buscando: " . $q;
```

**37.** Analiza este código, que procesa las valoraciones de una clase:

```php
<?php
$notas = [8, 3, 10, 5, 4];
$suma = 0;
$n = 0;
for ($i = 0; $i < count($notas); $i++) {
    if ($notas[$i] < 5) {
        continue;
    }
    $suma += $notas[$i];
    $n++;
}
echo $suma . "/" . $n;
```

- a) ¿Qué hace `continue`?
- b) ¿Qué notas se suman y qué se muestra?
- c) ¿Qué pasaría si pusieras `$i <= count($notas)`?

**38.** Un formulario de búsqueda envía los datos por GET:

```html
<form action="buscar.php" method="get">
  <input type="text" name="texto">
  <select name="nivel">
    <option value="">Todos</option>
    <option value="facil">Fácil</option>
  </select>
  <button>Buscar</button>
</form>
```

- a) ¿Qué URL se genera si se escribe «yoga» y se deja «Todos»?
- b) Escribe el PHP que recoge los datos sin avisos.
- c) ¿Por qué aquí GET es mejor que POST?

**39.** Analiza el código:

```php
<?php
$pedido = ["Goma" => 2, "Esterilla" => 1, "Botella" => 3];
$precios = ["Goma" => 10, "Esterilla" => 20, "Botella" => 5];
$total = 0;
foreach ($pedido as $producto => $cantidad) {
    $total += $cantidad * $precios[$producto];
}
echo $total > 50 ? $total * 0.9 : $total;
```

- a) ¿Qué contienen `$producto` y `$cantidad` en la primera vuelta?
- b) ¿Cuánto va valiendo `$total`?
- c) ¿Qué se muestra?

**40.** Un formulario de encuesta tiene tres casillas con `name="dias[]"` y valores `lunes`, `martes` y `jueves`. El usuario marca lunes y jueves.

- a) ¿Qué contiene `$_POST["dias"]`?
- b) ¿Y si no marca ninguna?
- c) Escribe el código que muestre cuántos días ha elegido y cuáles, aceptando solo valores permitidos.

**41.** Sigue la ejecución de este bucle:

```php
<?php
$intentos = 0;
$saldo = 100;
do {
    $saldo -= 30;
    $intentos++;
} while ($saldo >= 30);
echo "$intentos intentos, queda $saldo";
```

- a) Haz la tabla de valores de cada vuelta.
- b) ¿Qué se muestra?
- c) ¿Qué pasaría si `$saldo` empezara en 10? ¿Y con un `while` normal?

**42.** Se quiere validar el alta de un socio con `nombre` (obligatorio, máximo 30 caracteres), `edad` (entero de 16 a 99) y `email`.

- a) Escribe la validación guardando los errores en un array.
- b) ¿Por qué se guardan todos en vez de parar en el primero?
- c) ¿Qué harías después si el array está vacío?

**43.** Analiza la función:

```php
<?php
function buscar(array $socios, string $nick): ?string {
    foreach ($socios as $s) {
        if ($s["nick"] === $nick) {
            return $s["nombre"];
        }
    }
    return null;
}
$socios = [["nick" => "ana18", "nombre" => "Ana"], ["nick" => "luis26", "nombre" => "Luis"]];
echo buscar($socios, "luis26") ?? "No existe";
echo " / ";
echo buscar($socios, "eva30") ?? "No existe";
```

- a) ¿Qué significa `?string`?
- b) ¿Qué se muestra?
- c) ¿Qué error habría si `return null;` estuviera dentro del `foreach`, después del `if`?

**44.** Analiza este código con `switch`:

```php
<?php
function precio(string $dia): int {
    switch ($dia) {
        case "sabado":
        case "domingo":
            return 12;
        case "miercoles":
            $p = 6;
            break;
        default:
            $p = 8;
    }
    return $p;
}
echo precio("sabado") . "-" . precio("miercoles") . "-" . precio("lunes");
```

- a) ¿Por qué `"sabado"` no lleva código propio?
- b) ¿Qué se muestra?
- c) ¿Qué precio saldría el miércoles si se quita el `break`?

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Analiza el siguiente código, que procesa una colección de importes:

```php
<?php
$importes = [12, 60, 35, 80, 50];
$total = 0;
$i = 0;
while ($i < count($importes)) {
    if ($importes[$i] > 50) {
        $total += $importes[$i];
    }
    $i++;
}
echo $total;
?>
```

- a) Describe cómo cambia `$i` en el bucle y cuándo termina.
- b) Indica qué elementos se suman y el valor que se muestra.
- c) Explica qué ocurriría si se eliminara `$i++`.

**46.** **(Simulacro 1 · Pregunta 2)** Un formulario permite pedir un libro. El usuario escribe «Quijote» y lo envía sin marcar la casilla:

```html
<form action="pedir.php" method="post">
  <input type="text" name="titulo" required>
  <input type="checkbox" name="domicilio" value="1">
  <button type="submit">Pedir</button>
</form>
```

- a) Indica qué claves esperas en `$_POST` y cuáles podrían no existir.
- b) Escribe dos instrucciones que recuperen los campos sin avisos, con un valor por defecto apropiado.
- c) Explica qué comprobación adicional harías antes de tramitar el pedido.

**47.** **(Simulacro 2 · Pregunta 1)** Analiza el siguiente código, que procesa temperaturas:

```php
<?php
$grados = [18, -2, 25, 0, -5];
$bajo_cero = 0;
$i = count($grados) - 1;
while ($i >= 0) {
    if ($grados[$i] < 0) {
        $bajo_cero++;
    }
    $i--;
}
echo $bajo_cero;
?>
```

- a) Describe cómo cambia `$i` y cuándo termina el bucle.
- b) Indica qué elementos se cuentan y qué se muestra.
- c) Explica qué ocurriría si la condición fuera `$i > 0`.

**48.** **(Simulacro 2 · Pregunta 2)** Un formulario permite apuntarse a una excursión. El usuario escribe «3» en las plazas y no elige ningún transporte:

```html
<form action="apuntar.php" method="post">
  <input type="number" name="plazas" min="1" required>
  <input type="radio" name="transporte" value="bus"> Autobús
  <input type="radio" name="transporte" value="tren"> Tren
  <button type="submit">Apuntarme</button>
</form>
```

- a) Indica qué claves llegan en `$_POST` y de qué tipo es el valor de `plazas`.
- b) Escribe dos instrucciones que recuperen los campos sin avisos.
- c) Explica qué comprobarías antes de guardar.

**49.** **(Simulacro 3 · Pregunta 1)** Analiza el siguiente código, que procesa las horas de una semana:

```php
<?php
$horas = ["lunes" => 8, "martes" => 5, "jueves" => 9, "viernes" => 8];
$extra = 0;
$dias = 0;
foreach ($horas as $dia => $cantidad) {
    if ($cantidad >= 8) {
        $extra += $cantidad - 7;
        $dias++;
    }
}
echo "$extra horas en $dias días";
?>
```

- a) Describe qué contienen `$dia` y `$cantidad` en cada vuelta y cuándo termina el bucle.
- b) Indica qué días se suman y qué se muestra.
- c) Explica por qué aquí no hace falta un índice `$i` ni un `$i++`.

**50.** **(Simulacro 3 · Pregunta 2)** Un formulario permite elegir los idiomas de un curso. El usuario escribe su correo y marca «Inglés» y «Francés»:

```html
<form action="idiomas.php" method="post">
  <input type="email" name="correo" required>
  <input type="checkbox" name="idiomas[]" value="en"> Inglés
  <input type="checkbox" name="idiomas[]" value="fr"> Francés
  <input type="checkbox" name="idiomas[]" value="de"> Alemán
  <button type="submit">Enviar</button>
</form>
```

- a) Indica qué contiene `$_POST` y qué pasaría si no marcara ninguno.
- b) Escribe dos instrucciones que recuperen los campos sin avisos.
- c) Explica qué comprobarías antes de tramitarlo.

**51.** **(Simulacro 4 · Pregunta 1)** Analiza el siguiente código, que busca en una lista de códigos:

```php
<?php
$codigos = [15, 22, 8, 40, 31];
$pos = -1;
$i = 0;
while ($i < count($codigos) && $pos === -1) {
    if ($codigos[$i] % 4 === 0) {
        $pos = $i;
    }
    $i++;
}
echo $pos . " / " . $i;
?>
```

- a) Describe cómo cambia `$i` y las dos razones por las que puede terminar el bucle.
- b) Indica qué valores se comprueban y qué se muestra.
- c) Explica qué se mostraría si ningún código fuera múltiplo de 4.

**52.** **(Simulacro 4 · Pregunta 2)** Un buscador de viviendas usa este formulario. El usuario deja «Todas» y escribe 700 en el precio:

```html
<form action="buscar.php" method="get">
  <select name="zona">
    <option value="">Todas</option>
    <option value="centro">Centro</option>
  </select>
  <input type="number" name="max">
  <input type="checkbox" name="mascotas" value="1">
  <button type="submit">Buscar</button>
</form>
```

- a) Indica qué claves llegan, en qué superglobal y cómo queda la URL.
- b) Escribe las instrucciones que recuperan los tres campos sin avisos.
- c) Explica qué comprobarías antes de hacer la búsqueda.
