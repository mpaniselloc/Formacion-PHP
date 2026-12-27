# RA4 · Clases, estado y usuarios

> Contesta en la libreta antes de mirar el [solucionario](../solucionario/RA4.md).

## A · Tipo test

**1.** ¿Qué significa que HTTP es un protocolo «sin estado»?

- a) Que no se pueden enviar datos
- b) Que cada petición es independiente y el servidor no recuerda las anteriores
- c) Que no devuelve códigos de estado
- d) Que la conexión siempre falla

**2.** ¿Dónde se guardan normalmente los datos de `$_SESSION`?

- a) En el servidor
- b) En el navegador
- c) En el HTML de la página
- d) En la URL

**3.** ¿Qué hay que llamar antes de usar `$_SESSION`?

- a) `session_destroy()`
- b) `setcookie()`
- c) `new Session()`
- d) `session_start()`

**4.** ¿Dónde se guarda una cookie?

- a) En `htdocs`
- b) En la base de datos
- c) En la memoria de Apache
- d) En el navegador del usuario

**5.** ¿Qué diferencia hay entre autenticación y autorización?

- a) Autorizar es comprobar quién eres; autenticar, qué puedes hacer
- b) Son lo mismo
- c) Autenticar es comprobar quién eres; autorizar, qué puedes hacer
- d) Autenticar es solo para administradores

**6.** ¿Qué función comprueba una contraseña con su hash?

- a) `md5()`
- b) `==`
- c) `password_verify()`
- d) `password_hash()`

**7.** ¿Por qué se pone `exit` después de `header("Location: …")`?

- a) Porque el script sigue ejecutándose aunque se haya pedido la redirección
- b) Porque si no, da error de sintaxis
- c) Para cerrar el navegador
- d) Para cerrar la sesión

**8.** ¿Qué significa `private` en una propiedad?

- a) Que solo la puede usar el administrador
- b) Que no puede cambiar de valor
- c) Que se guarda cifrada
- d) Que solo se puede usar dentro de la propia clase

**9.** ¿Cuándo se ejecuta `__construct()`?

- a) Cuando lo llamas a mano
- b) Automáticamente, al crear el objeto con `new`
- c) Al destruir el objeto
- d) Al cargar la página

**10.** ¿A qué se refiere `$this`?

- a) A la sesión del usuario
- b) A la clase padre
- c) Al objeto actual, desde dentro de la clase
- d) A la última variable creada

**11.** ¿Qué palabra indica que una clase hereda de otra?

- a) `include`
- b) `inherits`
- c) `extends`
- d) `implements`

**12.** ¿Para qué sirve `session_regenerate_id(true)` después del login?

- a) Para cambiar el identificador de sesión y evitar que alguien use uno anterior
- b) Para alargar la sesión
- c) Para cambiar la contraseña
- d) Para cerrar la sesión

**13.** ¿Qué hace el atributo `HttpOnly` de una cookie?

- a) La borra al cerrar
- b) Impide leerla desde JavaScript
- c) Hace que no caduque
- d) Obliga a usar HTTP en vez de HTTPS

**14.** ¿Cómo se borra una cookie desde PHP?

- a) No se puede
- b) Enviándola otra vez con una fecha de caducidad pasada
- c) Con `delete_cookie()`
- d) Con `session_destroy()`

## B · Preguntas cortas

**15.** Explica la diferencia entre clase y objeto con un ejemplo.

**16.** ¿Qué es la encapsulación y qué ventaja tiene?

**17.** ¿Qué diferencia hay entre `public`, `protected` y `private`?

**18.** Compara cookies y sesiones en tres puntos.

**19.** ¿Cómo reconoce el servidor a un usuario entre dos páginas?

**20.** Enumera los pasos de un inicio de sesión seguro.

**21.** Enumera los pasos para cerrar la sesión.

**22.** ¿Por qué se guarda `password_hash()` y no la contraseña?

**23.** ¿Qué son la herencia y la composición?

**24.** ¿Qué es la caducidad por inactividad y cómo se programa?

## C · Leer y corregir código

**25.** ¿Qué se muestra?

```php
<?php
class Taquilla {
    private int $usos;
    public function __construct(int $inicial) {
        $this->usos = $inicial;
    }
    public function abrir(): void {
        $this->usos++;
    }
    public function getUsos(): int {
        return $this->usos;
    }
}
$a = new Taquilla(2);
$b = new Taquilla(10);
$a->abrir();
$a->abrir();
$b->abrir();
echo $a->getUsos() . " y " . $b->getUsos();
```

**26.** ¿Qué se muestra?

```php
<?php
class Persona {
    public function __construct(protected string $nombre) {}
    public function presentarse(): string {
        return "Soy $this->nombre";
    }
}
class Entrenador extends Persona {
    public function presentarse(): string {
        return parent::presentarse() . ", entrenador";
    }
}
foreach ([new Persona("Ana"), new Entrenador("Luis")] as $p) {
    echo $p->presentarse() . ". ";
}
```

**27.** ¿Qué ocurre al ejecutar esto?

```php
<?php
class Socio {
    private string $nick = "ana18";
}
$s = new Socio();
echo $s->nick;
```

**28.** ¿Qué fallo tiene este constructor?

```php
<?php
class Socio {
    private string $nombre = "";
    public function __construct(string $nombre) {
        $nombre = $nombre;
    }
    public function getNombre(): string {
        return $this->nombre;
    }
}
echo "[" . (new Socio("Ana"))->getNombre() . "]";
```

**29.** ¿Qué falta en esta página privada?

```php
<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
}
echo "Datos privados de los socios";
```

**30.** Un usuario con sesión y rol `socio` entra aquí. ¿Qué recibe? ¿Y uno sin sesión?

```php
<?php
session_start();
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}
if (($_SESSION["rol"] ?? "") !== "admin") {
    http_response_code(403);
    exit("Acceso denegado");
}
echo "Panel";
```

**31.** ¿Por qué falla este código?

```php
<h1>Bienvenido</h1>
<?php
setcookie("tema", "oscuro", time() + 86400);
```

**32.** ¿Qué se muestra?

```php
<?php
$hash = password_hash("fit2027", PASSWORD_DEFAULT);
var_dump(password_verify("fit2027", $hash));
var_dump(password_verify("Fit2027", $hash));
var_dump(password_hash("fit2027", PASSWORD_DEFAULT) === $hash);
```

## D · Preguntas tipo examen (5 puntos)

**33.** Una aplicación define esta clase:

```php
<?php
class Bono {
    private int $sesiones;
    public function __construct(int $sesiones) {
        $this->sesiones = $sesiones;
    }
    public function usar(): void {
        $this->sesiones--;
    }
    public function getSesiones(): int {
        return $this->sesiones;
    }
}
$bono = new Bono(1);
$bono->usar();
$bono->usar();
echo $bono->getSesiones();
```

- a) Identifica la propiedad, el constructor y los métodos.
- b) ¿Qué se muestra? ¿Tiene sentido?
- c) Modifica `usar()` para impedirlo.

**34.** FitZone guarda el usuario en `$_SESSION` y el idioma en una cookie. El botón «Salir» solo hace `header("Location: index.php")`. Después, al escribir la URL del panel, el usuario entra sin contraseña.

- a) ¿Por qué ocurre?
- b) Escribe el código correcto de «Salir».
- c) ¿Hay que borrar la cookie del idioma?

**35.** Una tienda guarda el rol así: `setcookie("rol", "socio");`, y en el panel comprueba `if ($_COOKIE["rol"] === "admin")`.

- a) ¿Qué puede hacer un usuario malintencionado?
- b) ¿Cómo lo solucionarías?
- c) ¿Qué datos sí guardarías en una cookie?

**36.** Explica qué pruebas harías para saber si una zona privada está bien protegida.

**37.** Una aplicación define esta clase:

```php
<?php
class Cuenta {
    private float $saldo = 0;
    public function ingresar(float $cantidad): void {
        $this->saldo += $cantidad;
    }
    public function retirar(float $cantidad): bool {
        if ($cantidad > $this->saldo) {
            return false;
        }
        $this->saldo -= $cantidad;
        return true;
    }
    public function getSaldo(): float {
        return $this->saldo;
    }
}
$c = new Cuenta();
$c->ingresar(50);
$a = $c->retirar(80);
$b = $c->retirar(20);
echo $c->getSaldo() . " " . ($a ? "sí" : "no") . " " . ($b ? "sí" : "no");
```

- a) ¿Por qué `$saldo` es privada?
- b) ¿Qué se muestra?
- c) ¿Qué problema hay con `ingresar(-10)` y cómo se arregla?

**38.** Una web guarda en la cookie `visitas` el número de veces que ha entrado el usuario:

```php
<?php
$visitas = (int) ($_COOKIE["visitas"] ?? 0) + 1;
setcookie("visitas", (string) $visitas, time() + 30 * 86400, "/");
?>
<p>Visita número <?= $visitas ?></p>
```

- a) ¿Qué se ve en la primera visita y en la tercera?
- b) ¿Por qué `setcookie()` está antes del HTML?
- c) ¿Te fiarías de ese número para dar un premio?

**39.** Un socio entra en `perfil.php?id=7`, cambia el 7 por un 8 y ve los datos de otra persona. Ha iniciado sesión correctamente.

- a) ¿Falla la autenticación o la autorización?
- b) ¿Qué comprobación falta?
- c) ¿Se arregla quitando el enlace con el id del menú?

**40.** Analiza estas clases:

```php
<?php
class Producto {
    public function __construct(protected string $nombre, protected float $precio) {}
    public function precioFinal(): float {
        return $this->precio;
    }
    public function ficha(): string {
        return "$this->nombre: " . $this->precioFinal();
    }
}
class ProductoRebajado extends Producto {
    public function precioFinal(): float {
        return $this->precio * 0.7;
    }
}
echo (new Producto("Goma", 10))->ficha() . " | " . (new ProductoRebajado("Remo", 200))->ficha();
```

- a) ¿Qué hereda `ProductoRebajado` y qué sobrescribe?
- b) ¿Qué se muestra?
- c) ¿Qué pasaría si `$precio` fuera `private`?

**41.** Una página privada caduca tras 30 minutos sin actividad:

```php
session_start();
if (isset($_SESSION["ultimo"]) && time() - $_SESSION["ultimo"] > 30 * 60) {
    $_SESSION = [];
    session_destroy();
    header("Location: login.php?caducada=1");
    exit;
}
$_SESSION["ultimo"] = time();
```

- a) Explica qué guarda `$_SESSION["ultimo"]` y cómo se calcula el tiempo.
- b) El usuario entra a las 10:00, pulsa algo a las 10:20 y vuelve a las 10:45. ¿Ha caducado?
- c) ¿Qué cambiaría si la última línea solo se ejecutara en el login?

**42.** Una tienda guarda el carrito en la sesión:

```php
<?php
$_SESSION = [];   // simulamos una sesión nueva
function anadir(string $producto, int $n): void {
    $_SESSION["carrito"][$producto] = ($_SESSION["carrito"][$producto] ?? 0) + $n;
}
anadir("Goma", 1);
anadir("Remo", 1);
anadir("Goma", 2);
echo count($_SESSION["carrito"]) . " productos, " . array_sum($_SESSION["carrito"]) . " unidades";
```

- a) ¿Por qué se puede usar `$_SESSION` dentro de la función?
- b) ¿Qué se muestra?
- c) ¿Qué ventajas tiene la sesión frente a una cookie para guardar los precios?

**43.** Una base de datos tiene las contraseñas guardadas en texto claro. La empresa duda entre cifrarlas con `md5()` o con `password_hash()`.

- a) ¿Qué riesgo hay ahora?
- b) ¿Cuál eliges y por qué?
- c) ¿Cómo se comprueba el login después?

**44.** Al iniciar sesión, una web ejecuta esto:

```php
if (password_verify($clave, $usuario["password"])) {
    $_SESSION["id"] = $usuario["id"];
    $_SESSION["password"] = $clave;
    header("Location: panel.php");
}
echo "Usuario o contraseña incorrectos";
```

- a) Encuentra tres problemas.
- b) Corrígelo.
- c) ¿Por qué el mensaje no dice cuál de los dos datos está mal?

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Una aplicación ha definido la siguiente clase:

```php
<?php
class Deposito {
    private int $litros;
    public function __construct(int $inicial) {
        $this->litros = $inicial;
    }
    public function gastar(int $cantidad): void {
        $this->litros -= $cantidad;
    }
    public function consultar(): int {
        return $this->litros;
    }
}
$d = new Deposito(50);
$d->gastar(20);
$d->gastar(5);
echo $d->consultar();
?>
```

- a) Identifica la propiedad, el constructor y los métodos públicos.
- b) Razona qué devuelve `consultar()` y qué diferencia hay con escribir `$d->litros` desde fuera.
- c) Explica cómo impedirías gastar más litros de los que hay.

**46.** **(Simulacro 1 · Pregunta 2)** Una alumna inicia sesión en un campus virtual. La aplicación guarda su identificador en `$_SESSION` y el idioma elegido en una cookie. Al pulsar «Cerrar sesión», la aplicación solo muestra la página de inicio. Otra persona usa después el mismo ordenador, escribe la dirección de las notas y las ve.

- a) Explica por qué mostrar la página de inicio no cierra la sesión.
- b) Describe las acciones que debe realizar el servidor para cerrarla.
- c) Razona si hay que eliminar la cookie del idioma.

**47.** **(Simulacro 2 · Pregunta 1)** Una aplicación ha definido la siguiente clase:

```php
<?php
class Termostato {
    private int $grados = 20;
    public function subir(int $n = 1): void {
        $this->grados += $n;
    }
    public function leer(): int {
        return $this->grados;
    }
}
$salon = new Termostato();
$cocina = new Termostato();
$salon->subir();
$salon->subir(3);
$cocina->subir(2);
echo $salon->leer() . " y " . $cocina->leer();
?>
```

- a) Identifica la propiedad y los métodos. ¿Tiene constructor? ¿Qué valor inicial tiene la propiedad?
- b) Razona qué se muestra y por qué los dos objetos no se afectan entre sí.
- c) Explica cómo impedirías superar los 28 grados.

**48.** **(Simulacro 2 · Pregunta 2)** Una web de recetas guarda en una cookie el nombre del usuario, `usuario=marta`, y con esa cookie decide si puede editar sus recetas. Al salir, borra la cookie.

- a) Explica por qué cualquiera puede hacerse pasar por Marta.
- b) Describe cómo debería guardarse la identidad y qué hacer al iniciar y al cerrar la sesión.
- c) Indica para qué sí sería correcto usar una cookie en esta web.

**49.** **(Simulacro 3 · Pregunta 1)** Una aplicación ha definido las siguientes clases:

```php
<?php
class Entrada {
    protected float $precio;
    public function __construct(float $precio) {
        $this->precio = $precio;
    }
    public function total(): float {
        return $this->precio;
    }
}
class EntradaVip extends Entrada {
    public function total(): float {
        return $this->precio + 15;
    }
}
$a = new Entrada(20);
$b = new EntradaVip(20);
echo $a->total() + $b->total();
?>
```

- a) Identifica la clase padre, la hija, la propiedad y el método sobrescrito.
- b) Razona qué se muestra. ¿Qué constructor usa `EntradaVip`?
- c) Explica cómo impedirías crear una entrada con un precio negativo, para las dos clases.

**50.** **(Simulacro 3 · Pregunta 2)** Un empleado inicia sesión en una intranet y accede a la gestión de vacaciones. El menú solo muestra «Nóminas» a los administradores, pero el empleado escribe `nominas.php` y la página se abre. La página solo comprueba que haya una sesión iniciada.

- a) Explica la diferencia entre autenticación y autorización en este caso.
- b) Describe las comprobaciones que debe hacer `nominas.php` y su respuesta.
- c) Razona si se resuelve quitando la opción del menú.

**51.** **(Simulacro 4 · Pregunta 1)** Una aplicación ha definido la siguiente clase:

```php
<?php
class Lista {
    private array $tareas = [];
    public function anadir(string $tarea): void {
        $this->tareas[] = $tarea;
    }
    public function cuantas(): int {
        return count($this->tareas);
    }
    public function ultima(): string {
        return $this->tareas[count($this->tareas) - 1] ?? "Ninguna";
    }
}
$l = new Lista();
echo $l->ultima() . ", ";
$l->anadir("Leer");
$l->anadir("Correr");
echo $l->cuantas() . ", " . $l->ultima();
?>
```

- a) Identifica la propiedad y los métodos, y di qué devuelve cada uno.
- b) Razona qué se muestra y por qué la primera llamada no da error.
- c) Explica cómo impedirías añadir tareas vacías.

**52.** **(Simulacro 4 · Pregunta 2)** Una web de banca cierra la sesión tras 10 minutos sin actividad. El código guarda la hora del último acceso, pero al superar el tiempo solo hace `header("Location: login.php");`. Se ha comprobado que, volviendo atrás y recargando, se sigue entrando.

- a) Explica por qué la redirección no basta.
- b) Describe qué debe hacer el servidor cuando ha pasado el tiempo.
- c) Razona si también debe borrarse una cookie que guarda el tamaño de letra.
