# RA8 · Páginas web dinámicas e interactivas — Solucionario

> Respuestas de [preguntas/RA8.md](../preguntas/RA8.md), con la misma numeración.

## A · Tipo test

**1.** ¿Qué ocurre si falta el archivo de un `include`?

✅ **a)** Sale un aviso (*warning*) y el script continúa

Va bien para partes no imprescindibles, como un banner o un pie.

**2.** ¿Qué ocurre si falta el archivo de un `require`?

✅ **a)** Error fatal: el script se detiene

Se usa con lo imprescindible: configuración, conexión, clases.

**3.** ¿Para qué sirve el `_once` de `require_once`?

✅ **c)** Para no cargar el mismo archivo dos veces

Es imprescindible con archivos que definen funciones o clases: cargarlos dos veces daría *Cannot redeclare*.

**4.** ¿Qué contiene `__DIR__`?

✅ **a)** La carpeta del archivo donde está escrito

Es una ruta del disco, no una URL. Sirve para `require`, no para el `src` de una imagen.

**5.** ¿Qué es el DOM?

✅ **d)** La representación de la página que JavaScript puede leer y modificar

Al cambiar el DOM cambia lo que se ve, sin recargar.

**6.** ¿Qué hace `fetch()`?

✅ **a)** Una petición HTTP asíncrona desde JavaScript

No lo confundas con el `fetch()` de PDO, que se ejecuta en el servidor.

**7.** ¿Qué significa «asíncrono»?

✅ **c)** Que la página sigue funcionando mientras se espera la respuesta

El resto del código no se bloquea; el resultado se trata cuando llega.

**8.** Una API responde con 404. ¿Qué hace `fetch()`?

✅ **b)** Considera que la petición ha terminado y pone `respuesta.ok` a `false`

`fetch` solo va al `catch` por sí mismo si falla la red. Por eso hay que mirar `respuesta.ok`.

**9.** ¿Qué diferencia hay entre `textContent` e `innerHTML`?

✅ **c)** `textContent` escribe texto; `innerHTML` interpreta HTML

Con datos de fuera es más seguro `textContent`, porque no ejecuta etiquetas.

**10.** ¿Qué es AJAX?

✅ **d)** Una técnica para pedir datos al servidor sin recargar la página

Hoy se suele hacer con `fetch` y JSON, aunque la X del nombre venga de XML.

**11.** ¿Qué selecciona `document.querySelector("#salas")`?

✅ **d)** El elemento con `id="salas"`

Usa selectores CSS: `#` para id, `.` para clase.

**12.** ¿Qué hace jQuery?

✅ **b)** Simplifica en JavaScript el manejo del DOM y las peticiones AJAX

Es una librería de JavaScript que se ejecuta en el navegador.

**13.** ¿Qué ventaja da un framework PHP como Laravel?

✅ **d)** Trae ya organizadas las rutas, las plantillas y el acceso a datos

Ahorra trabajo repetido y ofrece una estructura, normalmente basada en MVC.

**14.** ¿Qué hace un formulario bien diseñado cuando hay un error en un campo?

✅ **a)** Muestra el error y conserva los valores correctos

Se vuelve a pintar `value="<?= htmlspecialchars($nombre) ?>"`. La contraseña no se vuelve a mostrar.

## B · Preguntas cortas

**15.** Haz una tabla mental de `include`, `require`, `include_once` y `require_once`.

- `include`: si falta, avisa y sigue. Se puede repetir.
- `require`: si falta, se detiene. Se puede repetir.
- `include_once`: como `include`, pero una sola vez.
- `require_once`: como `require`, pero una sola vez.

**16.** ¿Qué usarías para `config.php`, `funciones.php`, `cabecera.php` y `publicidad.php`? ¿Por qué?

- `config.php` y `funciones.php`: `require_once`, son imprescindibles y no se deben repetir.
- `cabecera.php`: `require`, sin ella la página sale mal.
- `publicidad.php`: `include`, si falta la página puede continuar.

**17.** ¿Qué parte de una página dinámica hace PHP y cuál JavaScript?

**PHP** genera el HTML inicial en el servidor, antes de enviarlo. **JavaScript** actúa después en el navegador: responde a clics, pide datos con `fetch` y cambia partes de la página.

**18.** Describe los pasos de una actualización con `fetch`.

1. Ocurre un evento (se carga la página o hay un clic).
2. `fetch()` envía una petición HTTP al servidor.
3. PHP responde con JSON.
4. Se comprueba `respuesta.ok`.
5. `respuesta.json()` convierte el texto en datos.
6. Se modifica el DOM con `textContent`.

**19.** ¿Por qué es útil que una página se actualice sin recargar?

Es más rápida, porque solo viajan los datos necesarios, y el usuario no pierde lo que estaba haciendo: el scroll, lo escrito en un formulario o un vídeo en marcha.

**20.** ¿Qué debe ver el usuario si falla una llamada a la API?

Un mensaje comprensible, como «No disponible, inténtalo más tarde», y el resto de la página debe seguir funcionando. No hay que dejar «Cargando…» para siempre ni mostrar el error técnico.

**21.** ¿Qué ventajas e inconvenientes tiene validar en el cliente?

**Ventajas:** respuesta inmediata y menos peticiones al servidor. **Inconveniente:** se puede saltar, así que no da seguridad. Siempre hay que validar también en el servidor.

**22.** ¿Cómo generas con PHP las opciones de un `<select>` desde un array?

Con un `foreach`, que crea una `<option>` por elemento:

```php
<select name="clase">
<?php foreach ($clases as $clase): ?>
  <option value="<?= htmlspecialchars($clase) ?>"><?= htmlspecialchars($clase) ?></option>
<?php endforeach; ?>
</select>
```

**23.** ¿Qué ventaja tiene poner la cabecera y el menú en archivos aparte?

Se escriben una sola vez y se usan en todas las páginas. Si cambia un enlace del menú, se corrige en un único archivo.

**24.** ¿Para qué sirven `async` y `await`?

Para escribir código asíncrono de forma más legible. `await` espera el resultado de una promesa (como `fetch`) sin bloquear la página, y solo se usa dentro de una función `async` o en un módulo. Los errores se tratan con `try … catch`.

## C · Leer y corregir código

**25.** El archivo `saludo.php` contiene `Hola<br>`. ¿Cuántas veces sale «Hola»?

**Dos.** El primer `include` lo carga. `include_once` ve que ya se cargó y no hace nada. El tercero, sin `_once`, lo carga otra vez. `require_once` tampoco hace nada.

**26.** ¿Qué se muestra si `no_existe.php` no existe? (Sin contar el texto del aviso.)

`A B`. El `include` solo avisa y continúa; el `require` provoca un error fatal y nunca se llega a «C».

**27.** ¿Qué se muestra?

**Se envía al navegador:**

```
<ul>
<li>Yoga: 5</li>
<li>Spinning: completa</li>
</ul>
```

Es la sintaxis alternativa (`:` y `endif`/`endforeach`), pensada para mezclar con HTML. Se genera un `<li>` por clase, según las plazas.

**28.** ¿Qué se muestra?

**Se envía al navegador:**

```
<option value="yoga">yoga</option><option value="pilates" selected>pilates</option>
```

Así se conserva la opción que eligió el usuario cuando se vuelve a mostrar el formulario tras un error.

**29.** La API devuelve `{"libres": 6}` con código 200. ¿Qué ve el usuario al principio y al final?

Primero «Consultando…» y, cuando llega la respuesta, «6». La página no se recarga: solo cambia el texto de ese párrafo.

**30.** En el código anterior, la API falla con un 500 y devuelve una página HTML de error. ¿Qué pasa? Corrígelo.

Se queda en «Consultando…» para siempre: `r.json()` falla porque no es JSON, y nadie captura el error. Hay que comprobar `ok` y añadir un `catch`:

```js
fetch("api/plazas.php")
  .then(r => {
    if (!r.ok) throw new Error("HTTP " + r.status);
    return r.json();
  })
  .then(d => { document.querySelector("#plazas").textContent = d.libres; })
  .catch(() => { document.querySelector("#plazas").textContent = "No disponible"; });
```

**31.** Escribe el `api/plazas.php` que necesita esa página.

```php
<?php
header("Content-Type: application/json");
echo json_encode(["libres" => 6]);
```

No debe escribir nada más (ni HTML ni espacios antes de `<?php`): estropearía el JSON o los encabezados. En la realidad, el 6 saldría de la base de datos.

**32.** ¿Qué fallo tiene?

`fetch()` no devuelve la respuesta, sino una **promesa**, que no tiene `.json()`. Hay que esperar dos veces, dentro de una función `async`:

```js
const r = await fetch("api/estado.php");
const d = await r.json();
```

## D · Preguntas tipo examen (5 puntos)

**33.** Una página empieza así:

- a) `conexion.php`, **una**; `banner.php`, **dos**, y se vería el banner repetido.
- b) Sin `conexion.php`, error fatal y se detiene. Sin `banner.php`, salen avisos y la página continúa.
- c) Para construir la ruta desde la carpeta de este archivo y que funcione siempre, sin depender de la carpeta desde la que se ejecuta.

**34.** Observa la página:

- a) «Cargando…», y se queda así hasta que se pulsa, porque la petición solo se hace en el clic. Sería mejor otro texto, como «Pulsa para ver el aforo».
- b) «23 personas». Con un 500, `r.ok` es `false`, se lanza el error y se ve «No disponible».
- c) Porque `fetch` hace la petición por detrás y JavaScript cambia solo el texto de ese párrafo en el DOM.

**35.** El formulario de alta de FitZone se vacía entero cada vez que hay un error en un campo.

- a) Volviendo a pintar cada valor: `value="<?= htmlspecialchars($_POST["nombre"] ?? "") ?>"`, y `selected` o `checked` donde toque.
- b) La contraseña.
- c) En el cliente, las que ayudan: `required`, `type="email"`, `minlength`. En el servidor, **todas**, y además las que necesitan datos, como comprobar que el nick no esté repetido.

**36.** Una web muestra el precio de un producto con `innerHTML = datos.descripcion`, y la descripción la escriben los usuarios.

- a) XSS: un usuario puede guardar HTML con código JavaScript, y se ejecutará en el navegador de los demás.
- b) En JavaScript, con `textContent`. En PHP, con `htmlspecialchars()` al mostrarlo.
- c) No, se puede saltar. Hay que validar en el servidor y escapar siempre en la salida.

**37.** Una página incluye sus componentes así:

- a) Error fatal: *Cannot redeclare saludar()*, porque el archivo se carga dos veces.
- b) Con `require_once`, y con `__DIR__ . "/funciones.php"` para que la ruta sea segura.
- c) Un aviso por el `include` y después «Contenido».

**38.** La siguiente página muestra las últimas noticias:

- a) «Cargando…» y después una lista con «Nueva sala» y «Horario».
- b) La lista vacía, sin ningún mensaje. Conviene comprobar `noticias.length === 0` y poner «No hay noticias».
- c) Porque escribe texto y no interpreta HTML: evita un ataque XSS si el título contiene etiquetas.

**39.** Un `<select>` se genera a partir de un array:

**Se envía al navegador:**

```
<select name="nivel">
<option value="1">Inicial</option>
<option value="2" selected>Medio</option>
<option value="3">Alto</option>
</select>
```

- a) Un `<select>` con tres opciones y «Medio» seleccionada.
- b) Para conservar lo que eligió el usuario al volver a mostrar el formulario.
- c) PHP convierte las claves `"1"`, `"2"` y `"3"` en enteros, y `2 === "2"` sería falso.

**40.** El campo «nick» de un registro avisa, mientras se escribe, de si ya está ocupado.

- a) JavaScript captura el evento → `fetch("api/nick.php?nick=ana18")` → PHP consulta la base de datos → responde `{"libre": false}` → JavaScript muestra el aviso junto al campo.
- b) Sí: se puede saltar, y alguien puede coger el nick en ese rato. La última barrera es la restricción `UNIQUE`.
- c) Debe seguir funcionando: se envía normalmente y el servidor valida. El aviso es solo una ayuda.

**41.** Compara estas dos formas de actualizar las plazas libres de una clase: (1) recargar la página completa cada minuto y (2) usar `fetch` cada minuto.

- a) En (1), todo el HTML de nuevo. En (2), solo un JSON pequeño.
- b) En (1) puede perder lo que ha escrito. En (2), nada: solo cambia el número.
- c) En (1), HTML completo. En (2), JSON con `Content-Type: application/json`.

**42.** Este PHP debe responder JSON, pero el navegador da error al interpretarlo:

- a) El cuerpo no es solo JSON: lleva el `<h1>` y la salida de `var_dump()`.
- b) Sin nada más que el JSON:

```php
<?php
header("Content-Type: application/json");
echo json_encode(["libres" => 6]);
```

- c) Con las herramientas de desarrollo (F12), en la pestaña **Red**, o abriendo la URL de la API.

**43.** Una web tiene 20 páginas con la misma cabecera, y cada una necesita un título distinto.

- a) Definiendo el título antes de incluir la cabecera:

```php
<?php
$titulo = "Clases";
require __DIR__ . "/cabecera.php";
```

Y en `cabecera.php`: `<title><?= htmlspecialchars($titulo) ?></title>`.

- b) Porque el código incluido se ejecuta en el mismo ámbito donde está el `require`.
- c) Saldría *Undefined variable*. Se evita con `$titulo ?? "FitZone"`.

**44.** Un formulario valida la edad con `<input type="number" name="edad" min="16" required>`.

- a) Que se ha escrito algo, que es un número y que es 16 o más.
- b) Quitar los atributos con las herramientas del navegador (F12), o enviar la petición con otro programa, sin usar el formulario.
- c) Con las dos, el usuario recibe avisos rápidos y el servidor garantiza los datos:

```php
$edad = filter_input(INPUT_POST, "edad", FILTER_VALIDATE_INT, ["options" => ["min_range" => 16]]);
if ($edad === false || $edad === null) {
    $errores["edad"] = "Debes tener 16 años o más";
}
```

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Una página utiliza componentes comunes:

- a) `sesion.php` se ejecuta **una** vez, porque `require_once` no vuelve a cargar un archivo ya incluido. `anuncio.php` se ejecuta **tres** veces: `include` no impide repetirlo.
- b) Sin `sesion.php`, `require_once` provoca un error que detiene el script. Sin `anuncio.php`, cada `include` que falla emite avisos (*warnings*) y la página continúa.
- c) Proporciona la carpeta del archivo donde está escrito. Así la ruta no depende de la carpeta desde la que se ejecute el script.

**Idea clave:** `require` para lo imprescindible, `include` para lo prescindible y `_once` para no repetir.

**46.** **(Simulacro 1 · Pregunta 2)** Esta página muestra la temperatura de una sala mediante un servicio:

- a) Aparece «Midiendo...». `fetch()` hace la petición; como la respuesta es correcta, `json()` interpreta el cuerpo y el párrafo pasa a mostrar «21 °C».
- b) `respuesta.ok` es `false`, así que se lanza un error y se ejecuta `catch()`: el usuario ve «Sin datos».
- c) Porque JavaScript hace la petición desde el navegador, sin una navegación nueva. Después `querySelector` localiza el elemento del DOM y `textContent` cambia solo su texto. El resto de la página no se toca.

**Idea clave:** PHP da el dato; JavaScript cambia la parte de la página que lo muestra.

**47.** **(Simulacro 2 · Pregunta 1)** Una página contiene estas instrucciones:

- a) `Inicio Novedades Medio Precios Fin`: el contenido se inserta en el lugar de cada instrucción.
- b) Sin `novedades.php`: `Inicio`, un aviso, y continúa con `Medio Precios Fin`. Sin `precios.php`: `Inicio Novedades Medio` y un error fatal; «Fin» no aparece.
- c) `require_once`. Es imprescindible, y cargarlo dos veces daría un error al declarar otra vez las mismas funciones.

**Idea clave:** la diferencia entre `include` y `require` solo se nota cuando el archivo **falta**.

**48.** **(Simulacro 2 · Pregunta 2)** Esta página muestra los mensajes sin leer al pulsar un botón:

- a) Primero «Pulsa para comprobar»; al hacer clic, «Consultando...»; al llegar la respuesta, «No hay mensajes», porque `sinLeer` es 0.
- b) En los dos casos, «Inténtalo más tarde», pero por caminos distintos. Con un 404 hay respuesta y es nuestro `throw` el que lleva al `catch`. Sin conexión no hay respuesta, y `fetch` falla por sí mismo.
- c) Porque `fetch` es **asíncrono**: la petición se hace en segundo plano y las funciones de `then` se ejecutan cuando llega el resultado. No se bloquea el navegador.

**Idea clave:** `fetch` no considera un 404 o un 500 como un fallo; por eso hay que mirar `r.ok`.

**49.** **(Simulacro 3 · Pregunta 1)** Un proyecto tiene `index.php` y `admin/panel.php`. Los dos usan `comun/cabecera.php`. En `admin/panel.php` se ha escrito:

- a) Si se llegara a esas líneas, **una** vez: `include_once` no vuelve a cargarlo.
- b) La ruta es relativa a la carpeta desde la que se ejecuta, `admin/`, y ahí no existe `comun/`. Como es un `require`, se produce un error fatal y el menú no llega a mostrarse.
- c) `require __DIR__ . "/../comun/cabecera.php";`. `__DIR__` es la carpeta de `panel.php`; desde ella se sube un nivel y se entra en `comun`. Así la ruta es siempre la misma.

**Idea clave:** con `__DIR__` las rutas parten del archivo, no de quien lo ejecuta.

**50.** **(Simulacro 3 · Pregunta 2)** Esta página muestra el precio de un producto con una función asíncrona:

- a) «Cargando...» y, cuando llega la respuesta, «15 €».
- b) «Precio no disponible». `r.ok` es `true`, pero `r.json()` no puede interpretar ese texto y lanza un error, que recoge el `catch`.
- c) `await` espera el resultado de la operación asíncrona sin bloquear la página. `textContent` sustituye el texto del elemento sin interpretarlo como HTML, y el resto de la página no cambia.

**Idea clave:** `try … catch` recoge los errores de red, los HTTP que lanzamos y los de JSON.

**51.** **(Simulacro 4 · Pregunta 1)** El archivo `contador.php` contiene solo esto:

- a) Se ejecuta **tres** veces y se muestra `3`: los dos `include` y el `require` lo cargan siempre. `include_once` no, porque ya se había incluido.
- b) Avisos por los dos `include` y por el `include_once`, y después un error fatal en `require`. No se llegaría al `echo`.
- c) Porque el código incluido se ejecuta como si estuviera escrito en ese lugar: comparte el mismo ámbito de variables.

**Idea clave:** `_once` tiene en cuenta si el archivo **ya se ha cargado**, aunque fuera con otra instrucción.

**52.** **(Simulacro 4 · Pregunta 2)** Un formulario envía un comentario sin recargar la página:

- a) Impide el envío normal del formulario, que recargaría la página. Como 201 es un código 2xx, `r.ok` es `true` y se ve «Guardado con el número 12».
- b) «No se ha podido guardar»: 400 no es 2xx, se lanza el error y actúa el `catch`. Sería mejor leer el mensaje del servidor y mostrar qué campo está mal.
- c) No. `required` es una ayuda en el navegador que se puede saltar. El servidor recibe los datos en `$_POST["texto"]` y debe validarlos siempre.

**Idea clave:** que el envío sea asíncrono no cambia las obligaciones del servidor.
