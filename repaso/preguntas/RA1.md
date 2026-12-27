# RA1 · Arquitecturas y tecnologías web

> Contesta en la libreta antes de mirar el [solucionario](../solucionario/RA1.md).

## A · Tipo test

**1.** ¿Dónde se ejecuta el código PHP de una página web?

- a) Una parte en el servidor y otra en el navegador
- b) En el navegador, al recibir la página
- c) En el servidor, antes de enviar la respuesta
- d) En la base de datos

**2.** Si haces clic derecho → «Ver código fuente» en una página `.php`, ¿qué ves?

- a) El HTML que ha generado PHP
- b) El código PHP original
- c) El código PHP cifrado
- d) Nada, porque está protegido

**3.** ¿Qué tecnología se ejecuta normalmente en el navegador?

- a) PHP
- b) JavaScript
- c) MariaDB
- d) Apache

**4.** En una arquitectura de tres capas, ¿a qué capa pertenece la regla «un socio no puede reservar dos clases a la misma hora»?

- a) Presentación
- b) Datos
- c) Negocio
- d) Navegador

**5.** ¿Qué diferencia hay entre HTTP y HTTPS?

- a) HTTPS es más moderno y no usa HTTP
- b) HTTPS solo sirve para páginas de pago
- c) HTTPS es HTTP protegido con TLS: el intercambio viaja cifrado
- d) HTTP va por TCP/IP y HTTPS no

**6.** ¿Qué significa un código de estado que empieza por 5 (por ejemplo, 500)?

- a) El cliente ha pedido algo mal
- b) La petición ha ido bien
- c) El navegador debe ir a otra URL
- d) Ha fallado algo en el servidor

**7.** ¿Qué código devuelve el servidor cuando el recurso pedido no existe?

- a) 404
- b) 200
- c) 403
- d) 500

**8.** ¿Para qué sirve el encabezado `Content-Type`?

- a) Para guardar el contenido de la página
- b) Para indicar el tamaño de la página
- c) Para decir si la petición ha ido bien
- d) Para decir en qué formato está el cuerpo de la respuesta

**9.** En XAMPP, ¿qué hace Apache?

- a) Guarda las tablas de la base de datos
- b) Traduce PHP a JavaScript
- c) Diseña las páginas
- d) Recibe las peticiones HTTP y devuelve las respuestas

**10.** ¿Por qué no funciona abrir un archivo `.php` con doble clic (`file:///C:/…`)?

- a) Porque falta la extensión `.html`
- b) Porque el navegador necesita permiso
- c) Porque no pasa por el servidor web y nadie ejecuta el PHP
- d) Porque PHP solo funciona en Internet

**11.** ¿Cuál de estos es un servidor web alternativo a Apache?

- a) Nginx
- b) MariaDB
- c) PDO
- d) jQuery

**12.** ¿Qué es PHP-FPM?

- a) Un gestor de procesos que ejecuta PHP para el servidor web
- b) Un framework de PHP
- c) Un editor de código
- d) Una base de datos

**13.** ¿Qué hace la tecnología CGI?

- a) Da estilo a las páginas
- b) Guarda sesiones de usuario
- c) Cifra las comunicaciones
- d) Permite que el servidor web ejecute un programa externo y devuelva su salida

**14.** ¿Qué pareja lenguaje/entorno de servidor es correcta?

- a) SQL con JSP
- b) Java con JSP y Servlets
- c) CSS con ASP.NET
- d) HTML con PHP-FPM

## B · Preguntas cortas

**15.** Explica en orden los pasos desde que escribes una URL `.php` en el navegador hasta que ves la página.

**16.** ¿Qué diferencia hay entre una página estática y una dinámica?

**17.** Nombra las tres capas de una aplicación web y pon una tecnología de cada una.

**18.** ¿Qué ventaja tiene separar una aplicación en capas?

**19.** ¿Por qué no se pueden dejar secretos (contraseñas, claves de API) en JavaScript?

**20.** ¿Qué partes tiene una respuesta HTTP?

**21.** ¿Qué significan los códigos 200, 302, 403, 404 y 500?

**22.** ¿Qué es un servidor de bases de datos y en qué se diferencia de un servidor web?

**23.** ¿Se puede desactivar una validación hecha con HTML o JavaScript? ¿Qué consecuencia tiene?

**24.** ¿Qué contiene XAMPP y para qué se usa cada parte en este módulo?

## C · Leer y corregir código

**25.** ¿Qué **recibe el navegador** cuando se ejecuta este archivo?

```php
<?php
$socio = "Ana";
// comentario de PHP
?>
<!-- comentario de HTML -->
<p>Hola, <?= $socio ?></p>
```

**26.** ¿Qué envía este script al navegador y en qué formato?

```php
<?php
$estado = ["gimnasio" => "FitZone", "abierto" => true, "aforo" => 50];
header("Content-Type: application/json");
echo json_encode($estado);
```

**27.** Observa esta respuesta. ¿Qué es cada línea?

```
HTTP/1.1 200 OK
Content-Type: application/json

{"libres": 6}
```

**28.** En este archivo, ¿qué parte se ejecuta en el servidor y cuál en el navegador?

```php
<?php $plazas = 3; ?>
<button onclick="alert('Quedan plazas')">Ver</button>
<p>Plazas: <?= $plazas ?></p>
```

**29.** Un compañero abre `file:///C:/xampp/htdocs/hola.php` y no ve el resultado de su `echo`. ¿Cuál es el fallo y cómo se arregla?

**30.** ¿Por qué esto no puede funcionar?

```html
<script>
  <?php $total = 0; ?>
  function sumar() {
    <?php $total = $total + 1; ?>
    alert(<?= $total ?>);
  }
</script>
```

**31.** Clasifica en presentación, negocio o datos: (1) un `<form>` de alta, (2) `INSERT INTO socios …`, (3) calcular si un socio es joven o senior, (4) una hoja CSS, (5) comprobar que el socio está al corriente de pago.

**32.** ¿Qué fallo de seguridad hay aquí?

```html
<script>
  const clave = "admin2027";
  if (prompt("Clave") === clave) location.href = "panel.php";
</script>
```

## D · Preguntas tipo examen (5 puntos)

**33.** En la web de FitZone, un socio elige una clase y pulsa «Reservar». La aplicación comprueba que queda sitio y apunta la reserva.

- a) Sitúa en su capa: mostrar las clases, comprobar que queda sitio y guardar la reserva.
- b) ¿Por qué la comprobación definitiva no puede hacerse solo en el navegador?
- c) ¿Qué problema puede haber si dos socios reservan la última plaza a la vez?

**34.** Al pedir dos páginas recibes estas respuestas:

```
A)  HTTP/1.1 403 Forbidden
    Content-Type: text/html; charset=UTF-8

    <p>Solo administradores</p>

B)  HTTP/1.1 500 Internal Server Error
    Content-Type: text/plain; charset=UTF-8

    Error interno
```

- a) ¿Qué indica cada código de estado?
- b) ¿Cómo interpretará el navegador cada cuerpo?
- c) ¿Qué revisarías ante la respuesta B?

**35.** Una empresa duda entre una web solo con HTML y CSS y una con PHP y base de datos para su catálogo de 2.000 productos, que cambia cada día.

- a) ¿Qué opción recomiendas y por qué?
- b) ¿Qué componentes necesitará el servidor?
- c) ¿Qué recibe el navegador en cada caso?

**36.** Explica qué tareas son del cliente y cuáles del servidor en un inicio de sesión, y razona cuáles no se pueden dejar solo en el cliente.

**37.** Una biblioteca tiene una web para renovar préstamos. El usuario pulsa «Renovar» y ve la nueva fecha de devolución.

- a) Describe el recorrido completo de la petición, desde el clic hasta que se ve la fecha.
- b) Di en qué capa está la regla «solo se puede renovar dos veces».
- c) ¿Qué recibe el navegador: código PHP, HTML o SQL? Justifícalo.

**38.** Al enviar un formulario de acceso, el servidor responde:

```
HTTP/1.1 302 Found
Location: panel.php
```

- a) ¿Qué indica el código de estado?
- b) ¿Qué hace el navegador al recibirlo? ¿Cuántas peticiones hay en total?
- c) ¿Qué instrucción de PHP genera esta respuesta?

**39.** Un servicio envía estos dos encabezados con el mismo cuerpo, `<b>Oferta</b>`:

```
Respuesta A   Content-Type: text/html; charset=UTF-8
Respuesta B   Content-Type: text/plain; charset=UTF-8
```

- a) ¿Qué ve el usuario en cada caso?
- b) ¿Qué indica `charset=UTF-8` y qué pasaría si fuera incorrecto?
- c) ¿Qué `Content-Type` pondrías si el cuerpo fuera `{"oferta": true}`?

**40.** Compara la ejecución de PHP y la de JavaScript en una página web.

- a) ¿Dónde y cuándo se ejecuta cada uno?
- b) ¿Cuál puede consultar directamente MariaDB? ¿Por qué?
- c) ¿Cuál usarías para avisar al momento de que falta un campo, y cuál para guardar el alta?

**41.** Una página de FitZone va bien en tu ordenador, pero al subirla a un servidor nuevo el navegador muestra o descarga el código PHP.

- a) ¿Qué está fallando?
- b) ¿Por qué es peligroso?
- c) ¿Qué comprobarías?

**42.** Una clínica quiere que sus pacientes consulten sus citas por Internet.

- a) ¿Por qué debe usar HTTPS y no HTTP?
- b) ¿Protege HTTPS de que un paciente cambie en la URL `cita.php?id=5` por `id=6`?
- c) ¿En qué capa resolverías ese problema?

**43.** Un compañero propone que el navegador se conecte directamente a la base de datos «para ir más rápido».

- a) Da dos motivos para rechazar la idea.
- b) ¿Qué capa se está saltando y qué hacía esa capa?
- c) Propón la arquitectura correcta.

**44.** Relaciona cada situación con un código de estado y justifícalo: (1) la página se muestra bien, (2) la URL está mal escrita, (3) un socio entra en la zona de administración, (4) el script tiene un error fatal.

- a) Asigna un código a cada una.
- b) ¿Cuáles son errores del cliente y cuál del servidor?
- c) ¿Cuál deberías revisar tú como programador en primer lugar?

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Una web de cine permite consultar las butacas libres de una sesión. Al pulsar «Comprar entrada», comprueba si la butaca sigue libre y registra la compra. Identifica los componentes de una arquitectura de tres capas y sitúa estas tareas en su capa: mostrar el plano de butacas, comprobar que la butaca está libre y guardar la compra. Justifica por qué la comprobación definitiva no debe depender solo del navegador.

**46.** **(Simulacro 1 · Pregunta 2)** Al solicitar dos recursos de una tienda, el navegador recibe estas respuestas:

```
Respuesta A
HTTP/1.1 200 OK
Content-Type: application/json; charset=UTF-8

{"producto": "Mochila", "stock": 4}

Respuesta B
HTTP/1.1 500 Internal Server Error
Content-Type: text/html; charset=UTF-8

<p>Ha ocurrido un error</p>
```

- a) ¿Qué indica el código de estado de cada respuesta?
- b) ¿Qué diferencia hay entre `Content-Type` y el cuerpo de la respuesta?
- c) ¿Qué comprobarías si recibes la respuesta B al pedir una página que ayer funcionaba?

**47.** **(Simulacro 2 · Pregunta 1)** Una web de restaurantes permite reservar mesa. El cliente elige día, hora y número de personas y pulsa «Confirmar». La aplicación comprueba que hay mesa y anota la reserva. Identifica las tres capas y sitúa: mostrar el calendario, aplicar la regla «máximo 8 personas por mesa» y registrar la reserva. Explica qué ocurriría si la regla de las 8 personas solo se comprobara con JavaScript.

**48.** **(Simulacro 2 · Pregunta 2)** Un usuario intenta abrir dos páginas de una intranet:

```
Respuesta A
HTTP/1.1 403 Forbidden
Content-Type: text/html; charset=UTF-8

<h1>Acceso denegado</h1>

Respuesta B
HTTP/1.1 404 Not Found
Content-Type: text/plain; charset=UTF-8

No existe la página
```

- a) ¿Qué indica cada código? ¿Significa alguno que el servidor está apagado?
- b) ¿Cómo muestra el navegador cada cuerpo?
- c) ¿Qué comprobarías en cada caso si el usuario debería poder entrar?

**49.** **(Simulacro 3 · Pregunta 1)** Una tienda permite aplicar un cupón de descuento antes de pagar. Al pulsar «Aplicar», la aplicación comprueba si el cupón es válido y recalcula el total. Sitúa en una arquitectura de tres capas: el campo para escribir el cupón, el cálculo del nuevo total y la consulta de los cupones existentes. Justifica por qué el total no debe llegar calculado desde el navegador.

**50.** **(Simulacro 3 · Pregunta 2)** Tras enviar un formulario se producen dos peticiones seguidas con estas respuestas:

```
Respuesta A
HTTP/1.1 302 Found
Location: /gracias.php

Respuesta B
HTTP/1.1 200 OK
Content-Type: text/html; charset=UTF-8

<p>Solicitud recibida</p>
```

- a) ¿Qué indica el código de cada respuesta?
- b) ¿Qué papel tiene `Location` y en qué se diferencia de un cuerpo?
- c) Explica qué revisarías si después de la respuesta A apareciera un 404.

**51.** **(Simulacro 4 · Pregunta 1)** Una plataforma de cursos permite descargar un certificado si el alumno ha aprobado. Al pulsar «Descargar», la aplicación comprueba la nota y genera el documento. Identifica las capas y sitúa: mostrar el botón, comprobar que la nota es 5 o más y leer la nota del alumno. Justifica si basta con ocultar el botón a los suspendidos.

**52.** **(Simulacro 4 · Pregunta 2)** Dos peticiones a la misma dirección, `informe.php`, dan respuestas distintas:

```
Respuesta A
HTTP/1.1 200 OK
Content-Type: text/html; charset=UTF-8

<h2>Informe anual</h2>

Respuesta B
HTTP/1.1 200 OK
Content-Type: text/plain; charset=UTF-8

<?php echo "<h2>Informe anual</h2>"; ?>
```

- a) ¿Qué indica el código de estado? ¿Garantiza que la página funciona bien?
- b) Explica qué verá el usuario en cada caso.
- c) ¿Qué ha fallado en B y qué comprobarías?
