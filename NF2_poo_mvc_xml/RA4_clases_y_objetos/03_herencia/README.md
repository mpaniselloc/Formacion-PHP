# NF2 · Parte 03 — Herencia

En el gimnasio no solo hay **socios**: también hay **monitores**. Los dos tienen nombre y edad, y los dos se presentan. Pero el socio tiene un **plan** y el monitor una **especialidad**. Si hacemos dos clases separadas, **repetimos** el nombre, la edad, los getters… La **herencia** permite escribir lo común **una sola vez**.

---

## 1. La idea: una clase "padre" con lo común

```
               Persona               ← clase PADRE (lo común: nombre, edad, presentarse)
              /        \
          Socio        Monitor       ← clases HIJAS (heredan todo + añaden lo suyo)
       (+ plan)     (+ especialidad)
```

- La clase **padre** (o *superclase*) tiene lo que es **común** a todos.
- Cada clase **hija** (o *subclase*) **hereda** todo lo del padre y **añade** lo suyo.
- Se lee como **"es un"**: un Socio **es una** Persona; un Monitor **es una** Persona. Si la frase "X es un Y" no tiene sentido, no es herencia.

> 📒 **Apunta:**
> - **Herencia** = una clase hija recibe todo lo de la clase padre y añade lo suyo.
> - Se usa cuando "la hija **es un** padre": Socio **es una** Persona.
> - Lo común se escribe **una vez**, en el padre.

## 2. `extends`: heredar

```php
class Persona
{
    public function __construct(
        protected string $nombre,
        protected int $edad
    ) {}

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function presentarse(): string
    {
        return "Soy " . $this->nombre . " y tengo " . $this->edad . " años";
    }
}

class Monitor extends Persona     // ← Monitor hereda de Persona
{
}

$luis = new Monitor("Luis", 30);  // usa el constructor de Persona
echo $luis->getNombre();          // Luis  ← método heredado
echo $luis->presentarse();        // Soy Luis y tengo 30 años
```

`Monitor` está **vacía**, y aun así tiene constructor, `getNombre()` y `presentarse()`: los **hereda** de `Persona`.

## 3. `protected`: privado, pero visible para las hijas

Ya conocemos `public` y `private`. Con la herencia aparece el tercero:

| Visibilidad | Dentro de la clase | En las clases **hijas** | Desde fuera |
|---|---|---|---|
| `public` | ✅ | ✅ | ✅ |
| **`protected`** | ✅ | ✅ | ❌ |
| `private` | ✅ | ❌ | ❌ |

- **`private`** es **solo** de esa clase. Si `Persona` tiene `private int $edad`, dentro de `Monitor` escribir `$this->edad` **no funciona**: sale *Warning: Undefined property: Monitor::$edad*.
- **`protected`** es privado **para el mundo**, pero las **hijas sí lo ven**. Desde fuera, `$luis->nombre` da *Fatal error: Cannot access protected property*.

**Regla práctica:** en una clase pensada para tener hijas, las propiedades que las hijas necesiten van **`protected`**.

> 📒 **Apunta:** **`protected`** = como `private` desde fuera, pero las **clases hijas** sí pueden usarlo con `$this->`.

## 4. La hija añade lo suyo: constructor propio y `parent::__construct`

El monitor necesita además una **especialidad**. Le damos un constructor propio que recibe los tres datos:

```php
class Monitor extends Persona
{
    private string $especialidad;

    public function __construct(string $nombre, int $edad, string $especialidad)
    {
        parent::__construct($nombre, $edad);   // 1) el padre guarda nombre y edad
        $this->especialidad = $especialidad;    // 2) la hija guarda lo suyo
    }

    public function getEspecialidad(): string
    {
        return $this->especialidad;
    }
}

$luis = new Monitor("Luis", 30, "spinning");
```

- **`parent::`** significa "**de la clase padre**". `parent::__construct($nombre, $edad)` ejecuta el constructor de `Persona`, que guarda el nombre y la edad.
- **Si la hija tiene constructor propio y olvidas `parent::__construct`**, el constructor del padre **no se ejecuta**. El nombre y la edad quedan sin valor, y al usarlos: *Typed property Persona::$nombre must not be accessed before initialization*.
- Se escribe con **dos puntos dobles** (`::`), no con la flecha.

> 📒 **Apunta:** si la hija tiene **su propio constructor**, lo primero es llamar a **`parent::__construct(...)`** con los datos del padre. Si no, lo del padre queda vacío.

## 5. Sobrescribir un método (y aprovechar el del padre)

Una hija puede **volver a escribir** un método que ya tiene el padre, con el **mismo nombre**. Eso se llama **sobrescribir** (*override*). Cuando el objeto es de la hija, se usa **su** versión:

```php
class Monitor extends Persona
{
    // … constructor …

    public function presentarse(): string
    {
        return parent::presentarse() . ". Soy monitor de " . $this->especialidad;
    }
}

echo $luis->presentarse();
// Soy Luis y tengo 30 años. Soy monitor de spinning
```

- **`parent::presentarse()`** llama a la versión **del padre**, que devuelve *"Soy Luis y tengo 30 años"*. La hija **añade** su parte detrás.
- Así no se repite el código del padre: si un día cambia la presentación de `Persona`, cambia también la del monitor.

> 📒 **Apunta:**
> - **Sobrescribir** = la hija escribe un método con el **mismo nombre** que el del padre; se usa el de la hija.
> - **`parent::metodo()`** = llamar a la versión del padre desde la hija.

## 6. Polimorfismo: tratar distintos objetos igual

Como `Socio` y `Monitor` **son** `Persona`, todos tienen `presentarse()`. Podemos guardarlos en un array y recorrerlos **sin preocuparnos de qué tipo es cada uno**:

```php
$personas = [
    new Socio("Ana", 18, "premium"),
    new Monitor("Luis", 30, "spinning"),
];

foreach ($personas as $persona) {
    echo "<p>" . $persona->presentarse() . "</p>";
}
// Soy Ana y tengo 18 años. Mi plan es premium
// Soy Luis y tengo 30 años. Soy monitor de spinning
```

La **misma llamada** (`$persona->presentarse()`) hace **cosas distintas** según el objeto: cada uno usa **su** versión. Eso es el **polimorfismo** ("muchas formas").

## 7. `instanceof`: ¿de qué clase es?

```php
var_dump($luis instanceof Monitor);   // true
var_dump($luis instanceof Persona);   // true  ← también, porque un Monitor ES una Persona
var_dump($luis instanceof Socio);     // false
```

Útil dentro de un `foreach` para hacer algo solo con un tipo:

```php
foreach ($personas as $persona) {
    if ($persona instanceof Monitor) {
        echo "<p>Monitor: " . $persona->getEspecialidad() . "</p>";
    }
}
```

## 8. Clases abstractas (para saber reconocerlas)

A veces la clase padre **no tiene sentido por sí sola**: en el gimnasio no hay "personas" a secas, solo socios y monitores. Se marca como **`abstract`**:

```php
abstract class Persona { … }

new Persona("X", 20);     // ❌ Fatal error: Cannot instantiate abstract class Persona
new Monitor("Luis", 30, "spinning");   // ✅
```

Una clase **abstracta** solo sirve **para heredar de ella**: no se pueden crear objetos suyos.

---

## 📝 Ejercicio 1 · Personas del gimnasio

Archivo: `ejercicio1_personas/personas.php` (ya creado, vacío).

1. Clase **`Persona`**:
   - propiedades **`protected`** `nombre` (string) y `edad` (int), recibidas en el constructor;
   - `getNombre()` y `getEdad()`;
   - `presentarse(): string` → *"Soy Ana y tengo 18 años"*.
2. Clase **`Socio extends Persona`**:
   - propiedad `private` `plan` (string, por defecto `"básico"`);
   - constructor propio que reciba nombre, edad y plan, y llame a **`parent::__construct`**;
   - `getPlan()`;
   - **sobrescribe** `presentarse()` usando `parent::presentarse()` → *"Soy Ana y tengo 18 años. Mi plan es premium"*.
3. Clase **`Monitor extends Persona`**:
   - propiedad `private` `especialidad` (string);
   - constructor propio con **`parent::__construct`**;
   - `getEspecialidad()`;
   - **sobrescribe** `presentarse()` → *"Soy Luis y tengo 30 años. Soy monitor de spinning"*.
4. Crea un array `$personas` con **dos socios** (Ana, 18, premium; Pepe, 65, con el plan por defecto) y **dos monitores** (Luis, 30, spinning; Marta, 41, pilates).
5. Con un **`foreach`**, muestra la presentación de cada uno en un `<p>`.
6. Con otro `foreach` e **`instanceof`**, muestra solo los monitores: *"Clase de spinning con Luis"*.

**Para probarlo:** `http://localhost/formacion-php/NF2_poo_mvc_xml/RA4_clases_y_objetos/03_herencia/ejercicio1_personas/personas.php`

**Experimentos** (te los respondo yo en comentarios, como siempre):
- a) Quita la llamada a `parent::__construct` del constructor de `Monitor`. ¿Qué pasa al presentarse?
- b) Cambia `protected` por `private` en las propiedades de `Persona`. ¿Funciona `presentarse()` de `Persona`? ¿Y el de las hijas si usan `$this->nombre`?
- c) Escribe `echo $personas[0]->nombre;` desde fuera. ¿Qué error sale?
- d) Borra el `presentarse()` de `Monitor`. ¿Qué muestra el `foreach` para los monitores?

**Preguntas:**
1. ¿Qué ventaja tiene la herencia frente a escribir `Socio` y `Monitor` por separado?
2. ¿Qué diferencia hay entre `private` y `protected`?
3. ¿Para qué sirve `parent::`? Pon los dos usos que has visto.
4. ¿Por qué el mismo `$persona->presentarse()` muestra cosas distintas?

### ✅ Conclusiones del ejercicio 1
- **El tipo de retorno no es obligatorio**, pero es una promesa que PHP comprueba: con `: string`, un `return` olvidado da error; sin tipo, la función devuelve `null` en silencio. Mejor ponerlo siempre.
- **Para sobrescribir, el nombre tiene que ser idéntico.** Con `presentarte` en vez de `presentarse`, el monitor seguía usando la versión de `Persona`, **sin ningún aviso**.
- **Al concatenar con `parent::presentarse()`**, lo que se añade empieza por el separador (`". Mi plan es "`), porque la frase del padre termina en "años".
- **`getNombre()` funciona en las hijas sin escribirlo**: se hereda.
- **`instanceof` es necesario** antes de llamar a un método que solo tiene una hija (`getEspecialidad()`).
- **Los resultados de los experimentos:**

  | Experimento | Resultado |
  |---|---|
  | a) sin `parent::__construct` en `Monitor` | *Typed property Persona::$nombre must not be accessed before initialization* al presentar a Luis |
  | b) `private` en `Persona` | sigue funcionando si las hijas usan `parent::presentarse()`; si usan `$this->nombre`: *Undefined property: Monitor::$nombre* |
  | c) `$personas[0]->nombre` desde fuera | *Cannot access protected property Socio::$nombre* |
  | d) sin `presentarse()` en `Monitor` | sin error: usa el del padre (sin la especialidad) |

### 🧭 El ejercicio 1 explicado paso a paso

**Estructura del archivo:**
```
<?php
├── 1. class Persona            ← padre: nombre y edad protected, getters, presentarse()
├── 2. class Socio extends …    ← hija: + plan, parent::__construct, presentarse() sobrescrito
├── 3. class Monitor extends …  ← hija: + especialidad, igual que Socio
├── 4. $personas = [ … ]        ← array con objetos de las dos hijas
├── 5. foreach → presentarse()  ← polimorfismo
└── 6. foreach + instanceof     ← solo los monitores
```

**Paso 1 · El padre**
```php
class Persona
{
    protected string $nombre;      // protected: las hijas lo ven, desde fuera no
    protected int $edad;

    public function __construct(string $nombre, int $edad)
    {
        $this->nombre = $nombre;
        $this->edad = $edad;
    }

    public function getNombre(): string { return $this->nombre; }
    public function getEdad(): int { return $this->edad; }

    public function presentarse(): string
    {
        return "Hola, soy " . $this->nombre . " y tengo " . $this->edad . " años";
    }
}
```

**Paso 2 · La hija `Socio`**
```php
class Socio extends Persona
{
    private string $plan;

    public function __construct(string $nombre, int $edad, string $plan = "básico")
    {
        parent::__construct($nombre, $edad);   // el padre guarda nombre y edad
        $this->plan = $plan;                    // la hija guarda lo suyo
    }

    public function getPlan(): string { return $this->plan; }

    public function presentarse(): string      // mismo nombre → sobrescribe
    {
        return parent::presentarse() . ". Mi plan es " . $this->plan;
    }
}
```

**Paso 3 · La hija `Monitor`**: igual, con `especialidad` (sin valor por defecto) y *". Soy monitor de "*.

**Pasos 4 y 5 · Array y polimorfismo**
```php
$personas = [
    new Socio("Ana", 18, "premium"),
    new Socio("Pepe", 65),
    new Monitor("Luis", 30, "spinning"),
    new Monitor("Marta", 41, "pilates"),
];

foreach ($personas as $persona) {
    echo "<p>" . $persona->presentarse() . "</p>";   // cada uno usa SU versión
}
```

**Paso 6 · Solo los monitores**
```php
foreach ($personas as $persona) {
    if ($persona instanceof Monitor) {
        echo "<p>Clase de " . $persona->getEspecialidad() . " con " . $persona->getNombre() . "</p>";
    }
}
```

| Objeto | Clase | `presentarse()` que se ejecuta | Resultado |
|---|---|---|---|
| Ana | `Socio` | el de `Socio` → `parent::` + plan | "Hola, soy Ana y tengo 18 años. Mi plan es premium" |
| Pepe | `Socio` | el de `Socio` | "… Mi plan es básico" (por defecto) |
| Luis | `Monitor` | el de `Monitor` → `parent::` + especialidad | "Hola, soy Luis y tengo 30 años. Soy monitor de spinning" |
| Marta | `Monitor` | el de `Monitor` | "… Soy monitor de pilates" |
