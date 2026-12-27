# RA4 · Clases, estado y usuarios — Solucionario

> Respuestas de [preguntas/RA4.md](../preguntas/RA4.md), con la misma numeración.

## A · Tipo test

**1.** ¿Qué significa que HTTP es un protocolo «sin estado»?

✅ **b)** Que cada petición es independiente y el servidor no recuerda las anteriores

Para recordar a un usuario entre páginas usamos sesiones y cookies.

**2.** ¿Dónde se guardan normalmente los datos de `$_SESSION`?

✅ **a)** En el servidor

El navegador solo guarda una cookie con el **identificador** de la sesión (`PHPSESSID`).

**3.** ¿Qué hay que llamar antes de usar `$_SESSION`?

✅ **d)** `session_start()`

Crea la sesión o recupera la que ya existe, y debe ir antes de cualquier salida HTML.

**4.** ¿Dónde se guarda una cookie?

✅ **d)** En el navegador del usuario

El navegador la envía al servidor en cada petición, según su dominio, ruta y atributos.

**5.** ¿Qué diferencia hay entre autenticación y autorización?

✅ **c)** Autenticar es comprobar quién eres; autorizar, qué puedes hacer

Primero va el login (autenticación) y después se mira el rol (autorización).

**6.** ¿Qué función comprueba una contraseña con su hash?

✅ **c)** `password_verify()`

`password_hash()` crea el hash. No sirve comparar dos hashes, porque cada uno lleva una sal distinta.

**7.** ¿Por qué se pone `exit` después de `header("Location: …")`?

✅ **a)** Porque el script sigue ejecutándose aunque se haya pedido la redirección

Sin `exit`, el contenido protegido que viene detrás se genera y se envía igualmente.

**8.** ¿Qué significa `private` en una propiedad?

✅ **d)** Que solo se puede usar dentro de la propia clase

Las clases hijas tampoco pueden usarla; para eso está `protected`.

**9.** ¿Cuándo se ejecuta `__construct()`?

✅ **b)** Automáticamente, al crear el objeto con `new`

Sirve para dar los valores iniciales a las propiedades.

**10.** ¿A qué se refiere `$this`?

✅ **c)** Al objeto actual, desde dentro de la clase

`$this->nombre` es la propiedad del objeto; `$nombre` sería una variable local. Son distintas.

**11.** ¿Qué palabra indica que una clase hereda de otra?

✅ **c)** `extends`

`class Entrenador extends Persona`. PHP solo permite heredar de una clase.

**12.** ¿Para qué sirve `session_regenerate_id(true)` después del login?

✅ **a)** Para cambiar el identificador de sesión y evitar que alguien use uno anterior

Protege contra la **fijación de sesión**: el id que alguien conociera antes del login deja de valer.

**13.** ¿Qué hace el atributo `HttpOnly` de una cookie?

✅ **b)** Impide leerla desde JavaScript

Reduce el daño de un ataque XSS. `Secure` hace que solo viaje por HTTPS y `SameSite` limita su envío desde otras webs.

**14.** ¿Cómo se borra una cookie desde PHP?

✅ **b)** Enviándola otra vez con una fecha de caducidad pasada

Por ejemplo `setcookie("tema", "", time() - 3600, "/");`, con la misma ruta con la que se creó.

## B · Preguntas cortas

**15.** Explica la diferencia entre clase y objeto con un ejemplo.

La **clase** es el molde: dice qué propiedades y métodos habrá (`class Socio`). El **objeto** es algo concreto hecho con ese molde (`$ana = new Socio("Ana", 18)`). Con una clase se pueden crear muchos objetos.

**16.** ¿Qué es la encapsulación y qué ventaja tiene?

Dejar las propiedades en `private` y acceder a ellas con métodos públicos. Así la clase **controla** los cambios: un `setEdad()` puede rechazar una edad negativa, cosa que no se puede hacer si la propiedad es pública.

**17.** ¿Qué diferencia hay entre `public`, `protected` y `private`?

- `public`: se puede usar desde cualquier sitio.
- `protected`: desde la clase y sus hijas.
- `private`: solo desde la propia clase.

**18.** Compara cookies y sesiones en tres puntos.

- **Dónde están los datos:** la cookie en el navegador; la sesión en el servidor.
- **Seguridad:** el usuario puede ver y cambiar una cookie; los datos de sesión no.
- **Uso:** cookies para preferencias (tema, idioma); sesión para el usuario identificado o el carrito.

**19.** ¿Cómo reconoce el servidor a un usuario entre dos páginas?

En el primer `session_start()` el servidor crea un identificador y lo envía en la cookie `PHPSESSID`. El navegador la devuelve en cada petición y, con ese id, PHP recupera los datos de `$_SESSION`.

**20.** Enumera los pasos de un inicio de sesión seguro.

1. Recoger y validar usuario y contraseña (por POST y HTTPS).
2. Buscar la cuenta.
3. Comprobar la contraseña con `password_verify()`.
4. Regenerar el id de sesión con `session_regenerate_id(true)`.
5. Guardar en `$_SESSION` el usuario y su rol, nunca la contraseña.
6. Redirigir y `exit`.

**21.** Enumera los pasos para cerrar la sesión.

1. `session_start()`, para recuperar la sesión.
2. Vaciarla: `$_SESSION = [];`.
3. Borrar la cookie del identificador, si se usa.
4. `session_destroy()`.
5. Redirigir y `exit`.

**22.** ¿Por qué se guarda `password_hash()` y no la contraseña?

Porque si alguien consigue la base de datos no tendrá las contraseñas. El hash no se puede «descifrar», y `password_hash` es lento a propósito y añade una sal distinta a cada una. SHA-256 a secas es demasiado **rápido** y facilita probar millones de claves.

**23.** ¿Qué son la herencia y la composición?

**Herencia:** una clase **es un** tipo de otra (`Entrenador extends Persona`). **Composición:** una clase **tiene** objetos de otra, por ejemplo un `Gimnasio` con un array de `Socio`.

**24.** ¿Qué es la caducidad por inactividad y cómo se programa?

Cerrar la sesión cuando el usuario lleva un tiempo sin hacer nada. Se guarda la hora en `$_SESSION["ultimo"] = time();` y, en cada página privada, se comprueba si `time() - $_SESSION["ultimo"]` supera el límite (por ejemplo `30 * 60` segundos). Si lo supera, se cierra; si no, se actualiza la hora.

## C · Leer y corregir código

**25.** ¿Qué se muestra?

**Se envía al navegador:**

```
4 y 11
```

Cada objeto tiene su propia propiedad `$usos`. `$a` empieza en 2 y se abre dos veces; `$b` empieza en 10 y se abre una.

**26.** ¿Qué se muestra?

**Se envía al navegador:**

```
Soy Ana. Soy Luis, entrenador.
```

`Entrenador` **sobrescribe** el método y reutiliza el del padre con `parent::`. La misma llamada da resultados distintos según el objeto: eso es el **polimorfismo**.

**27.** ¿Qué ocurre al ejecutar esto?

Da un **Fatal error**: *Cannot access private property Socio::$nick*. Fuera de la clase no se puede leer una propiedad privada. Hay que crear un método público, por ejemplo `getNick()`.

**28.** ¿Qué fallo tiene este constructor?

**Se envía al navegador:**

```
[]
```

Falta `$this->`. `$nombre = $nombre` solo copia el parámetro en sí mismo, y la propiedad se queda vacía. Correcto: `$this->nombre = $nombre;`.

**29.** ¿Qué falta en esta página privada?

Falta `exit;` después de `header()`. Sin él, el script sigue y los datos privados viajan en la respuesta aunque el navegador redirija.

**30.** Un usuario con sesión y rol `socio` entra aquí. ¿Qué recibe? ¿Y uno sin sesión?

- **Socio con sesión:** código **403** y «Acceso denegado». Está autenticado, pero no autorizado.
- **Sin sesión:** una redirección a `login.php`.
- «Panel» solo lo ve un administrador.

**31.** ¿Por qué falla este código?

Las cookies van en los **encabezados**, y estos se envían antes que el cuerpo. Al escribir el `<h1>` ya ha empezado el cuerpo, y puede salir *Cannot modify header information - headers already sent*. `setcookie()` va arriba del todo, igual que `session_start()` y `header()`.

**32.** ¿Qué se muestra?

**Se envía al navegador:**

```
bool(true)
bool(false)
bool(false)
```

La segunda falla porque se distinguen mayúsculas. La tercera es `false` porque cada hash lleva una **sal aleatoria** distinta: por eso se usa `password_verify()` y no `===`.

## D · Preguntas tipo examen (5 puntos)

**33.** Una aplicación define esta clase:

**Se envía al navegador:**

```
-1
```

- a) Propiedad privada `$sesiones`; constructor `__construct()`; métodos `usar()` y `getSesiones()`.
- b) Muestra `-1`. No tiene sentido: no se pueden usar más sesiones de las que hay.
- c) Se comprueba **antes** de cambiar el valor:

```php
public function usar(): void {
    if ($this->sesiones <= 0) {
        throw new RuntimeException("No quedan sesiones");
    }
    $this->sesiones--;
}
```

**34.** FitZone guarda el usuario en `$_SESSION` y el idioma en una cookie. El botón «Salir» solo hace `header("Location: index.php")`. Después, al escribir la URL del panel, el usuario entra sin contraseña.

- a) Redirigir solo cambia de página. La sesión sigue viva en el servidor y el navegador sigue enviando su identificador.
- b) Hay que vaciar y destruir la sesión:

```php
session_start();
$_SESSION = [];
$p = session_get_cookie_params();
setcookie(session_name(), "", time() - 3600, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
session_destroy();
header("Location: index.php");
exit;
```

- c) No. Es una preferencia que no sirve para identificarse, y es útil conservarla.

**35.** Una tienda guarda el rol así: `setcookie("rol", "socio");`, y en el panel comprueba `if ($_COOKIE["rol"] === "admin")`.

- a) Cambiar el valor de la cookie a `admin` en su navegador y entrar en el panel.
- b) Guardando el rol en `$_SESSION` después del login, comprobándolo en cada página protegida y respondiendo 403 si no tiene permiso.
- c) Preferencias sin importancia: tema, idioma o última sección visitada.

**36.** Explica qué pruebas harías para saber si una zona privada está bien protegida.

- Entrar **sin sesión** escribiendo la URL directamente: debe llevar al login.
- Entrar con un usuario **sin el rol** necesario: debe dar 403.
- Probar una **contraseña incorrecta** y un usuario que no existe.
- Pulsar **Salir** y volver a la URL privada: no debe dejar entrar.
- Dejar pasar el tiempo de **caducidad** y recargar.

**37.** Una aplicación define esta clase:

**Se envía al navegador:**

```
30 no sí
```

- a) Para que solo se cambie con `ingresar()` y `retirar()`, que comprueban las reglas.
- b) `30 no sí`: no se pueden retirar 80, pero sí 20.
- c) Restaría dinero. Hay que comprobar `if ($cantidad <= 0) { throw new InvalidArgumentException("Cantidad no válida"); }` antes de sumar.

**38.** Una web guarda en la cookie `visitas` el número de veces que ha entrado el usuario:

- a) «Visita número 1» y «Visita número 3». En la primera la cookie no existe y se usa 0.
- b) Porque las cookies van en los encabezados, que se envían antes que el cuerpo.
- c) No: el usuario puede cambiar o borrar la cookie. Para algo importante se guarda en el servidor.

**39.** Un socio entra en `perfil.php?id=7`, cambia el 7 por un 8 y ve los datos de otra persona. Ha iniciado sesión correctamente.

- a) La **autorización**: sabemos quién es, pero no comprobamos si puede ver ese perfil.
- b) Que el id pedido sea el suyo, o que sea administrador. Si no, 403:

```php
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($id !== $_SESSION["id"] && $_SESSION["rol"] !== "admin") {
    http_response_code(403);
    exit("Acceso denegado");
}
```

- c) No: se puede escribir la URL a mano. Cada página protegida tiene que comprobarlo.

**40.** Analiza estas clases:

**Se envía al navegador:**

```
Goma: 10 | Remo: 140
```

- a) Hereda las propiedades, el constructor y `ficha()`. Sobrescribe `precioFinal()`.
- b) `Goma: 10 | Remo: 140`. `ficha()` está en el padre, pero llama al `precioFinal()` del objeto real.
- c) La clase hija no podría leerlo: saldría *Undefined property* y el precio final sería 0.

**41.** Una página privada caduca tras 30 minutos sin actividad:

- a) La hora de la última petición, en segundos. `time()` menos ese valor son los segundos sin actividad.
- b) No: entre las 10:20 y las 10:45 hay 25 minutos.
- c) Contaría desde el **login** y no desde la última actividad: a las 10:45 ya habría caducado, aunque estuviera usando la web.

**42.** Una tienda guarda el carrito en la sesión:

**Se envía al navegador:**

```
2 productos, 4 unidades
```

- a) Porque es una superglobal: está disponible en cualquier ámbito.
- b) `2 productos, 4 unidades` (3 gomas y 1 remo).
- c) Está en el servidor, así que el usuario no puede cambiar los precios. En una cookie, sí podría.

**43.** Una base de datos tiene las contraseñas guardadas en texto claro. La empresa duda entre cifrarlas con `md5()` o con `password_hash()`.

- a) Quien consiga la base de datos tiene todas las contraseñas, y mucha gente las repite en otros sitios.
- b) `password_hash()`. Es lento a propósito y añade una sal distinta a cada una. `md5()` es muy rápido y sin sal: dos contraseñas iguales dan el mismo hash. Además, ninguna de las dos **cifra**: un hash no se puede revertir.
- c) Buscando al usuario y usando `password_verify($clave, $hash)`.

**44.** Al iniciar sesión, una web ejecuta esto:

- a) Guarda la **contraseña** en la sesión, no regenera el identificador y falta `exit` después de redirigir (se envía también el mensaje de error).
- b) Corregido:

```php
if (password_verify($clave, $usuario["password"])) {
    session_regenerate_id(true);
    $_SESSION["id"] = $usuario["id"];
    $_SESSION["rol"] = $usuario["rol"];
    header("Location: panel.php");
    exit;
}
echo "Usuario o contraseña incorrectos";
```

- c) Para no dar pistas: si dijera «la contraseña está mal», un atacante sabría que el usuario existe.

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Una aplicación ha definido la siguiente clase:

**Se envía al navegador:**

```
25
```

- a) La propiedad privada es `$litros`, de tipo `int`. `__construct(int $inicial)` es el constructor y le da su valor inicial. Los métodos públicos son `gastar()`, que modifica el estado, y `consultar()`, que lo devuelve. El constructor también es público.
- b) El objeto empieza con 50; tras gastar 20 y 5 quedan 25, y eso se muestra. Usar el método público es válido. Escribir `$d->litros` desde fuera provoca un error, porque la propiedad es `private`.
- c) Comprobando la cantidad antes de modificar la propiedad:

```php
public function gastar(int $cantidad): void {
    if ($cantidad < 0 || $cantidad > $this->litros) {
        throw new InvalidArgumentException("Cantidad no válida");
    }
    $this->litros -= $cantidad;
}
```

**Idea clave:** la propiedad privada obliga a pasar por métodos, y ahí se comprueban las reglas.

**46.** **(Simulacro 1 · Pregunta 2)** Una alumna inicia sesión en un campus virtual. La aplicación guarda su identificador en `$_SESSION` y el idioma elegido en una cookie. Al pulsar «Cerrar sesión», la aplicación solo muestra la página de inicio. Otra persona usa después el mismo ordenador, escribe la dirección de las notas y las ve.

- a) Cambiar de página no afecta a la sesión. El navegador conserva la cookie con el identificador y el servidor conserva los datos, así que sigue reconociendo a la alumna.
- b) Recuperar la sesión con `session_start()`, vaciar `$_SESSION`, eliminar la cookie del identificador y destruir la sesión con `session_destroy()`. Después, redirigir y terminar con `exit`. Además, la página de notas debe comprobar la sesión en **cada** petición.
- c) No es necesario. El idioma es una preferencia que no identifica a nadie ni da acceso a nada.

**Idea clave:** cerrar sesión es invalidar la autenticación en el **servidor**, no cambiar de página.

**47.** **(Simulacro 2 · Pregunta 1)** Una aplicación ha definido la siguiente clase:

**Se envía al navegador:**

```
24 y 22
```

- a) Propiedad privada `$grados`; métodos públicos `subir()` y `leer()`. No declara constructor: la propiedad empieza en 20 porque se le da ese valor al declararla.
- b) `$salon` sube 1 (el valor por defecto) y después 3: 24. `$cocina` sube 2: 22. Cada `new` crea un objeto **independiente** con su propia propiedad, y `$this` se refiere al objeto que recibe la llamada.
- c) Comprobando el resultado antes de guardarlo:

```php
public function subir(int $n = 1): void {
    if ($this->grados + $n > 28) {
        throw new InvalidArgumentException("La temperatura máxima es 28");
    }
    $this->grados += $n;
}
```

**Idea clave:** la clase es el molde; cada objeto guarda su propio estado.

**48.** **(Simulacro 2 · Pregunta 2)** Una web de recetas guarda en una cookie el nombre del usuario, `usuario=marta`, y con esa cookie decide si puede editar sus recetas. Al salir, borra la cookie.

- a) La cookie está en el navegador y se puede crear o modificar con sus herramientas. Basta con escribir `usuario=marta` para que el servidor lo acepte: no se demuestra la identidad.
- b) Debe guardarse en `$_SESSION`, después de comprobar la contraseña con `password_verify()` y de regenerar el identificador con `session_regenerate_id(true)`. Así, el navegador solo tiene un identificador difícil de adivinar. Al cerrar, se vacía `$_SESSION`, se borra la cookie de sesión, se llama a `session_destroy()` y se redirige con `exit`.
- c) Para preferencias, como el tema o las recetas por página. Si alguien las modifica, no pasa nada.

**Idea clave:** el servidor nunca debe confiar en una identidad escrita en el navegador.

**49.** **(Simulacro 3 · Pregunta 1)** Una aplicación ha definido las siguientes clases:

**Se envía al navegador:**

```
55
```

- a) `Entrada` es la clase padre y `EntradaVip` la hija (`extends`). La propiedad es `$precio`, `protected`, así que la hija puede usarla. El método sobrescrito es `total()`.
- b) `$a` vale 20 y `$b` vale 20 + 15 = 35. Se muestra `55`. `EntradaVip` no tiene constructor propio y usa el **heredado**.
- c) Comprobándolo en el constructor del padre, que usan las dos:

```php
public function __construct(float $precio) {
    if ($precio < 0) {
        throw new InvalidArgumentException("El precio no puede ser negativo");
    }
    $this->precio = $precio;
}
```

**Idea clave:** lo que se comprueba en la clase padre protege también a sus hijas.

**50.** **(Simulacro 3 · Pregunta 2)** Un empleado inicia sesión en una intranet y accede a la gestión de vacaciones. El menú solo muestra «Nóminas» a los administradores, pero el empleado escribe `nominas.php` y la página se abre. La página solo comprueba que haya una sesión iniciada.

- a) La **autenticación** funciona: el sistema sabe quién es el empleado. Falla la **autorización**: no se comprueba si ese usuario puede ver las nóminas.
- b) Al principio de la página, comprobar la sesión y después el rol:

```php
session_start();
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}
if (($_SESSION["rol"] ?? "") !== "admin") {
    http_response_code(403);
    exit("Acceso denegado");
}
```

- c) No: el menú ya no la mostraba, y aun así ha entrado. Ocultar enlaces mejora la interfaz, pero cada recurso debe protegerse a sí mismo.

**Idea clave:** estar identificado no significa tener permiso para todo.

**51.** **(Simulacro 4 · Pregunta 1)** Una aplicación ha definido la siguiente clase:

**Se envía al navegador:**

```
Ninguna, 2, Correr
```

- a) La propiedad privada es `$tareas`, un array. `anadir()` no devuelve nada (`void`), `cuantas()` devuelve un `int` y `ultima()` un `string`.
- b) `Ninguna, 2, Correr`. Al principio el array está vacío y se busca la posición -1, que no existe. `??` evita el aviso y devuelve «Ninguna».
- c) Limpiando y comprobando el texto antes de guardarlo:

```php
public function anadir(string $tarea): void {
    $tarea = trim($tarea);
    if ($tarea === "") {
        throw new InvalidArgumentException("La tarea no puede estar vacía");
    }
    $this->tareas[] = $tarea;
}
```

**Idea clave:** un objeto debe impedir que se guarde en él un estado incorrecto.

**52.** **(Simulacro 4 · Pregunta 2)** Una web de banca cierra la sesión tras 10 minutos sin actividad. El código guarda la hora del último acceso, pero al superar el tiempo solo hace `header("Location: login.php");`. Se ha comprobado que, volviendo atrás y recargando, se sigue entrando.

- a) `header()` solo pide al navegador que vaya a otra página. La sesión sigue existiendo con los datos del usuario. Además, sin `exit` el script continúa: puede enviar el contenido privado y actualizar la hora del último acceso.
- b) Vaciar `$_SESSION`, eliminar la cookie de sesión, llamar a `session_destroy()`, redirigir y ejecutar `exit`. La comprobación debe hacerse al principio de todas las páginas privadas, antes de actualizar la hora.
- c) No. Es una preferencia de visualización que no permite el acceso, y mantenerla es más cómodo.

**Idea clave:** cuando caduca, la sesión hay que **destruirla**, igual que al pulsar «Salir».
