# NF1 · Parte 04 — Condicionales

Un **condicional** permite que el programa **tome decisiones**: hacer una cosa u otra según se cumpla o no una condición.

- **04-A:** `if`, `else`, `elseif`.
- **04-B:** `switch`, `match` y operador ternario _(pendiente)_.

---

# 04-A · `if`, `else`, `elseif`

## 1. `if`: "si pasa esto, haz esto"

```php
if (condición) {
    // se ejecuta SOLO si la condición es true
}
```

```php
$cuotaPagada = true;

if ($cuotaPagada) {
    echo "<p>Bienvenido al gimnasio</p>";
}
```

- `if` = "si".
- Entre **paréntesis** `( )`, la condición: cualquier cosa que dé **true o false** (todo lo de la Parte 03).
- Entre **llaves** `{ }`, lo que se hace si es true.
- Si es false, PHP **se salta** el bloque entero y sigue después de la `}`.

> 📒
>
> - La condición va entre `( )`; el código a ejecutar entre `{ }`.
> - **No** se pone `;` después de `if (...)` ni después de `}`.
> - Lo de dentro de las llaves se **sangra** (tabulador) para ver qué está dentro.

## 2. `else`: "y si no, haz esto otro"

```php
if ($cuotaPagada) {
    echo "<p>Bienvenido al gimnasio</p>";
} else {
    echo "<p>Tienes la cuota pendiente</p>";
}
```

`else` = "si no". **Siempre** se ejecuta uno de los dos bloques, nunca los dos ni ninguno.

> 📒 `if` + `else` = **dos caminos**. Se ejecuta exactamente uno.
> `else` **no lleva condición**: recoge "todo lo demás".

## 3. `elseif`: más de dos caminos

```php
$edad = 65;

if ($edad < 15) {
    echo "Infantil";
} elseif ($edad <= 20) {
    echo "Joven";
} elseif ($edad <= 60) {
    echo "Adulto";
} else {
    echo "Senior";
}
```

### Cómo lo lee PHP (MUY IMPORTANTE)

PHP comprueba las condiciones **de arriba abajo**, y **en cuanto una es true** ejecuta su bloque y **se salta todas las demás**.

Con `$edad = 65`:

```
¿65 < 15?   → false → sigo
¿65 <= 20?  → false → sigo
¿65 <= 60?  → false → sigo
else        → "Senior"  ✔
```

Con `$edad = 18`:

```
¿18 < 15?   → false → sigo
¿18 <= 20?  → true  → "Joven" ✔ → FIN, no miro nada más
```

Fíjate: en el segundo `elseif` no hace falta poner `$edad >= 15 && $edad <= 20`. Si hemos llegado ahí es porque el primero fue false, así que **ya sabemos** que la edad es 15 o más.

> 📒
>
> - Se comprueba **de arriba abajo**. **La primera** que sea true gana; las demás ni se miran.
> - Por eso **el orden importa**: las condiciones más concretas o pequeñas, primero.
> - Termina con un `else` para recoger los casos que no hayas previsto.
> - `elseif` (junto) y `else if` (separado) funcionan igual en PHP.

### Trampa: el orden equivocado

```php
if ($edad <= 60) {
    echo "Adulto";
} elseif ($edad <= 20) {   // ❌ NUNCA llega aquí
    echo "Joven";
}
```

Con 18 años: `18 <= 60` ya es true → sale "Adulto". El `elseif` de "Joven" es **código muerto**: nunca se ejecutará.

## 4. `if` independientes frente a `elseif`

```php
// Dos if SEPARADOS: se comprueban LOS DOS, pueden ejecutarse ambos
if ($edad > 18) { echo "Mayor de edad. "; }
if ($edad > 60) { echo "Senior. "; }
// Con 65 → "Mayor de edad. Senior."

// if + elseif: UNA sola cadena, solo se ejecuta UNO
if ($edad > 60) { echo "Senior"; }
elseif ($edad > 18) { echo "Mayor de edad"; }
// Con 65 → "Senior"
```

> 📒 `if` separados → **varias** cosas pueden cumplirse. `elseif` → **solo una** (son opciones excluyentes).

## ✏️ Ejercicios 04-A

1. **`nivel.php`**: según `$asistencias` del mes, mostrar el nivel del socio: 0 → "Inactivo", de 1 a 7 → "Ocasional", de 8 a 15 → "Habitual", más de 15 → "Fanático".
   Conclusiones:
   - Probar los **valores frontera** (7/8, 15/16): ahí es donde fallan los `>` / `>=`.
   - El `else` final recoge **todo** lo que no cumple lo anterior, también valores absurdos: con `-3` sale "Fanático". El `else` no comprueba nada; solo dice "si nada de lo anterior...".
   - **Reto sin `&&`:** como cada `elseif` solo se alcanza si lo de arriba fue false, basta con el límite superior:
     `== 0` → `<= 7` → `<= 15` → `else`. Más corto y más fácil de leer.
     Ojo: ahora `-3` da "Ocasional" (cae en `<= 7`). Al quitar condiciones, cambia lo que pasa con los valores no previstos.
2. **`avisos.php`**: avisos de un socio que pueden salir **varios a la vez** → decidir entre `if` separados o cadena `elseif`.
   Conclusiones:
   - Con `if` separados salen los **3** avisos. Con la cadena solo sale **el de la cuota**: es la primera condición true, y las demás ya no se leen.
   - Pregunta para elegir: *"¿puede cumplirse más de una a la vez?"* Sí → `if` separados. No → cadena `elseif`.
   - El `else` final es **opcional**: si no hay nada que hacer cuando no se cumple ninguna, no se pone.
   - Si la variable ya es bool, no la compares: `if (!$cuotaPagada)` mejor que `if ($cuotaPagada == false)`.
