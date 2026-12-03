# NF1 · Parte 07 — Funciones

Una **función** es un trozo de código con **nombre** que escribes **una vez** y usas **todas las veces** que quieras.

- **07-A:** crear funciones, parámetros y `return`.
- **07-B:** ámbito de las variables y funciones de texto que trae PHP.

---

# 07-A · Crear funciones, parámetros y `return`

## 1. ¿Para qué sirve una función?

En la Parte 06 escribiste esto **muchas veces**:

```php
number_format($cuota, 2, ",", ".") . "€"
```

Si mañana el jefe quiere los precios con el símbolo delante (`€30,50`), tendrías que buscarlo y cambiarlo en **todos** los sitios. Con una función lo escribes **una sola vez**, le pones un nombre y la **llamas** donde la necesites:

```php
echo formatearPrecio(30.5);    // 30,50€
echo formatearPrecio(25);      // 25,00€
```

Ya conoces muchas funciones: `count()`, `var_dump()`, `number_format()`, `in_array()`... Las trae PHP hechas. Ahora vas a **crear las tuyas**.

> 📒 **Función** = bloque de código con nombre, que se escribe una vez y se **llama** (usa) muchas. Ventajas: no repites código y, si hay que cambiar algo, se cambia **en un solo sitio**.

## 2. Crear y llamar a una función

```php
// 1. DEFINIR (crear) la función
function saludar() {
    echo "<p>¡Bienvenido al gimnasio!</p>";
}

// 2. LLAMAR (usar) la función
saludar();
saludar();     // se puede llamar las veces que quieras
```

Las partes:

```
function  saludar  ()  { ... }
   │         │      │     └── el CUERPO: lo que hace
   │         │      └──────── paréntesis (aquí irán los datos que recibe)
   │         └─────────────── el NOMBRE (camelCase, como las variables, pero SIN $)
   └───────────────────────── palabra reservada para crearla
```

⚠️ **Definir no es ejecutar.** Al definir la función, PHP la **guarda**, pero no hace nada. Solo se ejecuta cuando la **llamas**: `saludar();`.

> 📒
> - Definir: `function nombre() { ... }` → solo la guarda.
> - Llamar: `nombre();` → la ejecuta. **Con paréntesis** (sin ellos no es una llamada).
> - Nombre: verbo + qué hace, en camelCase y sin `$`: `saludar`, `calcularTotal`, `formatearPrecio`.
> - Si llamas a una función que no existe → `Fatal error: Call to undefined function despedir()`.

## 3. Parámetros: darle datos a la función

Una función que siempre hace lo mismo sirve de poco. Con **parámetros**, le pasas datos y trabaja con ellos:

```php
function saludar($nombre) {
    echo "<p>¡Hola, $nombre!</p>";
}

saludar("Marc");    // ¡Hola, Marc!
saludar("Laura");   // ¡Hola, Laura!
```

- **Parámetro**: la variable que pones en la **definición** (`$nombre`). Es como una caja vacía.
- **Argumento**: el valor que pasas al **llamar** (`"Marc"`). Es lo que se mete en la caja.

Con varios parámetros, separados por comas. **El orden importa**: el primer argumento va al primer parámetro, y así sucesivamente.

```php
function presentar($nombre, $edad) {
    echo "<p>$nombre tiene $edad años</p>";
}

presentar("Marc", 35);    // Marc tiene 35 años
presentar(35, "Marc");    // 35 tiene Marc años  ← orden equivocado
```

Si pasas **menos** argumentos de los que necesita:

```
Fatal error: Uncaught ArgumentCountError: Too few arguments to function saludar(), 0 passed ... and exactly 1 expected
```

> 📒
> - **Parámetro** = la variable en la definición. **Argumento** = el valor en la llamada.
> - Se asignan **por orden**.
> - Faltan argumentos → `Fatal error: ArgumentCountError`.

## 4. `return`: que la función **devuelva** un resultado

Hasta ahora, las funciones hacían `echo`: **muestran** algo, pero no te dan nada que puedas guardar. Con `return`, la función **devuelve** un valor y tú decides qué hacer con él:

```php
function calcularIva($precio) {
    return $precio * 0.21;
}

$iva = calcularIva(100);          // guardarlo en una variable → 21
echo calcularIva(50);             // mostrarlo → 10.5
$total = 100 + calcularIva(100);  // usarlo en una operación → 121
```

Piénsalo así: **`echo` es decirlo en voz alta**; **`return` es dártelo en la mano**. Lo que se dice en voz alta no lo puedes guardar; lo que te dan en la mano, sí.

| | `echo` dentro de la función | `return` |
|---|---|---|
| Qué hace | **Muestra** en la página | **Devuelve** el valor a quien llamó |
| ¿Puedo guardarlo en una variable? | ❌ No (la variable queda `NULL`) | ✅ Sí |
| ¿Puedo usarlo en una cuenta o en un `if`? | ❌ No | ✅ Sí |

⚠️ `return` **termina** la función: lo que haya debajo, dentro de la función, ya no se ejecuta.

```php
function esMayorDeEdad($edad) {
    return $edad >= 18;     // devuelve true o false
    echo "Esto nunca se ve";
}

if (esMayorDeEdad(20)) {
    echo "<p>Puede firmar el contrato</p>";
}
```

> 📒
> - `return valor;` → la función **devuelve** ese valor y **termina**.
> - Regla: las funciones **calculan y devuelven** (`return`); quien la llama decide si la **muestra** (`echo`).
> - Una función que devuelve `true`/`false` se nombra como una pregunta: `esMayorDeEdad`, `tieneDescuento`, `estaActivo`.

## 5. Parámetros con valor por defecto

Un parámetro puede tener un valor **por si no te lo pasan**:

```php
function calcularCuota($precio, $descuento = 0) {
    return $precio - $descuento;
}

echo calcularCuota(30);      // 30  → $descuento vale 0 (por defecto)
echo calcularCuota(30, 5);   // 25  → $descuento vale 5
```

⚠️ Los parámetros con valor por defecto van **al final**.

> 📒 `$parametro = valor` → es **opcional**: si no se pasa, toma ese valor. Siempre **detrás** de los obligatorios.

## 6. Tipos: decir qué recibe y qué devuelve (PHP 8)

Puedes indicar el **tipo** de cada parámetro y del valor que devuelve:

```php
function formatearPrecio(float $precio): string {
    return number_format($precio, 2, ",", ".") . "€";
}
```

- `float $precio` → el parámetro debe ser un número con decimales.
- `: string` (después del paréntesis) → la función devuelve un texto.

Si le pasas algo que no encaja:

```php
formatearPrecio("abc");
// Fatal error: Uncaught TypeError: formatearPrecio(): Argument #1 ($precio) must be of type float, string given
```

> 📒 Los tipos (`int`, `float`, `string`, `bool`, `array`) son **opcionales**, pero ayudan: si alguien pasa un dato equivocado, PHP avisa **enseguida** con un `TypeError`, en vez de dar un resultado raro más tarde.

## ✏️ Ejercicios 07-A

Todos en esta carpeta (`07_funciones/`).

### Ejercicio 1 · `precios.php`

1. Crea una función `formatearPrecio($precio)` que **devuelva** (con `return`, sin `echo`) el precio con 2 decimales, coma decimal y el símbolo €: `30.5` → `"30,50€"`.
2. Crea una función `calcularIva($precio)` que **devuelva** el 21% del precio.
3. Crea una función `calcularTotal($precio)` que **devuelva** el precio más su IVA. *Usa `calcularIva` dentro de `calcularTotal`: una función puede llamar a otra.*
4. Con la cuota de 30.50€, muestra en tres `<p>` (usando las tres funciones):
   *"Cuota: 30,50€"*, *"IVA (21%): 6,41€"*, *"Total: 36,91€"*.
5. Prueba el experimento: crea `$resultado = formatearPrecio(30.5);` y haz `var_dump($resultado);`. Después cambia el `return` por un `echo` **dentro** de la función y repite el `var_dump`.

**Preguntas:**
- En el paso 5, ¿qué sale en el `var_dump` con `return` y qué sale con `echo`? ¿Por qué?
- Si mañana los precios se muestran como `"€30,50"`, ¿cuántas líneas tienes que cambiar?

> **Conclusiones:**
> - Las funciones se pueden **anidar en la llamada**: `formatearPrecio(calcularIva($precio))`. PHP calcula primero lo de **dentro** (el IVA) y el resultado se lo pasa a la de **fuera** (el formato).
> - Una función puede **usar otra** dentro: `calcularTotal` llama a `calcularIva`. Si cambia el IVA, se cambia en un solo sitio.
> - `var_dump($resultado)` con `return` → `string(9) "30,50 €"`. Con `echo` dentro de la función → el precio **se muestra** en la página, pero `$resultado` vale **`NULL`**: la función no ha devuelto nada.
> - `string(9)` cuenta **bytes**, no letras: el `€` ocupa **3 bytes** en UTF-8 (5 + espacio + 3 = 9).
> - Para cambiar el formato de **todos** los precios (`"€30,50"`), se toca **una sola línea**: el `return` de `formatearPrecio`.

### Ejercicio 2 · `cuotas.php` (funciones que devuelven bool y valores por defecto)

Vamos a reutilizar lo de las Partes 03, 04 y 06, ahora con funciones.

1. Crea `tieneDescuento($edad)`, que **devuelva** `true` si el socio es joven (de 15 a 20, ambos incluidos) **o** senior (más de 60), y `false` si no. *(Una sola línea con `return`.)*
2. Crea `calcularCuota($precioBase, $edad)`, que devuelva el precio con un **20% de descuento** si `tieneDescuento($edad)` es true, o el precio base si no.
3. Crea `estadoSocio($activo)`, que devuelva `"Activo"` o `"Inactivo"`.
4. Crea `saludar($nombre, $saludo = "Hola")`, que devuelva por ejemplo *"Hola, Marc"*. Llámala una vez **sin** el segundo argumento y otra con `"Buenos días"`.
5. Copia el array `$socios` de `socios.php` (Parte 06) y muestra una tabla con: *Nombre, Edad, Cuota, Estado*. La cuota se calcula con `calcularCuota(30, $socio["edad"])` y se muestra con `formatearPrecio` (cópiala del ejercicio 1).

**Preguntas:**
- Compara tu tabla con la de `socios.php`: ¿cuántos `if` y ternarios hay ahora **dentro del `foreach`**? ¿Qué ventaja tiene?
- ¿Qué pasa si llamas a `saludar()` **sin ningún** argumento? ¿Qué tipo de error es?

> **Conclusiones:**
> - Si una variable **ya es bool**, se usa tal cual: `return $activo ? "Activo" : "Inactivo";`. Compararla con un texto (`$activo == "activo"`) funciona **de rebote** (`true == "activo"` da true porque un texto con letras cuenta como verdadero), pero con `===` fallaría siempre.
> - Una comparación **ya devuelve** true o false: `return (...) || (...);`. Añadir `? true : false` o un `if` que devuelve true/false es redundante.
> - Con las funciones, el `foreach` de la tabla queda **sin ningún `if` ni ternario**: cada celda es una llamada. La lógica vive en las funciones (se prueba y se cambia en un sitio) y el bucle solo **muestra**.
> - `saludar("Marc")` usa el valor por defecto (`"Hola"`); `saludar("Marc", "Buenos días")` lo sustituye.
> - `saludar()` sin argumentos → `Fatal error: Uncaught ArgumentCountError: Too few arguments to function saludar(), 0 passed ... and at least 1 expected`. El "at least 1": `$nombre` es obligatorio y `$saludo`, opcional.
> - Los separadores los pones tú: con `" , "` sale `"Hola , Marc"`; lo correcto es `", "`.
