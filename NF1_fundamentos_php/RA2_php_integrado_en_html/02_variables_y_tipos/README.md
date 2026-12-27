# NF1 · Parte 02 — Variables y tipos

## 1. ¿Qué es una variable?

Una **caja con nombre** donde guardas un dato para usarlo después.

```php
$nombre = "Marc";
echo $nombre;   // Marc
```

- `$` → indica que es una variable (en PHP **todas** empiezan por `$`).
- `nombre` → el nombre de la caja.
- `=` → **asignar**: mete lo de la derecha en la caja de la izquierda (no significa "igual a").
- `;` → fin de la instrucción.

### Un valor cada vez

```php
$actividad = "Spinning";   //  caja: [ Spinning ]
$actividad = "Yoga";       //  caja: [ Yoga ]   ← Spinning ya no existe
```

> 📒 Una variable guarda **UN** valor. Al asignarle uno nuevo, el anterior **se pierde para siempre**.

### Reglas para los nombres

> 📒
> - Siempre empiezan por `$`.
> - Después del `$`, una **letra** o `_`, nunca un número (`$1nombre` ❌).
> - Sin espacios ni acentos (`$mi nombre` ❌, `$añoNacimiento` ⚠️ evítalo).
> - Distingue mayúsculas: `$nombre` y `$Nombre` son **dos cajas distintas**.
> - Para varias palabras, **camelCase**: `$fechaNacimiento`, `$cuotaMensual`.

## 2. Tipos de datos

| Tipo | Qué guarda | Ejemplo |
|---|---|---|
| **string** | Texto (entre comillas) | `$nombre = "Marc";` |
| **int** | Número entero | `$edad = 35;` |
| **float** | Número con decimales (con **punto**) | `$cuota = 19.90;` |
| **bool** | Verdadero o falso | `$pagada = true;` |
| **null** | Caja vacía, sin valor | `$telefono2 = null;` |

PHP deduce el tipo solo por lo que guardas: **tipado dinámico**.

> 📒 **Trampa típica:**
> `$edad = 35;` → int · `$edad = "35";` → **string**.
> **Cualquier** comilla (doble o simple) convierte el valor en texto.

## 3. `var_dump()`: la lupa del programador

`echo` muestra **el valor**. `var_dump()` muestra **tipo y valor**.

```php
var_dump("Marc");  // string(4) "Marc"   ← 4 = número de caracteres
var_dump(35);      // int(35)
var_dump("35");    // string(2) "35"
var_dump(19.90);   // float(19.9)         ← los ceros finales sobran
var_dump(true);    // bool(true)
var_dump(null);    // NULL
```

> 📒 `echo` = para el usuario. `var_dump` = para el programador (depurar). En la versión final **no se deja ningún `var_dump`**.

## 4. Comillas dobles vs simples

```php
$actividad = "Spinning";
echo "Hoy toca $actividad";   // Hoy toca Spinning     ← dobles: SUSTITUYEN la variable
echo 'Hoy toca $actividad';   // Hoy toca $actividad   ← simples: texto TAL CUAL
```

> 📒 Dobles `" "` → meten dentro el valor de las variables. Simples `' '` → texto literal.
> (Con simples también se puede mostrar una variable, uniéndola con el punto: ver Parte 03.)

## 5. Saltos de línea en la página

> 📒 Un salto de línea en el código **NO** es un salto de línea en la página: el navegador lo ignora.
> Para saltar de línea en la página → `<br>` o `<p>`.

## ✏️ Ejercicios

Todos en esta carpeta (`02_variables_y_tipos/`).

### Ejercicio 1 · `ficha.php`

Ficha de un socio del gimnasio.

1. Esqueleto HTML y, dentro del `<body>`, un bloque PHP.
2. Crea **5 variables**, una de cada tipo:
   - el nombre del socio (string)
   - su edad (int)
   - la cuota mensual, con decimales (float)
   - si tiene la cuota pagada (bool)
   - su segundo teléfono, que no tiene (null)
3. Haz un `var_dump()` de **cada una**.
4. Un `echo` con comillas **dobles** que muestre: *"El socio X tiene Y años"*.

**Pregunta:** en el `var_dump` de la edad, ¿qué saldría si la escribieras entre comillas? Pruébalo.

> **Conclusión:** `$edad = 35` → `int(35)`; `$edad = "35"` → `string(2) "35"`. `19.90` se muestra `float(19.9)`. Los `var_dump` salen seguidos porque el navegador ignora los saltos de línea del código.

### Ejercicio 2 · `comillas.php`

1. Crea `$actividad` con el texto `"Spinning"`.
2. Muestra *"Hoy toca $actividad"* **dos veces**, una con comillas **dobles** y otra con **simples**, cada una en su `<p>`.
3. **Cambia el valor** de `$actividad` a `"Yoga"` (sin crear otra variable) y vuelve a mostrar la frase con comillas dobles.

**Preguntas:** ¿qué diferencia hay entre las dos primeras frases? En la tercera, ¿qué ha pasado con "Spinning"? ¿Dónde está ahora?

> **Conclusión:** dobles → `Hoy toca Spinning`; simples → `Hoy toca $actividad`. "Spinning" se ha perdido: una variable guarda un solo valor.
