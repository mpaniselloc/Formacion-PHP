# RA2 · PHP integrado en HTML

> Contesta en la libreta antes de mirar el [solucionario](../solucionario/RA2.md).

## A · Tipo test

**1.** ¿Qué hace `<?= $nombre ?>`?

- a) Crea la variable `$nombre`
- b) Compara `$nombre` con un valor
- c) Muestra el valor de `$nombre`, igual que `<?php echo $nombre; ?>`
- d) Escribe un comentario

**2.** ¿Cómo empieza siempre el nombre de una variable en PHP?

- a) Con `@`
- b) Con `var`
- c) Con `$`
- d) Con `#`

**3.** ¿Qué diferencia hay entre `==` y `===`?

- a) `==` solo sirve para números
- b) `===` compara valor y tipo; `==` convierte los tipos antes de comparar
- c) `===` asigna y `==` compara
- d) Ninguna

**4.** ¿Qué operador une dos cadenas en PHP?

- a) El ampersand `&`
- b) El punto `.`
- c) El signo `+`
- d) La coma `,`

**5.** ¿De qué tipo es el resultado de `10 / 4`?

- a) `bool`
- b) `float`
- c) `int`
- d) `string`

**6.** ¿Cuánto vale `17 % 5`?

- a) 3
- b) 85
- c) 2
- d) 3.4

**7.** ¿Qué valor tiene `(int) "12abc"`?

- a) "12"
- b) 12
- c) 0
- d) Da un error y para

**8.** ¿Qué diferencia hay entre comillas dobles y simples?

- a) Las simples son solo para un carácter
- b) Con dobles se sustituyen las variables; con simples se escriben tal cual
- c) Ninguna
- d) Con simples se sustituyen las variables; con dobles no

**9.** ¿Qué valor NO se considera falso en un `if`?

- a) `0`
- b) `""`
- c) `"false"`
- d) `null`

**10.** Una variable creada fuera de una función, ¿se puede usar dentro directamente?

- a) No, salvo que se pase como parámetro o se use `global`
- b) Sí, si se llama igual
- c) Sí, siempre
- d) Solo si es un número

**11.** ¿Qué hace `declare(strict_types=1)`?

- a) Obliga a declarar todas las variables
- b) Convierte `==` en `===`
- c) Impide que PHP convierta solo los tipos escalares al llamar a funciones con tipos declarados
- d) Muestra más errores en pantalla

**12.** ¿Qué función muestra el valor **y el tipo** de una variable?

- a) `var_dump()`
- b) `count()`
- c) `print`
- d) `echo`

**13.** ¿Para qué sirve `htmlspecialchars()`?

- a) Para proteger las consultas SQL
- b) Para dar formato a los números
- c) Para poner en mayúsculas
- d) Para que los caracteres especiales se muestren como texto y no como HTML

**14.** ¿Cuál es la salida de `echo 5 <=> 8;`?

- a) 0
- b) 1
- c) true
- d) -1

## B · Preguntas cortas

**15.** ¿Qué es el tipado dinámico?

**16.** Nombra los tipos simples de PHP con un ejemplo de cada uno.

**17.** ¿Qué diferencia hay entre `$a = 5`, `$a == 5` y `$a === 5`?

**18.** ¿Qué hace el operador ternario? Escribe un ejemplo.

**19.** ¿Qué hace el operador `??`?

**20.** ¿Qué diferencia hay entre `++$i` y `$i++`?

**21.** ¿Qué hace `return` y en qué se diferencia de `echo`?

**22.** ¿Qué significan `&&`, `||` y `!`?

**23.** ¿Qué es una superglobal? Pon tres ejemplos.

**24.** ¿Qué tipos de comentarios se pueden escribir en un archivo PHP con HTML? ¿Cuáles llegan al navegador?

## C · Leer y corregir código

**25.** ¿Qué se muestra?

```php
<?php
$codigo = "007";
$numero = (int) $codigo;
$a = ($codigo == 7);
$b = ($codigo === $numero);
?>
<p>Taquilla <?= "T-" . $numero ?></p>
<p><?= $a && !$b ? "Correcto" : "Error" ?></p>
```

**26.** ¿Qué se muestra?

```php
<?php
$cuota = 30;
function rebajar(): int {
    $cuota = 20;
    return $cuota;
}
echo rebajar() . " - " . $cuota;
```

**27.** ¿Qué se muestra?

```php
<?php
$i = 5;
echo $i++;
echo " ";
echo $i;
echo " ";
echo ++$i;
```

**28.** ¿Qué se muestra?

```php
<?php
$precio = 12.5;
$meses = 4;
echo "Total: " . $precio * $meses . " €";
echo "<br>";
echo 'Total: $precio';
```

**29.** ¿Qué se muestra?

```php
<?php
var_dump("10" == 10);
var_dump("10" === 10);
var_dump("abc" == 0);
var_dump(null ?? "vacío");
```

**30.** ¿Qué se muestra?

```php
<?php
function saludar(string $nombre, string $saludo = "Hola"): string {
    return "$saludo, $nombre";
}
echo saludar("Ana") . " / " . saludar("Luis", "Adiós");
```

**31.** Este código tiene un error. ¿Cuál es y cómo se arregla?

```php
<?php
$total = 20
echo "Total: " + $total;
```

**32.** El nombre lo ha escrito un usuario. ¿Qué se envía al navegador?

```php
<?php
$nombre = "<b>Ana</b>";
echo htmlspecialchars($nombre);
```

## D · Preguntas tipo examen (5 puntos)

**33.** Analiza este fragmento:

```php
<?php
$texto = "3.90";
$precio = (float) $texto;
$entero = (int) $precio;
$igual = ($texto == $precio);
?>
<p><?= $entero ?></p>
<p><?= $igual ? "Coinciden" : "No coinciden" ?></p>
```

- a) ¿Qué tipo tiene cada variable?
- b) ¿Redondea `(int)`?
- c) ¿Qué muestran los dos párrafos?

**34.** Analiza este fragmento:

```php
<?php
$total = 10;
function sumar(int $total): int {
    $total += 5;
    return $total;
}
sumar($total);
?>
<p><?= $total ?></p>
<p><?= sumar($total) ?></p>
```

- a) ¿Por qué la llamada `sumar($total);` no cambia nada?
- b) ¿Qué muestra cada párrafo?
- c) ¿Cómo harías que `$total` valiera 15?

**35.** Calcula lo que se muestra y explica cada paso:

```php
<?php
$unidades = 3;
$tarifa = 19.5;
$total = $unidades * $tarifa;
$socio = true;
$final = $socio ? $total - 8.5 : $total;
?>
<p>Total: <?= $final ?> €</p>
<p><?= $final >= 50 && $final < 100 ? "Envío gratis" : "Envío 5 €" ?></p>
```

**36.** Un compañero dice: «Con PHP puedo mezclar código y HTML, así que da igual cómo lo haga». Explica qué hace PHP con el HTML que está fuera de sus etiquetas, y di dos buenas prácticas al mezclarlos.

**37.** Analiza este fragmento:

```php
<?php
$codigo = "0150";
$numero = (int) $codigo;
$mismo = ($codigo == $numero);
$identico = ($codigo === $numero);
?>
<p>Ref: <?= $codigo . "/" . $numero ?></p>
<p><?= $mismo && $identico ? "Iguales" : "Distintos" ?></p>
```

- a) ¿Qué ocurre al convertir `$codigo` en entero?
- b) Razona el resultado de las dos comparaciones.
- c) ¿Qué muestran los párrafos?

**38.** Analiza este fragmento:

```php
<?php
$descuento = 5;
function aplicar(float $precio): float {
    global $descuento;
    $descuento = 10;
    return $precio - $descuento;
}
?>
<p><?= $descuento ?></p>
<p><?= aplicar(50) ?></p>
<p><?= $descuento ?></p>
```

- a) ¿Qué hace `global`?
- b) ¿Qué muestra cada párrafo?
- c) ¿Cómo lo escribirías sin `global` y por qué es mejor?

**39.** Analiza este fragmento:

```php
<?php
$edad = 0;
$nombre = "";
$plan = null;
?>
<p><?= $plan ?? "Sin plan" ?></p>
<p><?= $edad ?? "Sin edad" ?></p>
<p><?= $nombre ?: "Anónimo" ?></p>
```

- a) ¿Qué mira `??`?
- b) ¿Qué mira `?:`?
- c) ¿Qué muestra cada párrafo?

**40.** Explica qué muestra este código y por qué:

```php
<?php
$a = 7;
$b = 2;
echo $a / $b . "|";
echo intdiv($a, $b) . "|";
echo $a % $b . "|";
echo $a ** $b . "|";
echo ($a > $b && $b > 5) ? "sí" : "no";
```

- a) Indica el resultado de cada línea.
- b) ¿Qué tipo tienen `$a / $b` e `intdiv($a, $b)`?
- c) ¿Para qué usarías `%`?

**41.** Analiza esta función:

```php
<?php
function mensaje(int $plazas): string {
    if ($plazas === 0) {
        return "Completo";
    }
    return "Quedan $plazas";
    echo "Fin";
}
$texto = mensaje(3);
echo "[" . mensaje(0) . "][" . $texto . "]";
```

- a) ¿Se ejecuta alguna vez `echo "Fin"`?
- b) ¿Qué se muestra?
- c) ¿Qué indican `int $plazas` y `: string`?

**42.** Un usuario ha escrito su comentario en un formulario y se muestra así:

```php
<?php
$comentario = "<h1>¡Hola!</h1>";
?>
<div><?= $comentario ?></div>
<div><?= htmlspecialchars($comentario) ?></div>
```

- a) ¿Qué HTML se envía en cada `div`?
- b) ¿Qué ve el usuario?
- c) ¿Qué ataque evita la segunda forma?

**43.** Este archivo da un error y no muestra nada:

```php
<?php
$nombre = "Ana"
$edad = "18";
if ($edad = 20) {
    echo 'Hola $nombre';
}
```

- a) Encuentra los tres fallos.
- b) ¿Cuál impide que se ejecute todo el archivo?
- c) Escribe la versión corregida para saludar solo si tiene 18 años o más.

**44.** Analiza cómo se guardan estos valores:

```php
<?php
$a = 10;
$b = $a;
$b++;
$c = &$a;
$c = 50;
echo "$a $b $c";
```

- a) ¿Qué diferencia hay entre `$b = $a` y `$c = &$a`?
- b) ¿Qué se muestra?
- c) ¿Qué pasaría si quitaras el `&`?

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Se dispone del siguiente fragmento PHP integrado en una página:

```php
<?php
$entrada = "012";
$unidades = (int) $entrada;
$correcto = ($unidades === 12);
$mismoTipo = ($entrada === $unidades);
?>
<p>Lote: <?= "L" . $unidades ?></p>
<p><?= $correcto && !$mismoTipo ? "Aceptado" : "Rechazado" ?></p>
```

- a) Explica qué ocurre al convertir `$entrada` en un entero y qué tipo tienen `$unidades`, `$correcto` y `$mismoTipo`.
- b) Razona el resultado de las dos comparaciones y de la condición del ternario.
- c) Escribe el contenido de los dos párrafos.

**46.** **(Simulacro 1 · Pregunta 2)** Analiza este fragmento:

```php
<?php
$estado = "Abierto";
function cambiarEstado(): string {
    $estado = "Cerrado";
    return $estado;
}
?>
<p><?= $estado ?></p>
<p><?= cambiarEstado() ?></p>
<p><?= $estado ?></p>
```

- a) Razona si la asignación de dentro de la función modifica la variable de fuera.
- b) Indica qué se muestra en cada párrafo y cómo influye `return`.

**47.** **(Simulacro 2 · Pregunta 1)** Se dispone del siguiente fragmento:

```php
<?php
$texto = "25 euros";
$precio = (int) $texto;
$barato = ($precio < 30);
$igual = ($texto == $precio);
?>
<p>Precio: <?= $precio . " €" ?></p>
<p><?= $barato && $igual ? "Oferta" : "Normal" ?></p>
```

- a) Explica el resultado de la conversión y el tipo de cada variable.
- b) Razona las dos comparaciones y la condición (PHP 8).
- c) Escribe el contenido de los dos párrafos.

**48.** **(Simulacro 2 · Pregunta 2)** Analiza este fragmento:

```php
<?php
$puntos = 10;
function duplicar(int $puntos): int {
    $puntos = $puntos * 2;
    return $puntos;
}
$resultado = duplicar($puntos);
?>
<p><?= $puntos ?></p>
<p><?= $resultado ?></p>
```

- a) Razona si `duplicar()` modifica la variable `$puntos` definida fuera.
- b) Indica qué se muestra en cada párrafo y qué ocurriría si se quitara la línea del `return`.

**49.** **(Simulacro 3 · Pregunta 1)** Se dispone del siguiente fragmento:

```php
<?php
$nota = "7.5";
$media = (float) $nota;
$aprobado = ($media >= 5);
$exacta = ($nota === 7.5);
?>
<p>Nota: <?= $media + 1 ?></p>
<p><?= $aprobado || $exacta ? "Apto" : "No apto" ?></p>
```

- a) Explica la conversión y los tipos de `$media`, `$aprobado` y `$exacta`.
- b) Razona las comparaciones y el resultado de la condición.
- c) Escribe los dos párrafos y di qué cambiaría si `||` fuera `&&`.

**50.** **(Simulacro 3 · Pregunta 2)** Analiza este fragmento:

```php
<?php
$color = "Rojo";
function pintar(string $color): string {
    return "Color: " . $color;
    $color = "Verde";
}
?>
<p><?= pintar("Azul") ?></p>
<p><?= pintar($color) ?></p>
<p><?= $color ?></p>
```

- a) Razona qué relación hay entre el parámetro `$color` y la variable de fuera.
- b) Indica qué muestra cada párrafo y explica qué ocurre con la línea que está después de `return`.

**51.** **(Simulacro 4 · Pregunta 1)** Se dispone del siguiente fragmento:

```php
<?php
$aforo = "100";
$dentro = 60;
$libres = $aforo - $dentro;
$lleno = ($libres === 0);
$numerico = is_int($aforo);
?>
<p>Libres: <?= $libres ?></p>
<p><?= !$lleno && !$numerico ? "Pasar" : "Esperar" ?></p>
```

- a) Explica qué ocurre al restar una cadena y un entero, y qué tipo tienen `$libres`, `$lleno` y `$numerico`.
- b) Razona el valor de `$lleno`, de `$numerico` y de la condición.
- c) Escribe el contenido de los dos párrafos.

**52.** **(Simulacro 4 · Pregunta 2)** Analiza este fragmento:

```php
<?php
$contador = 1;
function siguiente(): int {
    global $contador;
    $contador++;
    return $contador;
}
?>
<p><?= siguiente() ?></p>
<p><?= siguiente() ?></p>
<p><?= $contador ?></p>
```

- a) Razona si en este caso la función modifica la variable definida fuera.
- b) Indica qué muestra cada párrafo y qué ocurriría sin la línea `global`.
