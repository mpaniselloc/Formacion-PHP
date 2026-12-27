# RA7 · Servicios web reutilizables — Solucionario

> Respuestas de [preguntas/RA7.md](../preguntas/RA7.md), con la misma numeración.

## A · Tipo test

**1.** ¿Qué es un servicio web?

✅ **a)** Una aplicación que ofrece operaciones o datos a otras aplicaciones por la red

Lo consume un programa (web, móvil u otro sistema), no una persona directamente.

**2.** ¿Qué es REST?

✅ **a)** Un estilo de arquitectura que usa recursos, URI y métodos HTTP

SOAP sí es un protocolo, con mensajes XML. JSON es un formato.

**3.** ¿Qué método HTTP se usa para crear un recurso en REST?

✅ **c)** `POST`

Lo habitual es `POST /reservas`, con respuesta 201.

**4.** ¿Qué diferencia hay entre `PUT` y `PATCH`?

✅ **d)** `PUT` reemplaza el recurso entero; `PATCH` cambia solo una parte

Para cambiar solo la hora de una reserva se usa `PATCH`.

**5.** ¿Qué código devuelve una creación correcta?

✅ **c)** 201

201 Created. Puede incluir `Location` con la URI del recurso nuevo.

**6.** ¿Qué significa un 204?

✅ **c)** Todo correcto, sin contenido en la respuesta

Es habitual después de un `DELETE`.

**7.** ¿Cuál es la diferencia entre 401 y 403?

✅ **d)** 401: no estás autenticado; 403: lo estás, pero no tienes permiso

401 = «¿quién eres?». 403 = «sé quién eres, pero no puedes».

**8.** ¿Qué hace `json_encode()`?

✅ **c)** Convierte datos de PHP en un texto JSON

Para el camino contrario está `json_decode()`.

**9.** ¿Qué devuelve `json_decode($json, true)`?

✅ **a)** Un array asociativo

Sin el `true`, los objetos JSON se convierten en objetos de PHP y se leen con `->`.

**10.** ¿Cuál de estos JSON es válido?

✅ **a)** `{"sala": "Aula 2", "libre": true}`

Las claves y los textos van entre comillas **dobles**, y no puede haber una coma al final.

**11.** ¿Qué describe un documento WSDL?

✅ **c)** Las operaciones, los mensajes, los tipos y la dirección de un servicio SOAP

Es el **contrato** del servicio, escrito en XML.

**12.** ¿Qué etiqueta envuelve todo un mensaje SOAP?

✅ **c)** `Envelope`

`Envelope` (sobre) contiene un `Header` opcional y un `Body` obligatorio con la operación.

**13.** ¿Qué clase de PHP usa un cliente para llamar a un servicio SOAP?

✅ **d)** `SoapClient`

`SoapServer` publica las operaciones; `SoapClient` las llama como si fueran métodos propios.

**14.** ¿Qué quiere decir que REST es «sin estado»?

✅ **a)** Que cada petición lleva todo lo necesario y el servidor no guarda sesión entre ellas

La base de datos sí conserva los datos; lo que no se guarda es la conversación con el cliente.

## B · Preguntas cortas

**15.** Compara REST y SOAP en cuatro puntos.

- **Qué son:** REST, un estilo de arquitectura; SOAP, un protocolo.
- **Formato:** REST suele usar JSON; SOAP siempre XML.
- **Cómo se pide:** REST con métodos HTTP sobre una URI; SOAP llamando a operaciones.
- **Contrato:** SOAP lo describe en un WSDL; en REST suele ser la documentación de la API.

**16.** ¿Qué es una API?

El conjunto de reglas que dice **cómo puede comunicarse** un programa con otro: qué se puede pedir, con qué datos y qué se recibe. Una API REST lo hace mediante HTTP.

**17.** ¿Qué es SOA?

Arquitectura orientada a servicios: organizar un sistema como un conjunto de **servicios reutilizables** e independientes que se comunican entre sí. REST y SOAP son dos formas de hacerlo.

**18.** Escribe los métodos y URI de una API de socios: listar, ver el 7, crear, cambiar solo la edad del 7 y borrar el 7.

- Listar: `GET /socios`
- Ver el 7: `GET /socios/7`
- Crear: `POST /socios`
- Cambiar la edad: `PATCH /socios/7`
- Borrar: `DELETE /socios/7`

En la URI va el **recurso** (un nombre), no la acción: no se escribe `/borrarSocio`.

**19.** ¿Qué indican los códigos 400, 401, 403, 404, 422 y 500?

- **400:** petición mal hecha o con datos no válidos.
- **401:** falta autenticarse.
- **403:** sin permiso.
- **404:** no existe.
- **422:** se entiende la petición, pero los datos no cumplen las reglas.
- **500:** fallo interno del servidor.

**20.** ¿Para qué sirve `JSON_THROW_ON_ERROR`?

Hace que `json_encode`/`json_decode` lancen una `JsonException` si hay un error. Sin ella, `json_decode` devuelve `null` en silencio, y puedes confundirlo con un dato vacío.

**21.** ¿Qué partes tiene un mensaje SOAP?

- `Envelope`: el sobre que lo contiene todo.
- `Header`: opcional, con datos extra como la autenticación.
- `Body`: la operación con sus parámetros, o la respuesta.
- `Fault`: dentro del `Body`, si ha habido un error.

**22.** ¿Qué diferencia hay entre `location` y `uri` al crear un `SoapClient` sin WSDL?

`location` es la **URL real** del script del servidor. `uri` es el **espacio de nombres** que identifica el servicio, y debe coincidir con el del servidor. No tiene por qué ser una dirección que se pueda abrir.

**23.** ¿Qué es `SoapFault`?

La excepción que recibe el cliente cuando falla una llamada SOAP: servicio caído, operación inexistente o error devuelto por el servidor. Se captura con `try … catch (SoapFault $e)`.

**24.** ¿Qué es la idempotencia? ¿Qué métodos la cumplen?

Que repetir la misma petición deja el servidor **igual** que hacerla una vez. La cumplen `GET`, `PUT` y `DELETE`. `POST` no: si lo repites, puede crear dos recursos.

## C · Leer y corregir código

**25.** ¿Qué se muestra?

**Se envía al navegador:**

```
Aula 2 pizarra 2 bool(false)
```

Con `true` se obtiene un array asociativo. `material` es un array dentro de otro, y su índice 1 es el segundo elemento. El `false` de JSON pasa a ser el `false` de PHP.

**26.** ¿Qué se muestra?

**Se envía al navegador:**

```
["a","b"] {"nombre":"Ana","edad":18} {"ciudad":"Gav\u00e0"} {"ciudad":"Gavà"}
```

Un array indexado da un **array** JSON `[]` y uno asociativo da un **objeto** `{}`. Por defecto las tildes se escriben como `\u00e0`: es válido y se lee igual, pero con `JSON_UNESCAPED_UNICODE` queda legible.

**27.** ¿Qué se muestra?

**Se envía al navegador:**

```
NULL
JSON no válido
```

El JSON usa comillas simples, así que no es válido. La primera vez devuelve `null` sin avisar; con `JSON_THROW_ON_ERROR` salta la excepción y podemos tratarla.

**28.** ¿Qué código y qué cuerpo devuelve este servicio al pedir `?id=9`? ¿Y sin `id`?

- `?id=9`: **404** y `{"error":"Socio no encontrado"}`.
- Sin `id`: **400** y el error «Falta un id válido» (la `á` saldrá como `\u00e1`).
- Con `?id=1`: **200**, el código por defecto, y `{"id":1,"nombre":"Ana"}`.

**29.** ¿Cómo sabe este script qué operación le piden? Completa la idea para crear.

Por el **método HTTP**, que está en `$_SERVER["REQUEST_METHOD"]`. Para crear hay que leer el cuerpo JSON, porque no llega en `$_POST`:

```php
$datos = json_decode(file_get_contents("php://input"), true);
// validar $datos, guardar…
http_response_code(201);
echo json_encode(["id" => $nuevoId]);
```

405 significa «método no permitido».

**30.** En este mensaje, ¿cuál es la operación, qué dato se envía y a qué espacio de nombres pertenece?

- Operación: `consultarCuota`.
- Dato: `nick`, con valor `ana18`.
- Espacio de nombres: `urn:fitzone`, con el prefijo `gym`.

`soap:Envelope` delimita el mensaje y `soap:Body` contiene la operación.

**31.** ¿Qué mostrará el cliente? ¿Qué pasa si el servidor está apagado?

Muestra **120** (4 × 30). La función se ejecuta en el **servidor**, aunque se llame como si fuera un método del cliente. Si el servidor está apagado, salta `SoapFault` y se ve «Servicio no disponible».

**32.** ¿Qué está mal en esta API?

Responde con código **200** aunque no exista: el cliente creerá que ha ido bien. Falta `http_response_code(404)`. También falta el encabezado `Content-Type: application/json` y validar el `id`.

## D · Preguntas tipo examen (5 puntos)

**33.** Una API REST de reservas recibe tres peticiones: pedir la reserva 99, que no existe; crear una reserva sin indicar la sala; y crear una reserva correcta.

- a) **404** (no existe), **400** o **422** (datos no válidos) y **201** (creada, con `Location: /reservas/100`).
- b) Por el código: 2xx es éxito, 4xx es error del cliente y 5xx del servidor. No debe fiarse solo del texto.
- c) Clara y sin detalles internos:

```
HTTP/1.1 400 Bad Request
Content-Type: application/json

{"error": "Datos no válidos", "campo": "sala"}
```

**34.** Un proveedor te da el WSDL de un servicio SOAP de envíos.

- a) Las operaciones, sus parámetros y tipos, qué devuelven y la dirección del servicio.
- b) Puede fallar la llamada con un `SoapFault`, o convertirse el valor y dar un resultado incorrecto.
- c) Porque los clientes están hechos según ese contrato. Si cambian nombres, tipos o espacios de nombres, dejan de funcionar. Lo correcto es publicar una versión nueva.

**35.** FitZone quiere que su web, una app móvil y una empresa externa consulten las clases disponibles.

- a) El servicio valida, aplica las reglas y da solo lo necesario. Con acceso directo podrían ver o romper cualquier tabla, y un cambio en ella afectaría a todos.
- b) REST con JSON: es sencillo, ligero y fácil de usar desde JavaScript y móvil. SOAP encajaría si la empresa exigiera un contrato formal con WSDL.
- c) Con HTTPS, autenticación (por ejemplo, un token) → 401 si falta, comprobación de permisos → 403, y validación de los datos.

**36.** Analiza este código, que consume una API:

- a) «Completo»: la cadena `"0"` cuenta como falsa.
- b) Es `string`. Lo normal sería un número (`"plazas": 0`), y así debería decirlo el contrato.
- c) Que el código HTTP sea 2xx, que el JSON sea válido, que exista `plazas` y que sea un entero igual o mayor que 0. Después, comparar claramente: `(int) $d["plazas"] > 0`.

**37.** Un servicio REST gestiona las clases de un gimnasio. Indica para cada operación el método, la URI y el código habitual si va bien:

- a) `GET /clases` y `GET /clases/4`, las dos con **200**.
- b) `POST /clases` con **201**, y `PATCH /clases/4` con **200** o **204**.
- c) `DELETE /clases/4` con **204**. Si se pide otra vez con GET, **404**.

**38.** Un cliente recibe esta respuesta al crear una reserva:

- a) La reserva se ha creado; su dirección es `/reservas/58`; el cuerpo es JSON.
- b) Con `GET /reservas/58`.
- c) El booleano `false`, no el texto `"false"`.

**39.** Se recibe este mensaje de un servicio SOAP:

- a) Es un error: el `Body` contiene un `Fault`.
- b) El **cliente**: ha enviado un dato incorrecto. `soap:Server` indicaría un problema del servidor.
- c) `SoapClient` lanza una excepción `SoapFault`, que se captura con `try … catch`. El texto está en `$e->getMessage()`.

**40.** Analiza este servicio:

**Se envía al navegador:**

```
{"1":{"id":2,"nombre":"Remo","plazas":4}}
[{"id":2,"nombre":"Remo","plazas":4}]
```

- a) Se queda con las clases que cumplen la condición y **conserva sus índices**.
- b) En la primera el índice empieza en 1, así que se genera un **objeto** `{}`. `array_values` vuelve a numerar desde 0 y se genera una **lista** `[]`.
- c) El cliente espera siempre una lista. Si unas veces recibe un objeto, su código fallará.

**41.** Una API devuelve siempre código 200, incluso cuando hay un error, y añade un campo `"ok": false`.

- a) Los programas miran el código HTTP: creerán que todo ha ido bien. Hay que leer la documentación para saber que existe ese campo.
- b) **401**, **403** y **500**.
- c) Detalles internos: consultas SQL, rutas de archivos, usuarios o contraseñas.

**42.** Este script recibe los datos para crear un socio en formato JSON:

- a) Porque `$_POST` solo se rellena con formularios. Un cuerpo JSON se lee de `php://input`.
- b) Con Eva, **201** y `{"id":10,"nombre":"Eva"}`. Con `hola`, `json_decode` da `null`, así que **400**.
- c) `header("Content-Type: application/json");`, antes de escribir nada.

**43.** Una empresa ofrece el mismo servicio de dos formas: REST con JSON y SOAP con WSDL.

- a) REST: los mensajes JSON pesan menos y son fáciles de usar desde cualquier lenguaje.
- b) Cuando se necesita un contrato formal y estricto, por ejemplo con un banco o una administración que ya trabaja con SOAP.
- c) Los dos permiten que aplicaciones distintas se comuniquen por la red, normalmente por HTTP, sin conocer cómo está hecha la otra.

**44.** Un cliente SOAP da siempre el error «Servicio no disponible»:

- a) El servidor está apagado; la URL de `location` es incorrecta; la función no se ha publicado con `addFunction()` o se llama de otra forma; el `uri` no coincide con el del servidor. También puede faltar la extensión SOAP en el servidor.
- b) Guardando el detalle con `error_log($e->getMessage())`.
- c) El cliente conocería la dirección, las operaciones y los tipos, y podrías verlos con `$c->__getFunctions()`.

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Un servicio REST de una biblioteca debe comunicar el resultado de tres peticiones: consultar un libro que no existe, crear un libro sin título y crear un libro correctamente.

- a) Los códigos adecuados son:

- **404 Not Found:** el libro que se quiere consultar no existe.
- **400 Bad Request:** faltan datos obligatorios. También se puede usar **422** si se distinguen los errores de validación.
- **201 Created:** el libro se ha creado. Puede incluir `Location` con su dirección.

- b) Por el código HTTP: 2xx indica éxito, 4xx un error del cliente y 5xx un error del servidor. El cuerpo puede detallar qué ha fallado, sin mostrar información interna:

```
HTTP/1.1 400 Bad Request
Content-Type: application/json

{"error": "Datos no válidos", "campo": "titulo"}
```

**Idea clave:** en REST, el resultado se comunica con el código HTTP; el cuerpo lo amplía.

**46.** **(Simulacro 1 · Pregunta 2)** El equipo de una agencia de viajes recibe el WSDL de un servicio SOAP y este ejemplo de petición:

- a) Las operaciones disponibles, los mensajes de entrada y salida, los parámetros con sus tipos y la dirección del servicio.
- b) La operación es `consultarVuelo`, con el prefijo `vue`, asociado al espacio de nombres `urn:vuelos`. El dato es `codigo`, con valor `IB-204`. `soap:Envelope` delimita el mensaje completo y `soap:Body` contiene la operación.
- c) Para que el servidor entienda la operación y sus datos, y el cliente la respuesta. Si no coinciden los nombres, los tipos o los espacios de nombres, la comunicación puede fallar o devolver un `SOAP Fault`.

**Idea clave:** el WSDL es el **contrato**: describe qué se puede pedir y cómo.

**47.** **(Simulacro 2 · Pregunta 1)** Un servicio REST de un centro médico recibe tres peticiones: consultar una cita sin haberse identificado, consultar la cita de otro paciente y borrar una cita propia correctamente.

- a) Los códigos adecuados son:

- **401 Unauthorized:** no se han enviado credenciales válidas, así que no se sabe quién es.
- **403 Forbidden:** está identificado, pero no tiene permiso para esa cita. Algunos servicios responden 404 para no revelar que existe.
- **204 No Content:** se ha borrado y no hay nada que devolver.

- b) Con 401, pedir al usuario que inicie sesión. Con 403, informar de que no tiene acceso: repetir la petición no servirá. Con 204, quitar la cita de la pantalla, sin intentar leer un cuerpo JSON, porque está vacío.

**Idea clave:** 401 es «no sé quién eres»; 403, «sé quién eres, pero no puedes».

**48.** **(Simulacro 2 · Pregunta 2)** Una empresa de mensajería facilita el WSDL y este ejemplo de **respuesta**:

- a) El WSDL define los **tipos** de los mensajes de entrada y de salida. Ahí consta que `dias` es, por ejemplo, un `xsd:int`.
- b) Responde a la operación `estadoEnvio` (por convenio, la respuesta añade `Response`), del espacio de nombres `urn:envios`. Devuelve `estado` = «En reparto» y `dias` = 1. `soap:Envelope` envuelve el mensaje y `soap:Body` lleva la respuesta.
- c) Se rompe el contrato: los clientes seguirán buscando `estado` y no lo encontrarán. Lo correcto es avisar y publicar una versión nueva, manteniendo la anterior un tiempo.

**Idea clave:** cambiar un contrato afecta a todos los que lo usan.

**49.** **(Simulacro 3 · Pregunta 1)** Un servicio REST de una tienda recibe tres peticiones: obtener la lista de productos, modificar solo el precio de un producto y pedir algo cuando la base de datos está caída.

- a) Los métodos y códigos adecuados son:

- **Lista:** `GET /productos` y **200 OK**, con los productos en el cuerpo. Si no hay ninguno, también 200, con una lista vacía.
- **Modificar el precio:** `PATCH /productos/8`, porque solo cambia una parte. **200** si devuelve el producto actualizado o **204** si no devuelve nada.
- **Base de datos caída:** **500 Internal Server Error**, o **503** si es un problema temporal. No es culpa del cliente.

- b) Debe incluir un mensaje claro, como `{"error": "Servicio no disponible temporalmente"}`. No debe incluir consultas SQL, rutas, nombres de tablas ni credenciales: eso se guarda en el registro del servidor.

**Idea clave:** el método dice **qué se quiere hacer**; el código, **cómo ha ido**.

**50.** **(Simulacro 3 · Pregunta 2)** Un proveedor de energía facilita el WSDL y este ejemplo de petición:

- a) Las operaciones, los parámetros con su tipo, el formato de las respuestas y la dirección del servicio.
- b) La operación es `calcularConsumo`, con `contrato` = `C-900` y `mes` = `5`. El `Header` es opcional y lleva información adicional, aquí un token de autenticación. El `Body` es obligatorio y lleva la operación con sus datos. El `Envelope` lo contiene todo.
- c) El dato no cumple el contrato. El servidor puede devolver un `SOAP Fault`, o convertirlo mal y calcular otro mes. Por eso el cliente debe validar los tipos antes de enviar.

**Idea clave:** `Header` para datos sobre el mensaje, `Body` para la operación.

**51.** **(Simulacro 4 · Pregunta 1)** Un servicio REST de un foro recibe tres peticiones: crear un usuario con un nombre que ya existe, enviar un `DELETE` a una dirección que solo admite `GET`, y consultar un mensaje que sí existe.

- a) Los códigos adecuados son:

- **409 Conflict:** los datos están bien escritos, pero chocan con un recurso que ya existe. También se acepta **400** o **422** si así lo indica la documentación.
- **405 Method Not Allowed:** la dirección existe, pero no admite ese método.
- **200 OK:** la consulta se ha realizado y el cuerpo contiene el mensaje.

- b) Que el código sea 2xx, que `Content-Type` sea `application/json`, que el JSON sea válido y que contenga los campos esperados. Si no, debe tratarlo como un error y no mostrar datos incompletos.

**Idea clave:** que haya respuesta no significa que la operación haya ido bien.

**52.** **(Simulacro 4 · Pregunta 2)** Una empresa publica su propio servicio SOAP. Un cliente envía este mensaje y recibe siempre un error:

- a) Permite comparar el mensaje con lo que el servicio espera: nombres, tipos, parámetros y espacio de nombres.
- b) La operación es `emitirFactura` y solo se envía `cliente` = 77. Errores: el espacio de nombres es `urn:factura` en vez de `urn:facturas`, y falta el parámetro `importe`.
- c) Porque son sistemas independientes que solo comparten el contrato. Para el servidor, otro espacio de nombres es otra operación, y emitir una factura sin importe produciría un dato incorrecto. Lo adecuado es responder con un `SOAP Fault` que explique el problema.

**Idea clave:** en SOAP, una sola letra distinta en el contrato impide la comunicación.
