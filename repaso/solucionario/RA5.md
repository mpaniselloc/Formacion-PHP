# RA5 · Separación de responsabilidades: MVC — Solucionario

> Respuestas de [preguntas/RA5.md](../preguntas/RA5.md), con la misma numeración.

## A · Tipo test

**1.** ¿Qué significan las siglas MVC?

✅ **a)** Modelo, Vista, Controlador

Es un patrón para separar datos, presentación y coordinación.

**2.** ¿Qué parte se encarga de consultar la base de datos?

✅ **d)** El modelo

El modelo encapsula el acceso a los datos y devuelve arrays u objetos, sin HTML.

**3.** ¿Qué parte genera el HTML?

✅ **a)** La vista

La vista recibe los datos ya preparados y solo los representa.

**4.** ¿Qué hace el controlador?

✅ **d)** Recibe la petición, pide datos al modelo y elige la vista

Coordina: no debería contener ni SQL ni bloques grandes de HTML.

**5.** ¿Dónde debería ir `SELECT * FROM productos`?

✅ **d)** En el modelo

Si mañana cambia la tabla, solo hay que tocar el modelo.

**6.** ¿Qué puede contener una vista sin romper el patrón?

✅ **a)** Un `foreach` que recorre los datos recibidos

Las estructuras sencillas para mostrar datos son normales en una vista.

**7.** ¿Qué es un router o punto de entrada?

✅ **d)** Un archivo, normalmente `index.php`, que recibe todas las peticiones y decide qué controlador las atiende

Por ejemplo, `index.php?accion=tienda` llama a `$controlador->tienda()`.

**8.** Se quiere cambiar el color y la distribución de un listado. ¿Qué se modifica?

✅ **c)** La vista (y su CSS)

Es solo presentación. Que no haya que tocar nada más es la ventaja de MVC.

**9.** Cambia la regla «un socio es joven con menos de 30 años». ¿Dónde se modifica?

✅ **d)** En el modelo

Es una regla de negocio, del dominio de la aplicación.

**10.** ¿Qué debe devolver un método del modelo que obtiene productos?

✅ **b)** Los datos, por ejemplo un array

Así el mismo método sirve para una página HTML, para un JSON o para una prueba.

**11.** ¿Cómo llegan los datos del controlador a la vista en nuestros proyectos?

✅ **c)** El controlador crea la variable y hace `require` de la vista, que la puede usar

`require` mete el código de la vista en el mismo ámbito, así que ve las variables del método.

**12.** ¿Dónde se comprueba si el usuario tiene permiso para una acción?

✅ **d)** En el controlador, antes de procesar la petición

Ocultar el botón está bien, pero no protege: se puede llamar a la URL directamente.

**13.** ¿Qué hace `simplexml_load_file("productos.xml")` si el archivo no existe?

✅ **a)** Devuelve `false` y emite un aviso

Conviene comprobar el resultado antes de recorrerlo.

**14.** En una arquitectura MVC, ¿cuál es el orden normal?

✅ **d)** Petición → controlador → modelo → controlador → vista → respuesta

El controlador está en medio: habla con el modelo y después elige la vista.

## B · Preguntas cortas

**15.** Explica la responsabilidad de cada parte de MVC en una frase.

- **Modelo:** obtiene y guarda los datos y aplica las reglas del dominio.
- **Vista:** muestra los datos que recibe.
- **Controlador:** atiende la petición, coordina al modelo y elige la vista o la respuesta.

**16.** Da tres ventajas de usar MVC.

- **Mantenimiento:** se cambia el diseño sin tocar la lógica.
- **Reutilización:** el mismo modelo sirve para una página, una API o una app.
- **Trabajo en equipo y pruebas:** cada parte se puede hacer y probar por separado.

**17.** ¿Qué relación hay entre MVC y las tres capas (presentación, negocio, datos)?

Se parecen, pero no son lo mismo. La **vista** es presentación; el **modelo** reúne el acceso a datos y las reglas de negocio; el **controlador** coordina. Las tres capas hablan de cómo se reparte toda la aplicación, y MVC de cómo se organiza el código que atiende las peticiones.

**18.** ¿Qué significa «vista tonta»?

Que la vista no decide ni calcula: solo muestra lo que le dan, con `if`, `foreach` y `<?= ?>`. Si hay que calcular algo, llega hecho desde el modelo o el controlador.

**19.** ¿Qué datos necesita una vista que lista productos? ¿Qué no debería conocer?

Necesita un array de productos con los campos que muestra (nombre, precio, imagen, si está en promoción). **No** debería conocer la conexión, las credenciales ni las consultas SQL.

**20.** ¿Por qué se usa `require __DIR__ . "/../vista/lista.php"` en un controlador?

`__DIR__` es la carpeta del archivo actual (la del controlador). Desde ahí se sube una carpeta y se entra en `vista`. Así la ruta funciona siempre, sin depender de desde dónde se ejecute.

**21.** ¿Quién hace la redirección después de un login correcto y por qué?

El **controlador**, porque decide la respuesta. El modelo solo contesta si el usuario es válido, y la vista solo muestra el formulario.

**22.** ¿Qué ventaja tiene que el modelo lea hoy un XML y mañana una base de datos?

Si el método sigue devolviendo los datos con la misma forma, solo se cambia el **modelo**. El controlador y la vista no se enteran.

**23.** ¿Cómo se lee en SimpleXML una etiqueta hija y un atributo?

La etiqueta con `->`: `$producto->nombre`. El atributo con corchetes: `$producto["id"]`. Los dos devuelven objetos, así que se convierten con `(string)` o `(float)` al operar o comparar.

**24.** ¿Qué distribución de carpetas usarías en un proyecto MVC?

- `index.php`: punto de entrada (router).
- `controlador/`: las clases controladoras.
- `modelo/`: las clases de datos.
- `vista/`: las plantillas, con cabecera y pie comunes.
- `css/`, `img/`: archivos públicos.

## C · Leer y corregir código

**25.** Clasifica cada línea en modelo, vista o controlador.

- **Modelo:** 1 y 5.
- **Vista:** 2.
- **Controlador (o router):** 3 y 4.

**26.** ¿Qué se muestra? ¿Qué papel tiene cada parte?

**Se envía al navegador:**

```
<li>Yoga</li><li>Spinning</li>
```

`ClaseModelo` da los datos y `ClaseControlador` los pide. Falla la separación: el controlador está haciendo de **vista** con ese `echo`. El `foreach` debería estar en un archivo de `vista/`.

**27.** ¿Qué está mal en este modelo?

El modelo está generando HTML. Debe **devolver** los datos con `return $this->leer();`, y la vista pintará los `<h2>`. Así, además, se podría reutilizar en una API.

**28.** ¿Qué se muestra?

**Se envía al navegador:**

```
1-Goma 2-Esterilla 30
```

`$xml` es la raíz `<tienda>`. `$p["id"]` lee un atributo y `$p->nombre` una etiqueta. El precio se convierte a `float` para sumarlo.

**29.** ¿Qué se muestra?

**Se envía al navegador:**

```
bool(false)
bool(true)
```

`$p["promo"]` es un **objeto** de SimpleXML, no un texto, así que con `===` nunca es igual a `"si"`. Al convertirlo con `(string)`, sí.

**30.** Este router tiene un problema cuando se escribe `?accion=hola`. ¿Cuál?

No hay `default`, así que se devuelve una página en blanco. Conviene añadir `default: http_response_code(404); echo "Página no encontrada";` o llevar al inicio.

**31.** ¿Por qué es mala idea `$controlador->{$_GET["accion"]}();` como router?

Porque el usuario decide qué método se ejecuta. Podría llamar a cualquier método público, aunque no fuera una página. Es mejor un `switch` o una **lista de acciones permitidas**.

**32.** El controlador hace esto. ¿Qué ocurre y por qué?

Falla: la variable se llama `$socios` en el controlador y `$listaSocios` en la vista. Saldrá *Undefined variable* y un aviso en el `foreach`. Los nombres tienen que coincidir.

## D · Preguntas tipo examen (5 puntos)

**33.** Una web de reservas necesita tres cambios: poner el listado en tarjetas en vez de en tabla, considerar «casi llena» una clase con menos de 3 plazas (antes eran 5), y que solo los entrenadores puedan cancelar clases.

- a) Tarjetas → **vista**, porque es presentación. «Casi llena» → **modelo**, porque es una regla de negocio. Solo entrenadores → **controlador**, que comprueba el permiso antes de hacer la acción (puede apoyarse en una clase de seguridad).
- b) Un array de clases con nombre, horario, plazas libres y un indicador ya calculado, por ejemplo `casi_llena` a `true` o `false`.

**34.** Este código está en `vista_socios.php` (`$db` es una conexión PDO):

- a) La consulta (`query` y `fetchAll`) y la regla de joven/senior.
- b) Una solución posible:

```php
// modelo/SocioModelo.php
class SocioModelo {
    public function __construct(private PDO $db) {}
    public function obtenerSocios(): array {
        $filas = $this->db->query("SELECT nombre, edad FROM socios")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($filas as $i => $f) {
            $filas[$i]["tipo"] = $f["edad"] < 30 ? "joven" : "senior";
        }
        return $filas;
    }
}

// controlador/SocioControlador.php
class SocioControlador {
    public function __construct(private SocioModelo $modelo) {}
    public function listar(): void {
        $socios = $this->modelo->obtenerSocios();
        require __DIR__ . "/../vista/socios.php";
    }
}
```

```php
<!-- vista/socios.php -->
<ul>
<?php foreach ($socios as $s): ?>
  <li><?= htmlspecialchars($s["nombre"]) ?> (<?= $s["tipo"] ?>)</li>
<?php endforeach; ?>
</ul>
```

- c) `htmlspecialchars()` en el nombre, porque lo escribió un usuario.

**35.** Describe, paso a paso, qué ocurre en un proyecto MVC cuando un usuario pide `index.php?accion=tienda` y no ha iniciado sesión. ¿Y si la ha iniciado?

**Sin sesión:**

1. `index.php` lee la acción y llama a `$controlador->tienda()`.
2. El controlador comprueba la sesión, ve que no hay usuario, redirige al login y hace `exit`.
3. No se llega a usar ni el modelo ni la vista de la tienda.

**Con sesión:**

1. El controlador pide los productos al modelo.
2. El modelo los lee (XML o base de datos) y los devuelve.
3. El controlador carga la vista, que genera el HTML con esos productos.

**36.** Un compañero dice que en su proyecto pequeño MVC «solo sirve para tener más archivos». Razona a favor y en contra.

**A favor de su idea:** en una página única y sencilla, tres carpetas son más trabajo del necesario.

**En contra:** en cuanto hay varias páginas, login y base de datos, sin separar se repiten consultas y HTML, y cada cambio obliga a buscar por todos los archivos. Con MVC sabes dónde está cada cosa, reutilizas el modelo y puedes cambiar el diseño sin romper la lógica.

**37.** Una web de cursos necesita tres cambios: mostrar los cursos con foto, no admitir más de 25 alumnos por curso y responder en JSON cuando la petición venga de una app.

- a) Mostrar la foto → **vista**. Máximo de 25 → **modelo** (regla de negocio). Elegir entre HTML y JSON → **controlador**, que decide la respuesta.
- b) El **modelo**: devuelve los mismos datos en los dos casos.
- c) Un array de cursos con título, foto, plazas libres y lo que se muestre, ya calculado.

**38.** En `vista_login.php` se encuentra este código:

- a) Todas las de PHP: la sesión, la consulta, la comprobación y la redirección.
- b) La consulta y la comprobación de la contraseña, al **modelo** (`validarUsuario($nick, $clave)`). Leer `$_POST`, guardar la sesión y redirigir, al **controlador**.
- c) El formulario y, si llega, el mensaje de error.

**39.** Observa este proyecto en un solo archivo:

**Se envía al navegador:**

```
<ul>
<li>Pepe</li>
</ul>
```

- a) Modelo: la clase. Controlador: `$socios = …->mayoresDe(30)`. Vista: desde `<ul>` hasta `</ul>`.
- b) Una lista con un solo elemento, Pepe.
- c) Solo el modelo: `mayoresDe()` haría un `SELECT` y devolvería un array con la misma forma.

**40.** Este es el router de una aplicación:

- a) Se ejecuta `inicio()`; se ejecuta `tienda()`; se responde **404**.
- b) Para que el usuario no pueda llamar a cualquier método público escribiéndolo en la URL.
- c) Lo común (sesión, configuración, seguridad) se hace una sola vez y en un solo sitio.

**41.** El siguiente controlador ha crecido demasiado:

- a) Regla de negocio (el descuento), acceso a datos (el `INSERT`) y presentación (el `echo`).
- b) **Inyección SQL**, y el precio llega del navegador: el usuario podría comprar a 1 €.
- c) El usuario envía solo el producto, y el modelo busca el precio:

```php
public function comprar(): void {
    $id = filter_input(INPUT_POST, "producto", FILTER_VALIDATE_INT);
    if (!$id) {
        http_response_code(400);
        exit("Producto no válido");
    }
    $pedido = $this->modelo->crearPedido($id, $_SESSION["id"]);
    require __DIR__ . "/../vista/gracias.php";
}
```

**42.** Un modelo lee un catálogo en XML:

**Se envía al navegador:**

```
Remo 140, Banco 63
```

- a) El atributo con corchetes, `$p["promo"]`; las etiquetas con flecha, `$p->nombre`.
- b) `Remo 140, Banco 63`.
- c) En el **modelo**, porque es una regla de negocio. La vista recibe el precio ya calculado.

**43.** En una vista aparece un botón «Eliminar» solo para administradores:

- a) Sí: es una decisión de presentación con un dato que ya le han dado (`$esAdmin`).
- b) No. Cualquiera puede escribir esa URL. El **controlador** debe comprobar el rol antes de borrar y responder 403.
- c) Un enlace usa GET, que solo debería consultar. Se podría borrar sin querer, al abrir un enlace. Es mejor un formulario POST con un token CSRF.

**44.** Compara estas dos formas de organizar una aplicación: una carpeta por tipo (`modelo/`, `vista/`, `controlador/`) o un único archivo por página con todo dentro.

- a) En MVC se cambia una vista común (`pie.php`). Con todo junto, los 15 archivos.
- b) En MVC, solo el modelo que usa esa tabla. Con todo junto, cada página que haga una consulta.
- c) Más archivos y algo más de trabajo al empezar. Compensa cuando la aplicación crece.

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Una aplicación de gestión de una biblioteca necesita tres cambios: mostrar los libros en una cuadrícula con su portada, considerar «retrasado» un préstamo a partir de 15 días y rechazar la petición si el usuario no es bibliotecario.

- a) La cuadrícula corresponde a la **vista**, que se ocupa de la presentación. El criterio de retraso es una regla de negocio y va en el **modelo**. El **controlador** comprueba el permiso antes de procesar la petición; la regla de permisos puede estar en un componente de seguridad.
- b) Una colección de préstamos ya recuperados y preparados: título, portada, nombre del lector, fecha y un indicador `retrasado`. No debería conocer las credenciales ni construir los `SELECT`.

**Idea clave:** la vista muestra, el modelo sabe y el controlador coordina.

**46.** **(Simulacro 1 · Pregunta 2)** En un proyecto se encuentra este fragmento en `vista_alumnos.php`. Se presupone que `$db` es una conexión PDO:

- a) `$db->query()` y `fetchAll()`: recuperan datos y dependen de la conexión. Si cambia la tabla, habría que tocar la vista, y la consulta no se podría reutilizar en otra página.
- b) Una organización posible:

**modelo.php:** contiene la consulta y devuelve los datos.

```php
<?php
function obtenerAlumnos(PDO $db): array {
    $stmt = $db->query("SELECT nombre FROM alumnos ORDER BY nombre");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
```

**controlador.php:** pide los datos al modelo y carga la vista.

```php
<?php
require_once __DIR__ . "/modelo.php";
$alumnos = obtenerAlumnos($db);
require __DIR__ . "/vista_alumnos.php";
```

**vista_alumnos.php:** se queda solo con el `<ol>` y su `foreach`, escapando los valores.

**Idea clave:** petición → controlador → modelo → controlador → vista.

**47.** **(Simulacro 2 · Pregunta 1)** Una tienda en línea necesita tres cambios: poner en rojo los productos rebajados, aplicar los gastos de envío gratis a partir de 60 € y enviar al login a quien intente pagar sin identificarse.

- a) El color es presentación: **vista** (y CSS). El envío gratis es una regla de negocio: **modelo**. Comprobar la sesión y redirigir es decidir la respuesta a una petición: **controlador**.
- b) La lista de productos con nombre, cantidad, precio y un indicador de rebaja, y además el subtotal, los gastos de envío y el total **ya calculados**. Así la vista solo los imprime.

**Idea clave:** si un cambio modifica un **resultado**, es del modelo; si modifica un **aspecto**, es de la vista.

**48.** **(Simulacro 2 · Pregunta 2)** En `vista_reservas.php` se encuentra este fragmento (`$db` es una conexión PDO):

- a) `prepare`, `execute` y `fetchAll`, y también la lectura de `$_SESSION`. La consulta es **segura**, pero está en un sitio incorrecto: seguridad y organización son cosas distintas.
- b) El modelo recibe el identificador como parámetro, sin saber que viene de la sesión:

```php
// modelo.php
function reservasDe(PDO $db, int $usuario): array {
    $stmt = $db->prepare("SELECT sala, fecha FROM reservas WHERE usuario_id = :id");
    $stmt->execute(["id" => $usuario]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// controlador.php
session_start();
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}
$reservas = reservasDe($db, $_SESSION["id"]);
require __DIR__ . "/vista_reservas.php";
```

La **vista** conserva el `<h1>` y el `foreach`.

**Idea clave:** la sesión la gestiona el controlador; el modelo recibe los datos que necesita por parámetros.

**49.** **(Simulacro 3 · Pregunta 1)** Una aplicación de recetas necesita tres cambios: añadir una versión para imprimir, considerar «rápida» una receta de menos de 20 minutos y responder con un 404 si la receta pedida no existe.

- a) La versión para imprimir es una **vista** nueva. «Rápida» es una regla del dominio: **modelo**. El 404 lo decide el **controlador**, cuando el modelo le dice que no hay receta.
- b) Se reutilizan el modelo entero y casi todo el controlador, que solo elige otra vista. Recibe los mismos datos: título, ingredientes, pasos, tiempo y si es rápida.

**Idea clave:** un mismo modelo puede alimentar varias vistas.

**50.** **(Simulacro 3 · Pregunta 2)** En `vista_carrito.php` se encuentra este fragmento (`$db` es una conexión PDO):

- a) La consulta, porque es acceso a datos. También el cálculo del total y el descuento del 5 %, que son **reglas de negocio**: si estuvieran en la vista, habría que repetirlas en la factura o en el correo de confirmación.
- b) Una organización posible:

```php
// modelo.php
function obtenerLineas(PDO $db): array {
    return $db->query("SELECT nombre, precio, unidades FROM carrito")->fetchAll(PDO::FETCH_ASSOC);
}
function calcularTotal(array $lineas): float {
    $total = 0;
    foreach ($lineas as $l) {
        $total += $l["precio"] * $l["unidades"];
    }
    return $total > 100 ? $total * 0.95 : $total;
}

// controlador.php
require_once __DIR__ . "/modelo.php";
$total = calcularTotal(obtenerLineas($db));
require __DIR__ . "/vista_carrito.php";
```

La **vista** solo tiene `<p>Total: <?= $total ?> €</p>`.

**Idea clave:** en la vista tampoco van los cálculos, aunque no usen SQL.

**51.** **(Simulacro 4 · Pregunta 1)** Una web de un club deportivo necesita tres cambios: traducir los textos de la portada, impedir que se inscriban menores de 14 años y registrar la inscripción solo si el formulario llega por POST.

- a) Los textos son presentación: **vista**. La edad mínima es una regla del club: **modelo**. Comprobar el método de la petición es trabajo del **controlador**.
- b) Los mensajes de error y los valores que el usuario ya había escrito, para volver a mostrarlos escapados. La vista no decide si la edad es válida: solo enseña el mensaje que recibe.

**Idea clave:** el modelo decide si un dato es válido, el controlador qué hacer y la vista cómo contarlo.

**52.** **(Simulacro 4 · Pregunta 2)** En `vista_producto.php` se encuentra este fragmento (`$db` es una conexión PDO):

- a) No deberían estar la consulta, la lectura de `$_GET` ni la redirección. Además, hay **inyección SQL** al concatenar el id, falta `exit` tras la redirección y falta `htmlspecialchars()` en el nombre.
- b) Una organización posible:

```php
// modelo.php
function buscarProducto(PDO $db, int $id): array|false {
    $stmt = $db->prepare("SELECT nombre, stock FROM productos WHERE id = :id");
    $stmt->execute(["id" => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// controlador.php
require_once __DIR__ . "/modelo.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$p = $id ? buscarProducto($db, $id) : false;
if (!$p) {
    http_response_code(404);
    exit("Producto no encontrado");
}
require __DIR__ . "/vista_producto.php";
```

La **vista** muestra `<?= htmlspecialchars($p["nombre"]) ?>` y el texto «Disponible» o «Agotado».

**Idea clave:** al separar responsabilidades, los errores de seguridad se ven y se corrigen mejor.
