# NF2 · Parte 01 — Clases y objetos

En NF1 guardábamos los datos de un socio en un **array asociativo** y las operaciones en **funciones sueltas**. En NF2 aprendemos a juntar **datos + operaciones** en una sola pieza: el **objeto**. Es la base de todo NF2: el patrón MVC (Parte 04) y la práctica piden que **el modelo y el controlador sean clases**.

---

## 1. El problema: datos por un lado y funciones por otro

Así lo hacíamos en NF1:

```php
$socio = ["nombre" => "Ana", "edad" => 18, "plan" => "premium"];

function presentar(array $socio): string {
    return "Soy " . $socio["nombre"] . " y tengo " . $socio["edad"] . " años";
}

echo presentar($socio);
```

Funciona, pero:
- **nada obliga** a que el array tenga las claves correctas. Un `"nombe"` mal escrito da un *Warning* lejos de donde está el error;
- la función `presentar` y el array **no están unidos**: con 20 funciones de socio, cuesta saber cuáles van con qué datos.

**La solución de la POO** (Programación Orientada a Objetos): definir **una sola vez** cómo es un socio (**qué datos tiene** y **qué sabe hacer**), y luego crear todos los socios que queramos a partir de esa definición.

## 2. Clase y objeto

| Concepto | Qué es | Ejemplo en el gimnasio |
|---|---|---|
| **Clase** | el **molde**: describe qué datos y qué acciones tendrán los objetos | la ficha en blanco de "Socio" |
| **Objeto** (o **instancia**) | una **cosa concreta** hecha con ese molde, con sus propios datos | la ficha de Ana, la ficha de Pepe |
| **Propiedad** (atributo) | un **dato** del objeto (una variable dentro de la clase) | `nombre`, `edad`, `plan` |
| **Método** | una **acción** del objeto (una función dentro de la clase) | `presentarse()` |

> 📒 **Apunta:**
> - **Clase** = molde. **Objeto** = una cosa hecha con el molde.
> - De una clase se pueden crear **muchos objetos**, cada uno con **sus propios datos**.
> - **Propiedad** = variable de la clase. **Método** = función de la clase.

## 3. Definir una clase

```php
<?php
class Socio
{
    // Propiedades (los datos que tendrá cada socio)
    public string $nombre = "";
    public int $edad = 0;
    public string $plan = "básico";

    // Método (lo que sabe hacer cada socio)
    public function presentarse(): string
    {
        return "Soy " . $this->nombre . " y tengo " . $this->edad . " años";
    }
}
```

- **`class Socio`**: el nombre de una clase empieza por **mayúscula**, por convenio (`Socio`, `ClaseDirigida`).
- **`public`**: se puede usar desde fuera de la clase. En la Parte 02 veremos `private`; de momento, todo `public`.
- **`string`, `int`**: el tipo de la propiedad, como en los parámetros de las funciones de NF1.
- **`= ""`, `= 0`**: el **valor inicial** que tendrá cada objeto nuevo.
- Escribir una clase **no crea ningún socio**: solo dice cómo serán.

## 4. Crear objetos con `new` y usarlos con `->`

```php
$ana = new Socio();          // crea un objeto Socio (con los valores iniciales)
$ana->nombre = "Ana";        // cambia SU propiedad nombre
$ana->edad = 18;

$pepe = new Socio();         // otro objeto, independiente del primero
$pepe->nombre = "Pepe";
$pepe->edad = 65;

echo $ana->presentarse();    // Soy Ana y tengo 18 años
echo $pepe->presentarse();   // Soy Pepe y tengo 65 años
echo $pepe->plan;            // básico (el valor inicial)
```

- **`new Socio()`** crea un objeto nuevo a partir de la clase.
- **`->`** (guion + mayor que) es la **flecha**: entra en el objeto, para leer o cambiar una propiedad (`$ana->nombre`) o para llamar a un método (`$ana->presentarse()`).
- **Ojo:** la propiedad se escribe **sin `$`** después de la flecha: `$ana->nombre`, **no** `$ana->$nombre`.

> 📒 **Apunta:**
> - `$obj = new Clase();` → crea un objeto.
> - `$obj->propiedad` → lee o cambia un dato. `$obj->metodo()` → llama a una acción.
> - Después de `->`, **sin `$`**.

## 5. `$this`: "este objeto"

Dentro de un método, **`$this`** es **el objeto que ha llamado al método**.

```php
public function presentarse(): string
{
    return "Soy " . $this->nombre;
}
```

- Con `$ana->presentarse()`, dentro del método `$this` **es** `$ana`, así que `$this->nombre` vale `"Ana"`.
- Con `$pepe->presentarse()`, `$this` **es** `$pepe`, y vale `"Pepe"`.

El método se escribe **una vez**, pero cada objeto lo ejecuta **con sus propios datos**.

**Error típico:** dentro de un método, escribir `$nombre` en vez de `$this->nombre`. Dentro de un método, `$nombre` es una **variable local** que no existe → *Warning: Undefined variable $nombre*.

> 📒 **Apunta:** dentro de la clase, las propiedades **siempre** se usan con `$this->`. `$this` = el objeto que está ejecutando el método.

## 6. Un método que cambia el objeto

Un método también puede **modificar** las propiedades:

```php
class Socio
{
    public string $plan = "básico";

    public function mejorarPlan(): void
    {
        $this->plan = "premium";
    }
}

$ana = new Socio();
echo $ana->plan;        // básico
$ana->mejorarPlan();
echo $ana->plan;        // premium
```

Esa es la gran ventaja: **el objeto sabe cambiarse a sí mismo**. Quien lo usa no tiene que saber cómo se hace, solo llamar a `mejorarPlan()`.

## 7. Ver lo que hay dentro: `var_dump` y `print_r`

```php
var_dump($ana);
```
```
object(Socio)#1 (3) {
  ["nombre"]=> string(3) "Ana"
  ["edad"]=> int(18)
  ["plan"]=> string(6) "básico"
}
```
- `object(Socio)`: es un objeto de la clase `Socio`.
- `#1`: es el **objeto número 1** creado en este script (`$pepe` sería el `#2`).
- `(3)`: tiene 3 propiedades.

Muy útil para depurar, igual que con los arrays (envuélvelo en `<pre>` para que se lea bien).

## 8. Arrays de objetos

Los objetos se pueden guardar en un array y recorrer con `foreach`, como cualquier otro valor:

```php
$socios = [$ana, $pepe];

foreach ($socios as $socio) {
    echo "<p>" . $socio->presentarse() . "</p>";
}
```

En la Parte 05 haremos justo esto con los datos de un XML: **un objeto por cada elemento** del archivo.

---

## 📝 Ejercicio 1 · La clase `Socio`

Archivo: `ejercicio1_socio/socio.php` (ya creado, vacío).

1. Define la clase **`Socio`** con:
   - las propiedades públicas `nombre` (string, `""`), `edad` (int, `0`) y `plan` (string, `"básico"`);
   - un método **`presentarse(): string`** que devuelva *"Soy Ana, tengo 18 años y mi plan es básico"*;
   - un método **`esJoven(): bool`** que devuelva `true` si tiene de **15 a 20** años;
   - un método **`mejorarPlan(): void`** que cambie el plan a `"premium"`.
2. Debajo de la clase, crea **dos socios**: Ana (18 años) y Pepe (65 años).
3. Muestra en la página, cada cosa en un `<p>`:
   - la presentación de los dos;
   - si Ana es joven y si Pepe es joven (*"Ana es joven: sí"* / *"Pepe es joven: no"*);
   - mejora el plan de Pepe y vuelve a mostrar **su** presentación, y luego la de Ana (¿ha cambiado la de Ana?).
4. Al final, haz un `var_dump` de `$pepe` dentro de un `<pre>`.

**Para probarlo:** `http://localhost/formacion-php/NF2_poo_mvc_xml/RA4_clases_y_objetos/01_clases_y_objetos/ejercicio1_socio/socio.php`

**Experimentos** (como comentarios al final del archivo):
- a) Dentro de `presentarse()`, cambia `$this->nombre` por `$nombre`. ¿Qué pasa?
- b) Escribe `echo $ana->$nombre;` (con `$`). ¿Qué error sale?
- c) Escribe `$ana->apellido = "López";` (una propiedad que **no** está en la clase). ¿Da error? Mira el aviso.
- d) Llama a `$ana->saludar();` (un método que no existe). ¿Qué pasa?

**Preguntas:**
1. ¿Por qué al mejorar el plan de Pepe no cambia el de Ana?
2. ¿Qué diferencia hay entre `Socio` y `$ana`?
3. ¿Qué ventaja tiene `$ana->esJoven()` frente a la función `tipoEdad($edad)` de NF1?

### ✅ Conclusiones del ejercicio 1
- **Los métodos van dentro de la clase** y usan `$this->` para los datos del objeto. Una función **fuera** de la clase es una función normal de NF1: no tiene `$this` y hay que pasarle el objeto.
- **`<?` no es `<?php`**: en XAMPP la etiqueta corta está desactivada, y el navegador muestra el código como texto.
- **Los límites se escriben con la variable en medio**: "de 15 a 20" → `$this->edad >= 15 && $this->edad <= 20`. Con los signos al revés (`<= 15 && >= 20`), la condición nunca se cumple.
- **Sin constructor, `new Socio("Ana", 18)` ignora los datos** sin avisar: el objeto se queda con los valores iniciales. Se crea vacío y se rellena con `$ana->nombre = ...` (el constructor llega en la Parte 02).
- **Cada objeto tiene sus propias propiedades**: `$pepe->mejorarPlan()` no cambia el plan de Ana.
- **Los resultados de los experimentos:**

  | Experimento | Resultado |
  |---|---|
  | a) `$nombre` en vez de `$this->nombre` dentro del método | *Warning: Undefined variable $nombre* |
  | b) `$ana->$nombre` (con `$`) | *Undefined variable $nombre* + *Undefined property: Socio::$* |
  | c) `$ana->apellido = "López"` (propiedad no declarada) | funciona, pero desde PHP 8.2 es *Deprecated* (XAMPP oculta esos avisos). Solo ese objeto la tiene |
  | d) `$ana->saludar()` (método inexistente) | *Fatal error: Call to undefined method Socio::saludar()*: el script se para |

### 🧭 El ejercicio 1 explicado paso a paso

**Estructura del archivo `socio.php`:**
```
<?php
├── 1. class Socio { … }        ← el molde: propiedades + métodos (no crea nada)
├── 2. $ana = new Socio(); …    ← crear objetos y rellenarlos con la flecha
├── 3. echo … presentarse()     ← usar los métodos
├── 4. mejorarPlan() de Pepe    ← cambiar un objeto y ver que el otro no cambia
└── 5. var_dump($pepe)          ← mirar dentro del objeto
```

**Paso 1 · La clase: propiedades y métodos**
```php
class Socio
{
    public string $nombre = "";
    public int $edad = 0;
    public string $plan = "básico";

    public function presentarse(): string
    {
        return "Soy " . $this->nombre . ", tengo " . $this->edad . " años y mi plan es " . $this->plan;
    }

    public function esJoven(): bool
    {
        return $this->edad >= 15 && $this->edad <= 20;   // la comparación ya es true/false
    }

    public function mejorarPlan(): void
    {
        $this->plan = "premium";
    }
}
```
- Los métodos van **dentro** de las llaves de la clase y usan **`$this->`** para los datos del objeto.
- `esJoven()` puede devolver directamente la comparación, sin `if`.

**Paso 2 · Crear los objetos.** Todavía no hay constructor, así que se crean vacíos y se rellenan con la flecha:
```php
$ana = new Socio();
$ana->nombre = "Ana";
$ana->edad = 18;

$pepe = new Socio();
$pepe->nombre = "Pepe";
$pepe->edad = 65;
```

**Paso 3 · Usar los métodos**
```php
echo "<p>" . $ana->presentarse() . "</p>";
echo "<p>" . $ana->nombre . " es joven: " . ($ana->esJoven() ? "sí" : "no") . "</p>";
```
`echo true` mostraría `1`, por eso se traduce a "sí"/"no" con un ternario. El ternario va entre paréntesis para que se calcule **antes** de concatenar.

**Paso 4 · Cambiar un objeto**
```php
$pepe->mejorarPlan();
echo "<p>" . $pepe->presentarse() . "</p>";   // … mi plan es premium
echo "<p>" . $ana->presentarse() . "</p>";    // … mi plan es básico (no cambia)
```

**Paso 5 · Mirar dentro**
```php
echo "<pre>";
var_dump($pepe);       // object(Socio)#2 (3) { ["nombre"]=> "Pepe" … ["plan"]=> "premium" }
echo "</pre>";
```

| Línea | `$ana` | `$pepe` | Se muestra |
|---|---|---|---|
| `new Socio()` ×2 | `""`, 0, básico | `""`, 0, básico | — |
| rellenar con `->` | Ana, 18, básico | Pepe, 65, básico | — |
| `presentarse()` | | | "Soy Ana, tengo 18 años y mi plan es básico" |
| `esJoven()` | `true` | `false` | "Ana es joven: sí" / "Pepe es joven: no" |
| `$pepe->mejorarPlan()` | Ana, 18, **básico** | Pepe, 65, **premium** | — |
