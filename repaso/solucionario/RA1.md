# RA1 · Arquitecturas y tecnologías web — Solucionario

> Respuestas de [preguntas/RA1.md](../preguntas/RA1.md), con la misma numeración.

## A · Tipo test

**1.** ¿Dónde se ejecuta el código PHP de una página web?

✅ **c)** En el servidor, antes de enviar la respuesta

El servidor ejecuta PHP y envía solo el resultado (HTML, JSON…). El navegador no sabe interpretar PHP.

**2.** Si haces clic derecho → «Ver código fuente» en una página `.php`, ¿qué ves?

✅ **a)** El HTML que ha generado PHP

Al navegador solo le llega la salida del script. Por eso las contraseñas de la base de datos escritas en PHP no se ven desde fuera.

**3.** ¿Qué tecnología se ejecuta normalmente en el navegador?

✅ **b)** JavaScript

El navegador interpreta HTML, CSS y JavaScript. PHP, Apache y MariaDB trabajan en el servidor.

**4.** En una arquitectura de tres capas, ¿a qué capa pertenece la regla «un socio no puede reservar dos clases a la misma hora»?

✅ **c)** Negocio

Es una regla de la aplicación, así que va en la capa de negocio (PHP en el servidor).

**5.** ¿Qué diferencia hay entre HTTP y HTTPS?

✅ **c)** HTTPS es HTTP protegido con TLS: el intercambio viaja cifrado

Es el mismo protocolo sobre una conexión cifrada con TLS. Los dos funcionan sobre una red TCP/IP.

**6.** ¿Qué significa un código de estado que empieza por 5 (por ejemplo, 500)?

✅ **d)** Ha fallado algo en el servidor

2xx = éxito, 3xx = redirección, 4xx = error del cliente, 5xx = error del servidor.

**7.** ¿Qué código devuelve el servidor cuando el recurso pedido no existe?

✅ **a)** 404

404 Not Found. No quiere decir que el servidor esté apagado: ha respondido, y ha dicho que no lo encuentra.

**8.** ¿Para qué sirve el encabezado `Content-Type`?

✅ **d)** Para decir en qué formato está el cuerpo de la respuesta

Por ejemplo `text/html` o `application/json`. El resultado de la petición lo dice el código de estado; el tamaño, `Content-Length`.

**9.** En XAMPP, ¿qué hace Apache?

✅ **d)** Recibe las peticiones HTTP y devuelve las respuestas

Apache es el servidor web. Cuando le piden un `.php`, se lo pasa al intérprete de PHP y devuelve su resultado.

**10.** ¿Por qué no funciona abrir un archivo `.php` con doble clic (`file:///C:/…`)?

✅ **c)** Porque no pasa por el servidor web y nadie ejecuta el PHP

Hay que pedirlo por `http://localhost/…` para que Apache lo entregue a PHP.

**11.** ¿Cuál de estos es un servidor web alternativo a Apache?

✅ **a)** Nginx

Nginx es otro servidor web. MariaDB es un gestor de bases de datos, jQuery una librería JavaScript y PDO una forma de acceder a datos desde PHP.

**12.** ¿Qué es PHP-FPM?

✅ **a)** Un gestor de procesos que ejecuta PHP para el servidor web

El servidor web le pasa los scripts y PHP-FPM mantiene procesos de PHP preparados para atenderlos.

**13.** ¿Qué hace la tecnología CGI?

✅ **d)** Permite que el servidor web ejecute un programa externo y devuelva su salida

En el CGI clásico se lanza un proceso por petición, y por eso es más lento que otras alternativas como PHP-FPM.

**14.** ¿Qué pareja lenguaje/entorno de servidor es correcta?

✅ **b)** Java con JSP y Servlets

JSP/Servlets son la tecnología de servidor de Java. ASP.NET es la de Microsoft, habitualmente con C#.

## B · Preguntas cortas

**15.** Explica en orden los pasos desde que escribes una URL `.php` en el navegador hasta que ves la página.

1. El navegador envía una **petición HTTP** al servidor.
2. El **servidor web** (Apache) la recibe y ve que el archivo es `.php`.
3. Se lo pasa a **PHP**, que ejecuta el código y, si hace falta, consulta la **base de datos**.
4. PHP genera la salida (normalmente HTML) y Apache la devuelve como **respuesta HTTP**.
5. El navegador interpreta el HTML, CSS y JavaScript y pinta la página.

**16.** ¿Qué diferencia hay entre una página estática y una dinámica?

La **estática** es un archivo ya escrito que se envía tal cual a todos. La **dinámica** la genera el servidor en cada petición, así que puede cambiar según el usuario, la hora o los datos guardados.

**17.** Nombra las tres capas de una aplicación web y pon una tecnología de cada una.

- **Presentación:** HTML, CSS y JavaScript.
- **Negocio:** PHP (o Java, C#…).
- **Datos:** MariaDB/MySQL con SQL, archivos o servicios externos.

**18.** ¿Qué ventaja tiene separar una aplicación en capas?

Cada capa tiene una sola responsabilidad: puedes cambiar el diseño sin tocar las reglas, o la base de datos sin tocar el HTML. Es más fácil de mantener, probar y repartir entre varias personas.

**19.** ¿Por qué no se pueden dejar secretos (contraseñas, claves de API) en JavaScript?

Porque el código JavaScript se descarga en el navegador y cualquier usuario puede leerlo y modificarlo. Los secretos deben quedarse en el servidor.

**20.** ¿Qué partes tiene una respuesta HTTP?

- **Línea de estado:** versión y código, por ejemplo `HTTP/1.1 200 OK`.
- **Encabezados:** información sobre la respuesta, por ejemplo `Content-Type`.
- Una línea en blanco.
- **Cuerpo:** el contenido, por ejemplo el HTML.

**21.** ¿Qué significan los códigos 200, 302, 403, 404 y 500?

- **200:** todo correcto.
- **302:** redirección, ve a otra URL.
- **403:** el servidor te entiende, pero no tienes permiso.
- **404:** el recurso no existe.
- **500:** ha fallado algo dentro del servidor.

**22.** ¿Qué es un servidor de bases de datos y en qué se diferencia de un servidor web?

El **servidor web** (Apache) atiende peticiones HTTP y devuelve páginas. El **servidor de bases de datos** (MariaDB) guarda los datos y responde a consultas SQL. El navegador habla con el primero; PHP habla con el segundo.

**23.** ¿Se puede desactivar una validación hecha con HTML o JavaScript? ¿Qué consecuencia tiene?

Sí: basta con las herramientas del navegador o con enviar la petición desde otro programa. Por eso la validación del cliente solo ayuda al usuario, y el **servidor siempre tiene que validar otra vez**.

**24.** ¿Qué contiene XAMPP y para qué se usa cada parte en este módulo?

**Apache** (servidor web), **MariaDB** (base de datos), **PHP** (lenguaje de servidor) y **Perl**. También incluye phpMyAdmin para manejar la base de datos desde el navegador. En el módulo usamos los tres primeros.

## C · Leer y corregir código

**25.** ¿Qué **recibe el navegador** cuando se ejecuta este archivo?

**Se envía al navegador:**

```
<!-- comentario de HTML -->
<p>Hola, Ana</p>
```

El comentario de PHP desaparece, porque lo procesa el servidor. El de HTML **sí llega** al navegador: no se ve en la página, pero sí en «Ver código fuente».

**26.** ¿Qué envía este script al navegador y en qué formato?

**Se envía al navegador:**

```
{"gimnasio":"FitZone","abierto":true,"aforo":50}
```

Es un texto **JSON**, no HTML. `header()` avisa al cliente del formato y `json_encode()` convierte el array de PHP en una cadena JSON.

**27.** Observa esta respuesta. ¿Qué es cada línea?

- Línea 1: **estado**. La petición ha ido bien.
- Línea 2: **encabezado**. El cuerpo es JSON.
- Línea en blanco: separa los encabezados del cuerpo.
- Última línea: **cuerpo**, los datos.

**28.** En este archivo, ¿qué parte se ejecuta en el servidor y cuál en el navegador?

En el **servidor**: `$plazas = 3` y `<?= $plazas ?>`. En el **navegador**: el HTML ya generado y el `alert()`, que es JavaScript y solo se ejecuta al hacer clic.

**29.** Un compañero abre `file:///C:/xampp/htdocs/hola.php` y no ve el resultado de su `echo`. ¿Cuál es el fallo y cómo se arregla?

Está abriendo el archivo directamente, sin servidor, y nadie ejecuta el PHP. Tiene que arrancar Apache y abrir `http://localhost/hola.php`.

**30.** ¿Por qué esto no puede funcionar?

El programador cree que PHP se ejecuta al hacer clic. PHP ya terminó en el servidor **antes** de enviar la página, así que al navegador le llega un `alert(1)` fijo. Siempre mostrará 1. Para contar clics hay que usar una variable de JavaScript.

**31.** Clasifica en presentación, negocio o datos: (1) un `<form>` de alta, (2) `INSERT INTO socios …`, (3) calcular si un socio es joven o senior, (4) una hoja CSS, (5) comprobar que el socio está al corriente de pago.

- **Presentación:** 1 y 4.
- **Negocio:** 3 y 5.
- **Datos:** 2.

**32.** ¿Qué fallo de seguridad hay aquí?

La clave está en el código que recibe el navegador: cualquiera puede leerla. Además, se puede escribir `panel.php` directamente y saltarse la pregunta. La comprobación debe hacerse en el servidor, y `panel.php` debe verificar la sesión.

## D · Preguntas tipo examen (5 puntos)

**33.** En la web de FitZone, un socio elige una clase y pulsa «Reservar». La aplicación comprueba que queda sitio y apunta la reserva.

- a) Mostrar las clases: **presentación**. Comprobar el sitio: **negocio**. Guardar la reserva: **datos**.
- b) Porque el usuario puede modificar el código y los datos que se envían desde su navegador. Además, la información que ve puede estar anticuada.
- c) Los dos pueden ver «queda 1 plaza» y reservar, y quedaría una reserva de más. El servidor debe comprobar y descontar la plaza en una misma operación segura, por ejemplo con una transacción y una condición `WHERE plazas > 0`.

**34.** Al pedir dos páginas recibes estas respuestas:

- a) **403:** el servidor ha entendido la petición, pero no hay permiso. **500:** ha fallado algo en el servidor.
- b) En A, `text/html`: interpreta `<p>` como un párrafo. En B, `text/plain`: muestra el texto tal cual, sin buscar etiquetas.
- c) El registro de errores de Apache/PHP, los errores de sintaxis del script, la conexión a la base de datos y los últimos cambios hechos. No es un problema de la URL: eso sería un 404.

**35.** Una empresa duda entre una web solo con HTML y CSS y una con PHP y base de datos para su catálogo de 2.000 productos, que cambia cada día.

- a) PHP con base de datos: los productos se guardan una vez y una sola página los muestra todos. Con HTML habría que editar páginas a mano cada día.
- b) Un servidor web (Apache o Nginx), el intérprete de PHP y un gestor de bases de datos (MariaDB).
- c) En los dos casos recibe **HTML**. La diferencia es que en el primero ya estaba escrito y en el segundo se genera en cada petición.

**36.** Explica qué tareas son del cliente y cuáles del servidor en un inicio de sesión, y razona cuáles no se pueden dejar solo en el cliente.

**Cliente:** mostrar el formulario, avisar si un campo está vacío y enviar los datos (por HTTPS).

**Servidor:** buscar el usuario, comprobar la contraseña con su hash, crear la sesión y decidir a qué páginas puede entrar.

La comprobación de identidad y los permisos no pueden quedarse en el cliente, porque el usuario controla su navegador y podría saltárselos.

**37.** Una biblioteca tiene una web para renovar préstamos. El usuario pulsa «Renovar» y ve la nueva fecha de devolución.

- a) El navegador envía una petición HTTP → Apache la recibe y se la pasa a PHP → PHP comprueba la sesión y las reglas, y consulta y actualiza la base de datos → genera el HTML con la fecha → Apache lo devuelve → el navegador lo pinta.
- b) En la capa de **negocio**, en el servidor.
- c) **HTML**. El PHP se ejecuta en el servidor y el SQL viaja solo entre PHP y la base de datos.

**38.** Al enviar un formulario de acceso, el servidor responde:

- a) Es una **redirección**: el recurso está en otra URL.
- b) Lee `Location` y pide `panel.php` él solo. Hay **dos** peticiones: el envío del formulario y la de `panel.php`.
- c) `header("Location: panel.php");`, seguida de `exit;`.

**39.** Un servicio envía estos dos encabezados con el mismo cuerpo, `<b>Oferta</b>`:

- a) En A, **Oferta** en negrita. En B, el texto `<b>Oferta</b>` tal cual.
- b) La codificación de los caracteres. Si no coincide con la real, las tildes y las eñes salen como símbolos raros.
- c) `application/json`.

**40.** Compara la ejecución de PHP y la de JavaScript en una página web.

- a) PHP, en el servidor, **antes** de enviar la página. JavaScript, en el navegador, **después** de recibirla.
- b) PHP, porque está en el servidor y tiene las credenciales. JavaScript tiene que pedírselo a un servicio del servidor.
- c) JavaScript para el aviso inmediato; PHP para validar de nuevo y guardar.

**41.** Una página de FitZone va bien en tu ordenador, pero al subirla a un servidor nuevo el navegador muestra o descarga el código PHP.

- a) El servidor web entrega el archivo sin pasarlo por PHP: no está instalado o no está bien configurado.
- b) Porque se ve el código fuente, que puede incluir contraseñas o rutas internas.
- c) Que PHP (por ejemplo, PHP-FPM) esté instalado y en marcha, que el servidor web esté configurado para enviarle los `.php` y que el archivo tenga esa extensión.

**42.** Una clínica quiere que sus pacientes consulten sus citas por Internet.

- a) Porque HTTPS cifra el intercambio con TLS: nadie en la red puede leer ni cambiar los datos médicos o la contraseña.
- b) No. HTTPS protege el **camino**, no los permisos. El paciente hace una petición válida.
- c) En **negocio**: el servidor comprueba que la cita 6 pertenece al usuario de la sesión y, si no, responde 403 o 404.

**43.** Un compañero propone que el navegador se conecte directamente a la base de datos «para ir más rápido».

- a) Las credenciales quedarían a la vista de todos, y cualquiera podría leer, cambiar o borrar datos sin control.
- b) La de **negocio**, que valida los datos, comprueba los permisos y aplica las reglas.
- c) Navegador → servidor web con PHP → base de datos. Solo PHP conoce las credenciales.

**44.** Relaciona cada situación con un código de estado y justifícalo: (1) la página se muestra bien, (2) la URL está mal escrita, (3) un socio entra en la zona de administración, (4) el script tiene un error fatal.

- a) (1) **200**, (2) **404**, (3) **403**, (4) **500**.
- b) 404 y 403 son del cliente (4xx). El 500 es del servidor (5xx).
- c) El 500: es un fallo de tu código o de la configuración. Se mira en el registro de errores.

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Una web de cine permite consultar las butacas libres de una sesión. Al pulsar «Comprar entrada», comprueba si la butaca sigue libre y registra la compra. Identifica los componentes de una arquitectura de tres capas y sitúa estas tareas en su capa: mostrar el plano de butacas, comprobar que la butaca está libre y guardar la compra. Justifica por qué la comprobación definitiva no debe depender solo del navegador.

**Capa de presentación:** muestra el plano de butacas, el botón y los mensajes. El navegador interpreta HTML y CSS, y JavaScript puede mejorar la interacción.

**Capa de negocio:** el servidor (PHP) recibe la solicitud, valida los datos y comprueba que la butaca siga libre. Decide si se puede hacer la compra.

**Capa de datos:** la base de datos guarda la compra y aplica restricciones, por ejemplo que no se repita la misma butaca en la misma sesión.

La comprobación definitiva se hace en el servidor porque el usuario puede modificar lo que se envía desde su navegador. Además, otra persona puede comprar la butaca mientras él mira el plano: la información del navegador ya no sería actual.

**Idea clave:** el navegador muestra y ayuda; el servidor decide.

**46.** **(Simulacro 1 · Pregunta 2)** Al solicitar dos recursos de una tienda, el navegador recibe estas respuestas:

- a) `200 OK` indica que la petición se ha procesado correctamente. `500 Internal Server Error` indica que el servidor ha recibido la petición, pero ha fallado al procesarla. No es culpa de la URL ni del usuario.
- b) `Content-Type` es un encabezado que **describe** el contenido: su formato y su codificación. El cuerpo es el **contenido** enviado. En A, el cuerpo es JSON, pensado para que lo lea un programa; en B, HTML que el navegador interpreta como un párrafo.
- c) El registro de errores de PHP y Apache, los últimos cambios en el código, la sintaxis del script, la conexión con la base de datos y que los archivos incluidos existan.

**Idea clave:** el código de estado dice **cómo ha ido** la petición; `Content-Type` dice **cómo leer** el cuerpo.

**47.** **(Simulacro 2 · Pregunta 1)** Una web de restaurantes permite reservar mesa. El cliente elige día, hora y número de personas y pulsa «Confirmar». La aplicación comprueba que hay mesa y anota la reserva. Identifica las tres capas y sitúa: mostrar el calendario, aplicar la regla «máximo 8 personas por mesa» y registrar la reserva. Explica qué ocurriría si la regla de las 8 personas solo se comprobara con JavaScript.

**Presentación:** muestra el calendario y el formulario, y presenta el resultado. Se ejecuta en el navegador.

**Negocio:** aplica la regla del máximo de 8 personas y comprueba si queda mesa. Se ejecuta en el servidor con PHP.

**Datos:** registra la reserva en la base de datos y permite consultarla después.

Si la regla solo estuviera en JavaScript, bastaría con desactivarlo, modificar el código con las herramientas del navegador o enviar la petición desde otro programa para reservar una mesa para 50. El servidor aceptaría un dato incorrecto. La validación con JavaScript es útil para avisar rápido, pero el servidor tiene que **repetirla**.

**Idea clave:** toda regla importante se comprueba en la capa de negocio, aunque también esté en el cliente.

**48.** **(Simulacro 2 · Pregunta 2)** Un usuario intenta abrir dos páginas de una intranet:

- a) `403 Forbidden`: el servidor entiende la petición, pero no autoriza el acceso. `404 Not Found`: no encuentra el recurso. Ninguno significa que esté apagado: si lo estuviera, no habría respuesta.
- b) En A, `text/html` hace que `<h1>` se interprete como un título. En B, `text/plain` hace que se vea el texto sin buscar etiquetas.
- c) En A: la sesión, el rol del usuario y los permisos de la carpeta. En B: la URL, el nombre del archivo, la ruta base y el enrutamiento de la aplicación.

**Idea clave:** los códigos 4xx apuntan a la petición (dirección o permisos) y los 5xx al servidor.

**49.** **(Simulacro 3 · Pregunta 1)** Una tienda permite aplicar un cupón de descuento antes de pagar. Al pulsar «Aplicar», la aplicación comprueba si el cupón es válido y recalcula el total. Sitúa en una arquitectura de tres capas: el campo para escribir el cupón, el cálculo del nuevo total y la consulta de los cupones existentes. Justifica por qué el total no debe llegar calculado desde el navegador.

**Presentación:** el campo del cupón, el botón y el total que se muestra.

**Negocio:** comprobar que el cupón es válido (existe, no ha caducado, no se ha usado) y calcular el nuevo total.

**Datos:** la tabla de cupones y la consulta que los recupera.

El total no puede llegar calculado porque todo lo que envía el navegador se puede modificar: un usuario podría enviar un total de 1 €. El servidor debe recibir solo los productos, las cantidades y el código del cupón, buscar los precios en la base de datos y hacer el cálculo él mismo.

**Idea clave:** del navegador se reciben **peticiones**, no resultados en los que confiar.

**50.** **(Simulacro 3 · Pregunta 2)** Tras enviar un formulario se producen dos peticiones seguidas con estas respuestas:

- a) `302 Found` es una redirección: el servidor pide al navegador que vaya a otra dirección. `200 OK` indica que esa segunda petición se ha procesado bien.
- b) `Location` es un **encabezado** con la URL a la que hay que ir. No es contenido para mostrar. El navegador la lee y hace la segunda petición automáticamente. El cuerpo, en cambio, es lo que se enseña: `<p>Solicitud recibida</p>`.
- c) Que la ruta de `Location` esté bien escrita y que `gracias.php` exista. La barra inicial indica la raíz del servidor, así que, si el proyecto está en una subcarpeta, la ruta puede ser incorrecta.

**Idea clave:** una redirección son **dos** peticiones; el fallo puede estar en cualquiera de ellas.

**51.** **(Simulacro 4 · Pregunta 1)** Una plataforma de cursos permite descargar un certificado si el alumno ha aprobado. Al pulsar «Descargar», la aplicación comprueba la nota y genera el documento. Identifica las capas y sitúa: mostrar el botón, comprobar que la nota es 5 o más y leer la nota del alumno. Justifica si basta con ocultar el botón a los suspendidos.

**Presentación:** muestra el botón y el resultado de la descarga.

**Negocio:** aplica la regla (nota mayor o igual que 5), comprueba que el alumno es quien dice ser y decide si se genera el certificado.

**Datos:** guarda las notas y las devuelve cuando se consultan.

No basta con ocultar el botón. Es un cambio en la presentación, y el alumno puede escribir la dirección de descarga o repetir la petición de un compañero. El servidor debe comprobar **en cada petición** la sesión y la nota, y responder 403 si no se cumplen.

**Idea clave:** esconder un botón no es una medida de seguridad.

**52.** **(Simulacro 4 · Pregunta 2)** Dos peticiones a la misma dirección, `informe.php`, dan respuestas distintas:

- a) En los dos casos la petición se ha atendido. No garantiza que el contenido sea el esperado: en B el código es 200 y el resultado es incorrecto.
- b) En A, el título «Informe anual». En B, el **código fuente** PHP como texto.
- c) El servidor ha entregado el archivo sin ejecutarlo. Hay que comprobar que PHP esté instalado y activo, y que el servidor web esté configurado para pasarle los archivos `.php`. Es grave, porque se podrían ver contraseñas.

**Idea clave:** el navegador debe recibir siempre el **resultado** de PHP, nunca su código.
