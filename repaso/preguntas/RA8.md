# RA8 · Páginas web dinámicas e interactivas

> Contesta en la libreta antes de mirar el [solucionario](../solucionario/RA8.md).

## A · Tipo test

**1.** ¿Qué ocurre si falta el archivo de un `include`?

- a) Sale un aviso (*warning*) y el script continúa
- b) Se crea el archivo vacío
- c) El script se detiene con un error fatal
- d) No pasa nada, ni siquiera un aviso

**2.** ¿Qué ocurre si falta el archivo de un `require`?

- a) Error fatal: el script se detiene
- b) Sale un aviso y continúa
- c) Se carga otro archivo
- d) Vuelve a intentarlo

**3.** ¿Para qué sirve el `_once` de `require_once`?

- a) Para cargarlo más rápido
- b) Para que no dé error si falta
- c) Para no cargar el mismo archivo dos veces
- d) Para cargarlo solo la primera vez que entra un usuario

**4.** ¿Qué contiene `__DIR__`?

- a) La carpeta del archivo donde está escrito
- b) La carpeta del usuario de Windows
- c) La URL de la página
- d) La carpeta `htdocs`

**5.** ¿Qué es el DOM?

- a) Un tipo de base de datos
- b) Un servidor de dominio
- c) Una función de PHP
- d) La representación de la página que JavaScript puede leer y modificar

**6.** ¿Qué hace `fetch()`?

- a) Una petición HTTP asíncrona desde JavaScript
- b) Leer una fila de la base de datos en el navegador
- c) Recargar la página
- d) Incluir un archivo PHP

**7.** ¿Qué significa «asíncrono»?

- a) Que solo se puede hacer una petición
- b) Que se recarga toda la página
- c) Que la página sigue funcionando mientras se espera la respuesta
- d) Que la petición es más segura

**8.** Una API responde con 404. ¿Qué hace `fetch()`?

- a) Salta directamente al `catch`
- b) Considera que la petición ha terminado y pone `respuesta.ok` a `false`
- c) Devuelve un JSON vacío
- d) Repite la petición

**9.** ¿Qué diferencia hay entre `textContent` e `innerHTML`?

- a) Son iguales
- b) `innerHTML` solo sirve para leer
- c) `textContent` escribe texto; `innerHTML` interpreta HTML
- d) `textContent` interpreta HTML; `innerHTML` escribe texto

**10.** ¿Qué es AJAX?

- a) Un framework de PHP
- b) Un lenguaje de servidor
- c) Una base de datos
- d) Una técnica para pedir datos al servidor sin recargar la página

**11.** ¿Qué selecciona `document.querySelector("#salas")`?

- a) La etiqueta `<salas>`
- b) El archivo `salas.php`
- c) Todos los elementos con clase `salas`
- d) El elemento con `id="salas"`

**12.** ¿Qué hace jQuery?

- a) Sustituye a PHP
- b) Simplifica en JavaScript el manejo del DOM y las peticiones AJAX
- c) Gestiona la base de datos
- d) Da estilo a la página

**13.** ¿Qué ventaja da un framework PHP como Laravel?

- a) Permite ejecutar PHP en el navegador
- b) Hace innecesario el servidor web
- c) Evita tener que validar
- d) Trae ya organizadas las rutas, las plantillas y el acceso a datos

**14.** ¿Qué hace un formulario bien diseñado cuando hay un error en un campo?

- a) Muestra el error y conserva los valores correctos
- b) Lleva al inicio
- c) Guarda los datos igualmente
- d) Se vacía entero

## B · Preguntas cortas

**15.** Haz una tabla mental de `include`, `require`, `include_once` y `require_once`.

**16.** ¿Qué usarías para `config.php`, `funciones.php`, `cabecera.php` y `publicidad.php`? ¿Por qué?

**17.** ¿Qué parte de una página dinámica hace PHP y cuál JavaScript?

**18.** Describe los pasos de una actualización con `fetch`.

**19.** ¿Por qué es útil que una página se actualice sin recargar?

**20.** ¿Qué debe ver el usuario si falla una llamada a la API?

**21.** ¿Qué ventajas e inconvenientes tiene validar en el cliente?

**22.** ¿Cómo generas con PHP las opciones de un `<select>` desde un array?

**23.** ¿Qué ventaja tiene poner la cabecera y el menú en archivos aparte?

**24.** ¿Para qué sirven `async` y `await`?

## C · Leer y corregir código

**25.** El archivo `saludo.php` contiene `Hola<br>`. ¿Cuántas veces sale «Hola»?

```php
include "saludo.php";
include_once "saludo.php";
include "saludo.php";
require_once "saludo.php";
```

**26.** ¿Qué se muestra si `no_existe.php` no existe? (Sin contar el texto del aviso.)

```php
echo "A ";
include "no_existe.php";
echo "B ";
require "no_existe.php";
echo "C ";
```

**27.** ¿Qué se muestra?

```php
<?php
$clases = ["Yoga" => 5, "Spinning" => 0];
?>
<ul>
<?php foreach ($clases as $nombre => $plazas): ?>
  <?php if ($plazas > 0): ?>
  <li><?= $nombre ?>: <?= $plazas ?></li>
  <?php else: ?>
  <li><?= $nombre ?>: completa</li>
  <?php endif; ?>
<?php endforeach; ?>
</ul>
```

**28.** ¿Qué se muestra?

```php
<?php
$elegida = "pilates";
foreach (["yoga", "pilates"] as $c) {
    $sel = $c === $elegida ? " selected" : "";
    echo "<option value=\"$c\"$sel>$c</option>";
}
```

**29.** La API devuelve `{"libres": 6}` con código 200. ¿Qué ve el usuario al principio y al final?

```html
<p id="plazas">Consultando…</p>
<script>
  fetch("api/plazas.php")
    .then(r => r.json())
    .then(d => { document.querySelector("#plazas").textContent = d.libres; });
</script>
```

**30.** En el código anterior, la API falla con un 500 y devuelve una página HTML de error. ¿Qué pasa? Corrígelo.

**31.** Escribe el `api/plazas.php` que necesita esa página.

**32.** ¿Qué fallo tiene?

```js
const d = fetch("api/estado.php").json();
document.querySelector("#estado").textContent = d.estado;
```

## D · Preguntas tipo examen (5 puntos)

**33.** Una página empieza así:

```php
<?php
require_once __DIR__ . "/conexion.php";
include __DIR__ . "/banner.php";
require_once __DIR__ . "/conexion.php";
include __DIR__ . "/banner.php";
```

- a) ¿Cuántas veces se ejecuta cada archivo?
- b) ¿Qué pasa si falta `conexion.php`? ¿Y si falta solo `banner.php`?
- c) ¿Para qué se usa `__DIR__`?

**34.** Observa la página:

```html
<p id="aforo">Cargando…</p>
<button id="ver">Actualizar</button>
<script>
document.querySelector("#ver").addEventListener("click", async () => {
  const p = document.querySelector("#aforo");
  try {
    const r = await fetch("api/aforo.php");
    if (!r.ok) throw new Error("HTTP " + r.status);
    const d = await r.json();
    p.textContent = d.personas + " personas";
  } catch {
    p.textContent = "No disponible";
  }
});
</script>
```

- a) ¿Qué se ve al abrir la página, antes de pulsar?
- b) ¿Qué se ve al pulsar si la API responde `{"personas": 23}`? ¿Y si responde 500?
- c) ¿Por qué no se recarga la página?

**35.** El formulario de alta de FitZone se vacía entero cada vez que hay un error en un campo.

- a) ¿Cómo conservarías lo que ha escrito el usuario?
- b) ¿Qué campo no deberías volver a rellenar?
- c) ¿Qué validaciones harías en el cliente y cuáles en el servidor?

**36.** Una web muestra el precio de un producto con `innerHTML = datos.descripcion`, y la descripción la escriben los usuarios.

- a) ¿Qué riesgo hay?
- b) ¿Cómo se arregla en JavaScript? ¿Y si lo mostrara PHP?
- c) ¿Basta con validar el formulario en el navegador?

**37.** Una página incluye sus componentes así:

```php
<?php
require "funciones.php";
require "funciones.php";
include "menu.php";
echo "Contenido";
```

`funciones.php` define la función `saludar()`.

- a) ¿Qué ocurre al ejecutarla?
- b) ¿Cómo se corrige?
- c) Una vez corregida, ¿qué se ve si falta `menu.php`?

**38.** La siguiente página muestra las últimas noticias:

```html
<ul id="lista"><li>Cargando…</li></ul>
<script>
  fetch("api/noticias.php")
    .then(r => { if (!r.ok) throw new Error(r.status); return r.json(); })
    .then(noticias => {
      const ul = document.querySelector("#lista");
      ul.textContent = "";
      for (const n of noticias) {
        const li = document.createElement("li");
        li.textContent = n.titulo;
        ul.append(li);
      }
    })
    .catch(() => { document.querySelector("#lista").textContent = "No disponible"; });
</script>
```

- a) ¿Qué se ve al principio y qué si la API devuelve `[{"titulo":"Nueva sala"},{"titulo":"Horario"}]`?
- b) ¿Qué se ve si la API devuelve `[]`? ¿Lo mejorarías?
- c) ¿Por qué se usa `textContent` para el título?

**39.** Un `<select>` se genera a partir de un array:

```php
<?php
$niveles = ["1" => "Inicial", "2" => "Medio", "3" => "Alto"];
$_POST["nivel"] = "2";   // simulamos que el formulario vuelve con un error
$elegido = $_POST["nivel"] ?? "";
?>
<select name="nivel">
<?php foreach ($niveles as $valor => $texto): ?>
<option value="<?= $valor ?>"<?= (string) $valor === $elegido ? " selected" : "" ?>><?= $texto ?></option>
<?php endforeach; ?>
</select>
```

- a) ¿Qué HTML se genera?
- b) ¿Para qué sirve `selected` aquí?
- c) ¿Por qué hace falta `(string)`?

**40.** El campo «nick» de un registro avisa, mientras se escribe, de si ya está ocupado.

- a) Describe el recorrido entre JavaScript y PHP.
- b) ¿Hay que volver a comprobarlo al enviar el formulario? ¿Por qué?
- c) ¿Qué pasa con el formulario si falla la comprobación por la red?

**41.** Compara estas dos formas de actualizar las plazas libres de una clase: (1) recargar la página completa cada minuto y (2) usar `fetch` cada minuto.

- a) ¿Qué se envía por la red en cada caso?
- b) ¿Qué nota un usuario que está rellenando un formulario?
- c) ¿Qué devuelve PHP en cada caso?

**42.** Este PHP debe responder JSON, pero el navegador da error al interpretarlo:

```php
<h1>API de plazas</h1>
<?php
$plazas = 6;
var_dump($plazas);
echo json_encode(["libres" => $plazas]);
```

- a) ¿Por qué falla `respuesta.json()`?
- b) Corrígelo.
- c) ¿Cómo verías desde el navegador qué está respondiendo la API?

**43.** Una web tiene 20 páginas con la misma cabecera, y cada una necesita un título distinto.

- a) ¿Cómo lo resolverías con `require`?
- b) ¿Por qué la cabecera puede usar una variable definida en la página?
- c) ¿Qué ocurre si una página no define el título? ¿Cómo lo evitas?

**44.** Un formulario valida la edad con `<input type="number" name="edad" min="16" required>`.

- a) ¿Qué comprueba el navegador?
- b) Explica dos formas de saltarse esa validación.
- c) Escribe la validación en el servidor y di qué ventaja tiene mantener las dos.

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Una página utiliza componentes comunes:

```php
<?php
require_once __DIR__ . "/sesion.php";
include __DIR__ . "/anuncio.php";
require_once __DIR__ . "/sesion.php";
include __DIR__ . "/anuncio.php";
include __DIR__ . "/anuncio.php";
?>
```

- a) Razona cuántas veces se ejecuta cada archivo si ambos existen.
- b) Explica qué diferencia habría si faltara `sesion.php` y si faltara solo `anuncio.php`.
- c) Indica qué utilidad tiene `__DIR__`.

**46.** **(Simulacro 1 · Pregunta 2)** Esta página muestra la temperatura de una sala mediante un servicio:

```html
<p id="temp">Midiendo...</p>
<script>
  fetch("/api/temperatura.php")
    .then(respuesta => {
      if (!respuesta.ok) throw new Error("Error HTTP");
      return respuesta.json();
    })
    .then(datos => {
      document.querySelector("#temp").textContent = datos.grados + " °C";
    })
    .catch(() => {
      document.querySelector("#temp").textContent = "Sin datos";
    });
</script>
```

- a) Explica qué texto aparece al principio y qué ocurre si la API devuelve `{"grados":21}`.
- b) Indica qué verá el usuario si la respuesta tiene estado 500.
- c) Razona por qué se actualiza el contenido sin recargar la página.

**47.** **(Simulacro 2 · Pregunta 1)** Una página contiene estas instrucciones:

```php
<?php
echo "Inicio ";
include __DIR__ . "/novedades.php";
echo "Medio ";
require __DIR__ . "/precios.php";
echo "Fin";
?>
```

`novedades.php` y `precios.php` contienen, respectivamente, los textos `Novedades ` y `Precios `.

- a) Indica qué se muestra si existen los dos.
- b) Explica qué se muestra si falta solo `novedades.php` y si falta solo `precios.php`.
- c) ¿Qué instrucción usarías para un archivo con funciones y por qué?

**48.** **(Simulacro 2 · Pregunta 2)** Esta página muestra los mensajes sin leer al pulsar un botón:

```html
<button id="ver">Comprobar</button>
<p id="aviso">Pulsa para comprobar</p>
<script>
document.querySelector("#ver").addEventListener("click", () => {
  const p = document.querySelector("#aviso");
  p.textContent = "Consultando...";
  fetch("/api/mensajes.php")
    .then(r => {
      if (!r.ok) throw new Error("Error HTTP");
      return r.json();
    })
    .then(d => { p.textContent = d.sinLeer === 0 ? "No hay mensajes" : d.sinLeer + " sin leer"; })
    .catch(() => { p.textContent = "Inténtalo más tarde"; });
});
</script>
```

- a) Explica los textos que aparecen, en orden, si se pulsa y la API devuelve `{"sinLeer":0}`.
- b) Indica qué verá el usuario si la API devuelve un 404 y si se queda sin conexión.
- c) Razona por qué la página sigue funcionando mientras se espera la respuesta.

**49.** **(Simulacro 3 · Pregunta 1)** Un proyecto tiene `index.php` y `admin/panel.php`. Los dos usan `comun/cabecera.php`. En `admin/panel.php` se ha escrito:

```php
<?php
$titulo = "Panel";
require "comun/cabecera.php";
include_once __DIR__ . "/../comun/menu.php";
include_once __DIR__ . "/../comun/menu.php";
?>
```

- a) Razona cuántas veces se muestra el menú.
- b) Explica por qué falla la línea de la cabecera al abrir `admin/panel.php` y qué ocurre con el resto.
- c) Corrígela e indica qué aporta `__DIR__`.

**50.** **(Simulacro 3 · Pregunta 2)** Esta página muestra el precio de un producto con una función asíncrona:

```html
<p id="precio">Cargando...</p>
<script>
  async function cargar() {
    const p = document.querySelector("#precio");
    try {
      const r = await fetch("/api/precio.php?id=5");
      if (!r.ok) throw new Error("HTTP " + r.status);
      const d = await r.json();
      p.textContent = d.precio + " €";
    } catch {
      p.textContent = "Precio no disponible";
    }
  }
  cargar();
</script>
```

- a) Explica qué aparece al principio y qué ocurre si la API devuelve `{"precio":15}`.
- b) Indica qué verá el usuario si la API responde 200, pero con el texto `Error de conexión` en vez de JSON.
- c) Explica qué hacen `await` y `textContent`.

**51.** **(Simulacro 4 · Pregunta 1)** El archivo `contador.php` contiene solo esto:

```php
<?php
$n = ($n ?? 0) + 1;
```

Y la página principal:

```php
<?php
include __DIR__ . "/contador.php";
include __DIR__ . "/contador.php";
include_once __DIR__ . "/contador.php";
require __DIR__ . "/contador.php";
echo $n;
?>
```

- a) Razona cuántas veces se ejecuta `contador.php` y qué se muestra.
- b) Explica qué se mostraría si `contador.php` no existiera.
- c) Indica por qué la página puede usar `$n`, si se crea en otro archivo.

**52.** **(Simulacro 4 · Pregunta 2)** Un formulario envía un comentario sin recargar la página:

```html
<form id="f"><input name="texto" required><button>Enviar</button></form>
<p id="estado"></p>
<script>
document.querySelector("#f").addEventListener("submit", e => {
  e.preventDefault();
  fetch("/api/comentar.php", { method: "POST", body: new FormData(e.target) })
    .then(r => {
      if (!r.ok) throw new Error("Error HTTP");
      return r.json();
    })
    .then(d => { document.querySelector("#estado").textContent = "Guardado con el número " + d.id; })
    .catch(() => { document.querySelector("#estado").textContent = "No se ha podido guardar"; });
});
</script>
```

- a) Explica para qué sirve `e.preventDefault()` y qué se ve si la API responde 201 con `{"id":12}`.
- b) Indica qué verá el usuario si el servidor responde 400 porque el texto está vacío.
- c) Razona si `required` permite quitar la validación en `comentar.php`.
