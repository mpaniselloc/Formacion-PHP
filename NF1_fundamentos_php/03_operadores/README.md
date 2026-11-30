# NF1 · Parte 03 — Operadores

Un **operador** es un símbolo que hace algo con uno o varios valores: unirlos, sumarlos, compararlos...

- **03-A:** unir textos y hacer cálculos.
- **03-B:** comparar y combinar condiciones.

---

# 03-A · Unir textos y hacer cálculos

## 1. Concatenar: unir con el punto `.`

```php
$nombre = "Marc";
echo "Hola " . $nombre;          // Hola Marc
echo 'Hola ' . $nombre;          // Hola Marc   ← con simples también funciona
echo "Hola " . $nombre . "!";    // Hola Marc!
```

El punto es **pegamento**: pega lo de la izquierda con lo de la derecha.

⚠️ Los espacios no se ponen solos:

```php
echo "Hola" . $nombre;    // HolaMarc
echo "Hola " . $nombre;   // Hola Marc
```

> 📒
> - `.` = concatenar (unir textos).
> - El espacio lo pones tú, dentro de las comillas.
> - Dos formas de hacer lo mismo: `"Hola $nombre"` o `"Hola " . $nombre`.
> - El punto es más claro cuando la variable va pegada a otro texto: `"Cuesta " . $precio . "€"`.

## 2. Operadores aritméticos

| Operador | Qué hace | Ejemplo | Resultado |
|---|---|---|---|
| `+` | Suma | `10 + 3` | 13 |
| `-` | Resta | `10 - 3` | 7 |
| `*` | Multiplicación | `10 * 3` | 30 |
| `/` | División | `10 / 3` | 3.333... |
| `%` | **Resto** de la división (módulo) | `10 % 3` | 1 |

```
10 entre 3 → cabe 3 veces (3×3 = 9) → sobra 1  →  10 % 3 = 1
```

> 📒
> - `%` = resto de la división.
> - `$n % 2 == 0` → par · `$n % 2 == 1` → impar.
> - Prioridad matemática: primero `*` `/` `%`, después `+` `-`. Si dudas, paréntesis: `(2 + 3) * 4` = 20.
> - ⚠️ En PHP el `+` **no** une textos (en JavaScript sí). Para unir textos, **siempre** el punto.

## 3. Asignación abreviada

| Forma larga | Atajo | Qué hace |
|---|---|---|
| `$x = $x + 5;` | `$x += 5;` | suma 5 |
| `$x = $x - 5;` | `$x -= 5;` | resta 5 |
| `$x = $x * 2;` | `$x *= 2;` | multiplica por 2 |
| `$x = $x + 1;` | `$x++;` | suma 1 (**incrementar**) |
| `$x = $x - 1;` | `$x--;` | resta 1 (**decrementar**) |
| `$t = $t . "más";` | `$t .= "más";` | **añade** texto al final |

> 📒 `++` = sumar 1 (contadores y bucles). `.=` = ir añadiendo texto a una variable.

## 4. ¿Y si uso `+` para unir textos?

```php
echo "Total: " + $total;
```

```
Fatal error: Uncaught TypeError: Unsupported operand types: string + float
```

PHP intenta **sumar** un texto con un número, y no puede.

> 📒 **Dos errores distintos (cae en examen):**
>
> | | Parse error | Fatal error (TypeError) |
> |---|---|---|
> | Cuándo | Al **leer** el archivo, antes de ejecutar | Al **ejecutar** esa línea |
> | Causa | Mal escrito (falta `;`, comillas...) | Bien escrito, pero la operación es imposible |
> | ¿Se ejecuta algo? | ❌ Nada | ✅ Todo lo de **antes** de esa línea; se para ahí |

## ✏️ Ejercicios 03-A

1. **`factura.php`**: `$socio`, `$precioBatido = 3.50`, `$cantidad = 4`. Calcula `$total` y muéstralo **con concatenación**: "Marc ha comprado 4 batidos. Total: 14€". Réstale un descuento de 2€ con `-=` y muestra el nuevo total. Bonus: muestra `$cantidad % 2`.
   Pregunta: ¿qué sale con `echo "Total: " + $total;`?
2. **`atajos.php`**: contador de asistencias con `++` y lista de actividades construida con `.=`.
   Conclusión: `.=` pega el texto **justo al final**, sin añadir nada. Sin el `", "` saldría `SpinningYogaPilates`. Los separadores los pones tú.

---

# 03-B · Comparar y combinar condiciones

## 5. Operadores de comparación

Comparan dos valores y el resultado **siempre es un bool**: `true` o `false`.

| Operador | Pregunta que hace | Ejemplo (`$edad = 17`) | Resultado |
|---|---|---|---|
| `==` | ¿Tienen el mismo **valor**? | `$edad == 17` | true |
| `===` | ¿Mismo valor **y** mismo **tipo**? | `$edad === "17"` | false |
| `!=` | ¿Son distintos (en valor)? | `$edad != 20` | true |
| `!==` | ¿Distintos en valor **o** tipo? | `$edad !== "17"` | true |
| `<` | ¿Menor que? | `$edad < 18` | true |
| `>` | ¿Mayor que? | `$edad > 18` | false |
| `<=` | ¿Menor o igual? | `$edad <= 17` | true |
| `>=` | ¿Mayor o igual? | `$edad >= 18` | false |

### `==` frente a `===`

```php
var_dump(17 == "17");    // bool(true)   ← solo mira el valor
var_dump(17 === "17");   // bool(false)  ← int y string: tipos distintos
```

> 📒
> - `==` compara **valor** (PHP convierte los tipos para comparar).
> - `===` compara **valor y tipo** → es el **estricto** y el más seguro. Úsalo por defecto.
> - Lo que llega de un formulario **siempre es string**: `"17"`, nunca `17`.

### `=` , `==` y `===` (trampa clásica)

> 📒
> - `=` → **asigna** (mete un valor en la caja).
> - `==` → **compara** valor.
> - `===` → **compara** valor y tipo.

### Mostrar un bool: usa `var_dump`

```php
echo true;    // 1
echo false;   // (no sale nada)
var_dump(false);  // bool(false)
```

> 📒 `echo` de un bool engaña: true sale como `1` y false **no sale**. Para ver un bool, `var_dump`.

## 6. Operadores lógicos

Combinan varias comparaciones en una.

| Operador | Se lee | Es `true` cuando... |
|---|---|---|
| `&&` | Y | **las dos** partes son true |
| `\|\|` | O | **al menos una** es true |
| `!` | NO | da la vuelta: true ↔ false |

```php
$edad = 25;
$pagada = true;

var_dump($edad >= 18 && $pagada);   // true  (las dos se cumplen)
var_dump($edad < 18 || $pagada);    // true  (basta con una)
var_dump(!$pagada);                 // false (lo contrario de true)
```

### Tablas de verdad

| A | B | A `&&` B | A `\|\|` B |
|---|---|---|---|
| true | true | **true** | **true** |
| true | false | false | **true** |
| false | true | false | **true** |
| false | false | false | false |

> 📒
> - `&&` → exigente: tienen que cumplirse **todas**.
> - `||` → generoso: basta con **una**.
> - `!` → lo contrario.
> - Ejemplo de rango: "entre 15 y 20" → `$edad >= 15 && $edad <= 20`.

## ✏️ Ejercicios 03-B

1. **`comparaciones.php`**: predice en la libreta el resultado de varias comparaciones entre `$edad = 17` y `$edadTexto = "17"`, y después compruébalo con `var_dump`.
   Conclusiones:
   - `>=` se lee "mayor **o igual**": 17 >= 17 es true. No olvidar la parte "o igual".
   - La **última** instrucción antes de `?>` puede ir sin `;` porque `?>` cierra la instrucción. Aun así, **ponlo siempre**: si después añades otra línea, saltará un Parse error.
2. **`acceso.php`**: reglas de acceso y descuentos de un gimnasio con `&&`, `||` y `!`.
   Conclusiones:
   - El resultado de una comparación se puede **guardar en una variable**: `$puedeEntrar = $cuotaPagada && !$sancionado;`
   - "**Más de** 60" es `> 60`; "60 **o más**" es `>= 60`. Prueba siempre el valor del límite (60).
   - Los paréntesis agrupan como en matemáticas: `($edad >= 15 && $edad <= 20) || $edad > 60`.
