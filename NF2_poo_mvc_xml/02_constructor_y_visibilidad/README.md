# NF2 · Parte 02 — Constructor y visibilidad

En la Parte 01 vimos dos problemas:
- para crear un socio había que escribir **tres líneas** (`new` y dos asignaciones), y si olvidabas una, el socio se quedaba con el nombre `""` o con 0 años;
- cualquiera podía hacer **`$ana->edad = -5;`** y el objeto se lo tragaba.

Esta parte resuelve los dos: el **constructor** obliga a dar los datos al crear el objeto, y la **visibilidad** (`private`) impide tocarlos desde fuera sin pasar por los métodos.

---

## 1. El constructor: `__construct`

El **constructor** es un método especial que PHP **ejecuta solo, automáticamente, al hacer `new`**. Sirve para darle al objeto sus datos iniciales.

```php
class Socio
{
    public string $nombre;
    public int $edad;

    public function __construct(string $nombre, int $edad)
    {
        $this->nombre = $nombre;   // propiedad del objeto = parámetro recibido
        $this->edad = $edad;
    }
}

$ana = new Socio("Ana", 18);    // ✅ los datos van entre los paréntesis de new
echo $ana->nombre;              // Ana
```

- Se llama **`__construct`**, con **dos guiones bajos** delante.
- Lo que escribes entre los paréntesis de **`new Socio(...)`** llega a los **parámetros** del constructor.
- **`$this->nombre = $nombre;`**: a la izquierda, la **propiedad** del objeto (con `$this->`); a la derecha, el **parámetro** (una variable local). Se llaman igual, pero son cosas distintas.
- Si faltan datos, `new Socio()` da **error**: *ArgumentCountError: Too few arguments to function Socio::__construct(), 0 passed … and at least 2 expected*. Ya no es posible crear un socio "a medias".

> 📒 **Apunta:**
> - **`__construct`** (dos guiones bajos) se ejecuta **solo** al hacer `new`.
> - `new Socio("Ana", 18)` → `"Ana"` y `18` llegan a los parámetros del constructor.
> - Dentro: `$this->nombre = $nombre;` → propiedad = parámetro.

## 2. Parámetros con valor por defecto

Igual que en las funciones de NF1, un parámetro puede tener un valor **por defecto**. Así es **opcional**:

```php
public function __construct(string $nombre, int $edad, string $plan = "básico")
{
    $this->nombre = $nombre;
    $this->edad = $edad;
    $this->plan = $plan;
}

$ana = new Socio("Ana", 18);              // plan = "básico"
$pepe = new Socio("Pepe", 65, "premium"); // plan = "premium"
```

Los opcionales van **siempre al final** de la lista.

## 3. Forma corta (PHP 8): promoción de propiedades

Como lo de "declarar la propiedad + recibir el parámetro + asignarlo" se repite siempre, PHP 8 permite hacerlo **todo en los paréntesis del constructor**:

```php
class Socio
{
    public function __construct(
        private string $nombre,
        private int $edad,
        private string $plan = "básico"
    ) {
        // vacío: PHP ya ha creado las propiedades y las ha rellenado
    }
}
```

Poner la visibilidad (`private`, `public`) **delante del parámetro** hace tres cosas a la vez: **declara** la propiedad, **recibe** el valor y lo **asigna**. Es exactamente igual que la forma larga.

> 📒 **Apunta:** en PHP 8, `__construct(private string $nombre)` = declarar `private string $nombre;` + `$this->nombre = $nombre;`. Las dos formas son válidas; en el examen, usa la que entiendas mejor.

## 4. Visibilidad: `public` y `private`

La **visibilidad** dice **desde dónde** se puede usar una propiedad o un método:

| Palabra | Desde dentro de la clase | Desde fuera (`$ana->...`) |
|---|---|---|
| **`public`** | ✅ | ✅ |
| **`private`** | ✅ | ❌ *Fatal error* |
| `protected` | ✅ | ❌ (lo veremos en la Parte 03, con la herencia) |

```php
class Socio
{
    private int $edad;
    …
}

$ana = new Socio("Ana", 18);
echo $ana->edad;     // ❌ Fatal error: Cannot access private property Socio::$edad
$ana->edad = -5;     // ❌ el mismo error: tampoco se puede cambiar
```

Desde **fuera**, una propiedad `private` **no se puede leer ni cambiar**. Desde **dentro** de la clase (en sus métodos, con `$this->edad`) sí.

## 5. Encapsulación: getters y setters

Si las propiedades son privadas, ¿cómo se leen o se cambian? A través de **métodos públicos** que la clase ofrece. Esto se llama **encapsulación**: los datos están "encerrados" y solo se accede a ellos por las **puertas** que la clase decide.

- **Getter** (`get`): un método que **devuelve** una propiedad.
- **Setter** (`set`): un método que **cambia** una propiedad, **comprobando antes** que el valor sea válido.

```php
class Socio
{
    public function __construct(private string $nombre, private int $edad) {}

    // Getter: solo lectura
    public function getEdad(): int
    {
        return $this->edad;
    }

    // Setter con validación: solo acepta edades de 14 a 99
    public function setEdad(int $edad): bool
    {
        if ($edad < 14 || $edad > 99) {
            return false;          // no cambia nada y avisa de que no se ha podido
        }
        $this->edad = $edad;
        return true;
    }
}

$ana = new Socio("Ana", 18);
echo $ana->getEdad();          // 18
$ana->setEdad(-5);             // false → la edad sigue siendo 18
$ana->setEdad(19);             // true  → ahora 19
```

**Esta es la gran ventaja:** es **imposible** que un socio tenga una edad de -5, porque la única forma de cambiarla es `setEdad()`, y `setEdad()` lo comprueba. Si una propiedad **no** debe cambiar nunca (por ejemplo, el nombre), simplemente **no se le hace setter**.

> 📒 **Apunta:**
> - **Encapsulación** = propiedades `private` + métodos `public` para usarlas.
> - **Getter** `getX()` → devuelve el dato. **Setter** `setX($valor)` → lo cambia **si es válido**.
> - Sin setter = el dato no se puede cambiar desde fuera (solo lectura).

## 6. Los tipos también protegen

Con los tipos en los parámetros, PHP comprueba lo que llega:

| Llamada | Resultado |
|---|---|
| `new Socio("Ana", 18)` | ✅ |
| `new Socio("Pepe", "65")` | ✅ PHP convierte el texto `"65"` en el número 65 |
| `new Socio("Ana", "hola")` | ❌ *TypeError: Argument #2 ($edad) must be of type int, string given* |

Por eso, cuando los datos vienen de un formulario (siempre texto), se validan **antes** de crear el objeto, como hicimos en NF1.

## 7. ¿Qué pongo público y qué privado?

**Regla práctica:**
- **Propiedades → `private`**, casi siempre. Así nadie las cambia sin control.
- **Métodos que usa quien tiene el objeto → `public`** (`presentarse`, `getEdad`, `setEdad`…).
- **Métodos de ayuda que solo usa la propia clase → `private`.**

---

## 📝 Ejercicio 1 · El socio con constructor y propiedades privadas

Archivo: `ejercicio1_socio_privado/socio.php` (ya creado, vacío).

1. Define la clase **`Socio`** con:
   - un **constructor** que reciba `nombre` (string), `edad` (int) y `plan` (string, **por defecto `"básico"`**), guardados en propiedades **`private`**. Puedes usar la forma larga o la corta de PHP 8;
   - los getters **`getNombre()`**, **`getEdad()`** y **`getPlan()`**;
   - un setter **`setEdad(int $edad): bool`** que solo acepte edades de **14 a 99**: si la edad no es válida, no cambia nada y devuelve `false`; si lo es, la cambia y devuelve `true`;
   - **no** hagas `setNombre`: el nombre no se puede cambiar;
   - los métodos `presentarse()`, `esJoven()` y `mejorarPlan()` de la Parte 01.
2. Crea a **Ana** (18 años, plan por defecto) y a **Pepe** (65 años, plan `"premium"`) **en una sola línea cada uno**.
3. Muestra, cada cosa en un `<p>`:
   - las dos presentaciones;
   - *"Edad de Ana: 18"*, usando el getter;
   - intenta poner a Ana **10 años** con `setEdad`: muestra *"No se ha podido cambiar la edad"* o *"Edad cambiada"* según lo que devuelva, y vuelve a mostrar su edad;
   - lo mismo con **19 años**.

**Para probarlo:** `http://localhost/formacion-php/NF2_poo_mvc_xml/02_constructor_y_visibilidad/ejercicio1_socio_privado/socio.php`

**Experimentos** (como comentarios al final del archivo):
- a) Escribe `echo $ana->edad;`. ¿Qué pasa? ¿Y con `$ana->edad = 50;`?
- b) Crea un socio sin datos: `$x = new Socio();`. ¿Qué error sale?
- c) Crea `new Socio("Luis", "hola")`. ¿Y `new Socio("Luis", "30")`?
- d) Escribe el constructor como `__constructor` (mal escrito) y crea a Ana. ¿Qué pasa con sus datos?

**Preguntas:**
1. ¿Qué ventaja tiene que `edad` sea `private` con un `setEdad()`, frente a dejarla `public`?
2. ¿Por qué no hacemos un `setNombre()`?
3. ¿Cuándo se ejecuta el constructor? ¿Hay que llamarlo a mano?
