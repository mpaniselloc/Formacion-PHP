# RA5 · Separación de responsabilidades: MVC

> Contesta en la libreta antes de mirar el [solucionario](../solucionario/RA5.md).

## A · Tipo test

**1.** ¿Qué significan las siglas MVC?

- a) Modelo, Vista, Controlador
- b) Módulo, Variable, Clase
- c) Modelo, Validación, Conexión
- d) Método, Vista, Constructor

**2.** ¿Qué parte se encarga de consultar la base de datos?

- a) La vista
- b) El CSS
- c) El controlador
- d) El modelo

**3.** ¿Qué parte genera el HTML?

- a) La vista
- b) La base de datos
- c) El controlador
- d) El modelo

**4.** ¿Qué hace el controlador?

- a) Dibuja la página
- b) Define los colores
- c) Guarda los datos en disco
- d) Recibe la petición, pide datos al modelo y elige la vista

**5.** ¿Dónde debería ir `SELECT * FROM productos`?

- a) En la vista
- b) En la hoja de estilos
- c) En el formulario
- d) En el modelo

**6.** ¿Qué puede contener una vista sin romper el patrón?

- a) Un `foreach` que recorre los datos recibidos
- b) Una consulta SQL
- c) Un `new PDO(...)`
- d) La comprobación de la contraseña

**7.** ¿Qué es un router o punto de entrada?

- a) Una tabla con usuarios
- b) La vista principal
- c) Un aparato que da Internet
- d) Un archivo, normalmente `index.php`, que recibe todas las peticiones y decide qué controlador las atiende

**8.** Se quiere cambiar el color y la distribución de un listado. ¿Qué se modifica?

- a) La base de datos
- b) El controlador
- c) La vista (y su CSS)
- d) El modelo

**9.** Cambia la regla «un socio es joven con menos de 30 años». ¿Dónde se modifica?

- a) En el router
- b) En el CSS
- c) En la vista
- d) En el modelo

**10.** ¿Qué debe devolver un método del modelo que obtiene productos?

- a) Un `echo` con los productos
- b) Los datos, por ejemplo un array
- c) Una redirección
- d) Una tabla HTML

**11.** ¿Cómo llegan los datos del controlador a la vista en nuestros proyectos?

- a) Por una cookie
- b) La vista los pide al modelo
- c) El controlador crea la variable y hace `require` de la vista, que la puede usar
- d) Por la URL

**12.** ¿Dónde se comprueba si el usuario tiene permiso para una acción?

- a) En la vista, ocultando el botón
- b) En el CSS
- c) No hace falta
- d) En el controlador, antes de procesar la petición

**13.** ¿Qué hace `simplexml_load_file("productos.xml")` si el archivo no existe?

- a) Devuelve `false` y emite un aviso
- b) Para el programa siempre
- c) Devuelve un array vacío
- d) Crea el archivo

**14.** En una arquitectura MVC, ¿cuál es el orden normal?

- a) Petición → vista → modelo → respuesta
- b) Petición → modelo → vista → controlador
- c) Petición → vista → controlador → modelo
- d) Petición → controlador → modelo → controlador → vista → respuesta

## B · Preguntas cortas

**15.** Explica la responsabilidad de cada parte de MVC en una frase.

**16.** Da tres ventajas de usar MVC.

**17.** ¿Qué relación hay entre MVC y las tres capas (presentación, negocio, datos)?

**18.** ¿Qué significa «vista tonta»?

**19.** ¿Qué datos necesita una vista que lista productos? ¿Qué no debería conocer?

**20.** ¿Por qué se usa `require __DIR__ . "/../vista/lista.php"` en un controlador?

**21.** ¿Quién hace la redirección después de un login correcto y por qué?

**22.** ¿Qué ventaja tiene que el modelo lea hoy un XML y mañana una base de datos?

**23.** ¿Cómo se lee en SimpleXML una etiqueta hija y un atributo?

**24.** ¿Qué distribución de carpetas usarías en un proyecto MVC?

## C · Leer y corregir código

**25.** Clasifica cada línea en modelo, vista o controlador.

```php
$stmt = $db->query("SELECT nombre FROM socios");      // 1
<li><?= htmlspecialchars($socio["nombre"]) ?></li>    // 2
$accion = $_GET["accion"] ?? "inicio";                // 3
header("Location: index.php?accion=login"); exit;     // 4
return $stmt->fetchAll(PDO::FETCH_ASSOC);             // 5
```

**26.** ¿Qué se muestra? ¿Qué papel tiene cada parte?

```php
<?php
class ClaseModelo {
    public function obtener(): array {
        return ["Yoga", "Spinning"];
    }
}
class ClaseControlador {
    public function listar(): void {
        $clases = (new ClaseModelo())->obtener();
        foreach ($clases as $c) { echo "<li>$c</li>"; }
    }
}
(new ClaseControlador())->listar();
```

**27.** ¿Qué está mal en este modelo?

```php
class ProductoModelo {
    public function mostrarProductos(): void {
        foreach ($this->leer() as $p) {
            echo "<h2>" . $p["nombre"] . "</h2>";
        }
    }
}
```

**28.** ¿Qué se muestra?

```php
<?php
$xml = simplexml_load_string('<tienda>
  <producto id="1"><nombre>Goma</nombre><precio>10</precio></producto>
  <producto id="2"><nombre>Esterilla</nombre><precio>20</precio></producto>
</tienda>');
$total = 0;
foreach ($xml->producto as $p) {
    echo $p["id"] . "-" . $p->nombre . " ";
    $total += (float) $p->precio;
}
echo $total;
```

**29.** ¿Qué se muestra?

```php
<?php
$xml = simplexml_load_string('<tienda><producto promo="si"><precio>50</precio></producto></tienda>');
$p = $xml->producto[0];
var_dump($p["promo"] === "si");
var_dump((string) $p["promo"] === "si");
```

**30.** Este router tiene un problema cuando se escribe `?accion=hola`. ¿Cuál?

```php
$accion = $_GET["accion"] ?? "inicio";
switch ($accion) {
    case "inicio": $controlador->inicio(); break;
    case "tienda": $controlador->tienda(); break;
}
```

**31.** ¿Por qué es mala idea `$controlador->{$_GET["accion"]}();` como router?

**32.** El controlador hace esto. ¿Qué ocurre y por qué?

```php
public function listar(): void {
    $socios = $this->modelo->obtenerSocios();
    require __DIR__ . "/../vista/listaSocios.php";
}
// en vista/listaSocios.php:  foreach ($listaSocios as $socio) …
```

## D · Preguntas tipo examen (5 puntos)

**33.** Una web de reservas necesita tres cambios: poner el listado en tarjetas en vez de en tabla, considerar «casi llena» una clase con menos de 3 plazas (antes eran 5), y que solo los entrenadores puedan cancelar clases.

- a) ¿Qué parte de MVC asume cada cambio y por qué?
- b) ¿Qué datos debería recibir la vista para no consultar la base de datos?

**34.** Este código está en `vista_socios.php` (`$db` es una conexión PDO):

```php
<?php
$filas = $db->query("SELECT nombre, edad FROM socios")->fetchAll(PDO::FETCH_ASSOC);
?>
<ul>
<?php foreach ($filas as $f): ?>
  <li><?= $f["nombre"] ?> (<?= $f["edad"] < 30 ? "joven" : "senior" ?>)</li>
<?php endforeach; ?>
</ul>
```

- a) ¿Qué no debería estar en la vista?
- b) Reorganízalo en modelo, controlador y vista.
- c) ¿Qué falta en el `<li>` por seguridad?

**35.** Describe, paso a paso, qué ocurre en un proyecto MVC cuando un usuario pide `index.php?accion=tienda` y no ha iniciado sesión. ¿Y si la ha iniciado?

**36.** Un compañero dice que en su proyecto pequeño MVC «solo sirve para tener más archivos». Razona a favor y en contra.

**37.** Una web de cursos necesita tres cambios: mostrar los cursos con foto, no admitir más de 25 alumnos por curso y responder en JSON cuando la petición venga de una app.

- a) Asigna cada cambio a una parte de MVC y justifícalo.
- b) ¿Qué parte se reutiliza sin tocar nada al añadir la respuesta JSON?
- c) ¿Qué datos debe recibir la vista de los cursos?

**38.** En `vista_login.php` se encuentra este código:

```php
<?php
session_start();
$stmt = $db->prepare("SELECT * FROM socios WHERE nick = :n");
$stmt->execute(["n" => $_POST["nick"]]);
$socio = $stmt->fetch(PDO::FETCH_ASSOC);
if ($socio && password_verify($_POST["clave"], $socio["password"])) {
    $_SESSION["id"] = $socio["id"];
    header("Location: panel.php");
    exit;
}
?>
<form method="post"> … </form>
```

- a) ¿Qué instrucciones no deberían estar en la vista?
- b) ¿A qué parte llevarías cada una?
- c) ¿Qué quedaría en la vista?

**39.** Observa este proyecto en un solo archivo:

```php
<?php
class SocioModelo {
    private array $socios = [["n" => "Ana", "e" => 18], ["n" => "Pepe", "e" => 65]];
    public function mayoresDe(int $edad): array {
        return array_filter($this->socios, fn($s) => $s["e"] > $edad);
    }
}
$socios = (new SocioModelo())->mayoresDe(30);
?>
<ul>
<?php foreach ($socios as $s): ?>
<li><?= $s["n"] ?></li>
<?php endforeach; ?>
</ul>
```

- a) Señala qué líneas serían modelo, controlador y vista.
- b) ¿Qué HTML se genera?
- c) ¿Qué tendrías que cambiar si los socios pasaran a una base de datos?

**40.** Este es el router de una aplicación:

```php
$accion = $_GET["accion"] ?? "inicio";
$permitidas = ["inicio", "tienda", "salir"];
if (!in_array($accion, $permitidas, true)) {
    http_response_code(404);
    exit("Página no encontrada");
}
$controlador = new TiendaControlador();
$controlador->$accion();
```

- a) ¿Qué pasa al pedir `index.php`, `index.php?accion=tienda` e `index.php?accion=borrar`?
- b) ¿Para qué sirve `$permitidas`?
- c) ¿Qué ventaja tiene un único punto de entrada?

**41.** El siguiente controlador ha crecido demasiado:

```php
public function comprar(): void {
    $precio = $_POST["precio"];
    if ($precio > 50) { $precio = $precio * 0.9; }
    $this->db->exec("INSERT INTO pedidos (precio) VALUES ($precio)");
    echo "<h1>Gracias</h1><p>Total: $precio €</p>";
}
```

- a) ¿Qué responsabilidades se mezclan?
- b) ¿Qué dos problemas de seguridad hay?
- c) Reescríbelo delegando en el modelo y la vista.

**42.** Un modelo lee un catálogo en XML:

```php
<?php
$xml = simplexml_load_string('<tienda>
 <producto promo="si"><nombre>Remo</nombre><precio>200</precio></producto>
 <producto promo="no"><nombre>Goma</nombre><precio>10</precio></producto>
 <producto promo="si"><nombre>Banco</nombre><precio>90</precio></producto>
</tienda>');
$promo = [];
foreach ($xml->producto as $p) {
    if ((string) $p["promo"] === "si") {
        $promo[] = $p->nombre . " " . (float) $p->precio * 0.7;
    }
}
echo implode(", ", $promo);
```

- a) ¿Cómo se lee el atributo y cómo las etiquetas?
- b) ¿Qué se muestra?
- c) ¿Dónde pondrías el cálculo del 30 % en MVC?

**43.** En una vista aparece un botón «Eliminar» solo para administradores:

```php
<?php if ($esAdmin): ?>
  <a href="index.php?accion=eliminar&id=<?= $socio["id"] ?>">Eliminar</a>
<?php endif; ?>
```

- a) ¿Es correcto que la vista tenga ese `if`?
- b) ¿Basta para proteger la acción? ¿Qué falta y dónde?
- c) ¿Por qué no conviene borrar con un enlace?

**44.** Compara estas dos formas de organizar una aplicación: una carpeta por tipo (`modelo/`, `vista/`, `controlador/`) o un único archivo por página con todo dentro.

- a) Hay que cambiar el pie de página en 15 páginas. ¿Qué ocurre en cada caso?
- b) Hay que cambiar el nombre de una columna de la base de datos. ¿Y ahora?
- c) ¿Qué coste tiene MVC?

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Una aplicación de gestión de una biblioteca necesita tres cambios: mostrar los libros en una cuadrícula con su portada, considerar «retrasado» un préstamo a partir de 15 días y rechazar la petición si el usuario no es bibliotecario.

- a) Indica qué componente de MVC debería asumir cada cambio y justifícalo.
- b) Explica qué datos debería recibir la vista para mostrar los préstamos sin consultar la base de datos.

**46.** **(Simulacro 1 · Pregunta 2)** En un proyecto se encuentra este fragmento en `vista_alumnos.php`. Se presupone que `$db` es una conexión PDO:

```php
<?php
$consulta = $db->query("SELECT nombre FROM alumnos ORDER BY nombre");
$alumnos = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>
<ol>
<?php foreach ($alumnos as $alumno): ?>
  <li><?= htmlspecialchars($alumno["nombre"]) ?></li>
<?php endforeach; ?>
</ol>
```

- a) Identifica qué instrucciones no deberían estar en la vista y explica por qué.
- b) Propón una reorganización en tres archivos, indicando la responsabilidad de cada uno.

**47.** **(Simulacro 2 · Pregunta 1)** Una tienda en línea necesita tres cambios: poner en rojo los productos rebajados, aplicar los gastos de envío gratis a partir de 60 € y enviar al login a quien intente pagar sin identificarse.

- a) Indica qué parte de MVC asume cada cambio y justifícalo.
- b) Explica qué datos debería recibir la vista del carrito para no hacer cálculos.

**48.** **(Simulacro 2 · Pregunta 2)** En `vista_reservas.php` se encuentra este fragmento (`$db` es una conexión PDO):

```php
<?php
$stmt = $db->prepare("SELECT sala, fecha FROM reservas WHERE usuario_id = :id");
$stmt->execute(["id" => $_SESSION["id"]]);
$reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Mis reservas</h1>
<?php foreach ($reservas as $r): ?>
  <p><?= htmlspecialchars($r["sala"]) ?>: <?= $r["fecha"] ?></p>
<?php endforeach; ?>
```

- a) Identifica qué no debería estar en la vista. ¿Es suficiente que la consulta sea preparada?
- b) Propón una reorganización en modelo, controlador y vista.

**49.** **(Simulacro 3 · Pregunta 1)** Una aplicación de recetas necesita tres cambios: añadir una versión para imprimir, considerar «rápida» una receta de menos de 20 minutos y responder con un 404 si la receta pedida no existe.

- a) Indica qué parte de MVC asume cada cambio y justifícalo.
- b) Explica qué partes se reutilizan en la versión para imprimir y qué datos recibe la nueva vista.

**50.** **(Simulacro 3 · Pregunta 2)** En `vista_carrito.php` se encuentra este fragmento (`$db` es una conexión PDO):

```php
<?php
$lineas = $db->query("SELECT nombre, precio, unidades FROM carrito")->fetchAll(PDO::FETCH_ASSOC);
$total = 0;
foreach ($lineas as $l) {
    $total += $l["precio"] * $l["unidades"];
}
if ($total > 100) {
    $total = $total * 0.95;
}
?>
<p>Total: <?= $total ?> €</p>
```

- a) Identifica qué instrucciones no corresponden a la vista y explica por qué.
- b) Propón una reorganización en tres archivos.

**51.** **(Simulacro 4 · Pregunta 1)** Una web de un club deportivo necesita tres cambios: traducir los textos de la portada, impedir que se inscriban menores de 14 años y registrar la inscripción solo si el formulario llega por POST.

- a) Indica qué parte de MVC asume cada cambio y justifícalo.
- b) Explica qué debe recibir la vista del formulario cuando hay errores de validación.

**52.** **(Simulacro 4 · Pregunta 2)** En `vista_producto.php` se encuentra este fragmento (`$db` es una conexión PDO):

```php
<?php
$p = $db->query("SELECT nombre, stock FROM productos WHERE id = " . $_GET["id"])->fetch(PDO::FETCH_ASSOC);
if (!$p) {
    header("Location: index.php");
}
?>
<h1><?= $p["nombre"] ?></h1>
<p><?= $p["stock"] > 0 ? "Disponible" : "Agotado" ?></p>
```

- a) Identifica qué no debería estar en la vista y qué otros errores hay.
- b) Propón una reorganización en tres archivos que los corrija.
