# RA7 · Servicios web reutilizables

> Contesta en la libreta antes de mirar el [solucionario](../solucionario/RA7.md).

## A · Tipo test

**1.** ¿Qué es un servicio web?

- a) Una aplicación que ofrece operaciones o datos a otras aplicaciones por la red
- b) Un servidor Apache
- c) Una página web bonita
- d) Una base de datos en la nube

**2.** ¿Qué es REST?

- a) Un estilo de arquitectura que usa recursos, URI y métodos HTTP
- b) Un protocolo que usa solo XML
- c) Un lenguaje de programación
- d) Un formato de datos

**3.** ¿Qué método HTTP se usa para crear un recurso en REST?

- a) `HEAD`
- b) `GET`
- c) `POST`
- d) `DELETE`

**4.** ¿Qué diferencia hay entre `PUT` y `PATCH`?

- a) `PATCH` crea y `PUT` borra
- b) `PUT` es para XML y `PATCH` para JSON
- c) Son iguales
- d) `PUT` reemplaza el recurso entero; `PATCH` cambia solo una parte

**5.** ¿Qué código devuelve una creación correcta?

- a) 204
- b) 200
- c) 201
- d) 302

**6.** ¿Qué significa un 204?

- a) No encontrado
- b) Error del servidor
- c) Todo correcto, sin contenido en la respuesta
- d) Falta iniciar sesión

**7.** ¿Cuál es la diferencia entre 401 y 403?

- a) Son iguales
- b) 401: sin permiso; 403: sin autenticar
- c) 401: no existe; 403: error del servidor
- d) 401: no estás autenticado; 403: lo estás, pero no tienes permiso

**8.** ¿Qué hace `json_encode()`?

- a) Envía los datos a otro servidor
- b) Cifra los datos
- c) Convierte datos de PHP en un texto JSON
- d) Convierte JSON en datos de PHP

**9.** ¿Qué devuelve `json_decode($json, true)`?

- a) Un array asociativo
- b) Un objeto
- c) Un texto
- d) Siempre `true`

**10.** ¿Cuál de estos JSON es válido?

- a) `{"sala": "Aula 2", "libre": true}`
- b) `{"sala": "Aula 2",}`
- c) `{sala: "Aula 2"}`
- d) `{'sala': 'Aula 2'}`

**11.** ¿Qué describe un documento WSDL?

- a) Los usuarios de una API
- b) El diseño de una página
- c) Las operaciones, los mensajes, los tipos y la dirección de un servicio SOAP
- d) Las tablas de una base de datos

**12.** ¿Qué etiqueta envuelve todo un mensaje SOAP?

- a) `Body`
- b) `html`
- c) `Envelope`
- d) `Header`

**13.** ¿Qué clase de PHP usa un cliente para llamar a un servicio SOAP?

- a) `SoapServer`
- b) `PDO`
- c) `SimpleXMLElement`
- d) `SoapClient`

**14.** ¿Qué quiere decir que REST es «sin estado»?

- a) Que cada petición lleva todo lo necesario y el servidor no guarda sesión entre ellas
- b) Que no guarda datos en ninguna base de datos
- c) Que solo permite leer
- d) Que no usa códigos de estado

## B · Preguntas cortas

**15.** Compara REST y SOAP en cuatro puntos.

**16.** ¿Qué es una API?

**17.** ¿Qué es SOA?

**18.** Escribe los métodos y URI de una API de socios: listar, ver el 7, crear, cambiar solo la edad del 7 y borrar el 7.

**19.** ¿Qué indican los códigos 400, 401, 403, 404, 422 y 500?

**20.** ¿Para qué sirve `JSON_THROW_ON_ERROR`?

**21.** ¿Qué partes tiene un mensaje SOAP?

**22.** ¿Qué diferencia hay entre `location` y `uri` al crear un `SoapClient` sin WSDL?

**23.** ¿Qué es `SoapFault`?

**24.** ¿Qué es la idempotencia? ¿Qué métodos la cumplen?

## C · Leer y corregir código

**25.** ¿Qué se muestra?

```php
<?php
$json = '{"reserva": 15, "sala": "Aula 2", "material": ["proyector", "pizarra"], "pagada": false}';
$d = json_decode($json, true);
echo $d["sala"] . " " . $d["material"][1] . " " . count($d["material"]) . " ";
var_dump($d["pagada"]);
```

**26.** ¿Qué se muestra?

```php
<?php
echo json_encode(["a", "b"]) . " ";
echo json_encode(["nombre" => "Ana", "edad" => 18]) . " ";
echo json_encode(["ciudad" => "Gavà"]) . " ";
echo json_encode(["ciudad" => "Gavà"], JSON_UNESCAPED_UNICODE);
```

**27.** ¿Qué se muestra?

```php
<?php
$malo = "{'sala': 'Aula 2'}";
var_dump(json_decode($malo, true));
try {
    json_decode($malo, true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $e) {
    echo "JSON no válido";
}
```

**28.** ¿Qué código y qué cuerpo devuelve este servicio al pedir `?id=9`? ¿Y sin `id`?

```php
<?php
$socios = [1 => "Ana", 2 => "Luis"];
header("Content-Type: application/json");
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    echo json_encode(["error" => "Falta un id válido"]);
} elseif (!isset($socios[$id])) {
    http_response_code(404);
    echo json_encode(["error" => "Socio no encontrado"]);
} else {
    echo json_encode(["id" => $id, "nombre" => $socios[$id]]);
}
```

**29.** ¿Cómo sabe este script qué operación le piden? Completa la idea para crear.

```php
switch ($_SERVER["REQUEST_METHOD"]) {
    case "GET":  /* listar */ break;
    case "POST": /* ??? */ break;
    default:     http_response_code(405);
}
```

**30.** En este mensaje, ¿cuál es la operación, qué dato se envía y a qué espacio de nombres pertenece?

```xml
<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/"
               xmlns:gym="urn:fitzone">
  <soap:Body>
    <gym:consultarCuota>
      <nick>ana18</nick>
    </gym:consultarCuota>
  </soap:Body>
</soap:Envelope>
```

**31.** ¿Qué mostrará el cliente? ¿Qué pasa si el servidor está apagado?

```php
// servidor.php
function calcularCuota(int $meses): int { return $meses * 30; }
$s = new SoapServer(null, ["uri" => "urn:fitzone"]);
$s->addFunction("calcularCuota");
$s->handle();

// cliente.php
$c = new SoapClient(null, ["location" => "http://localhost/servidor.php", "uri" => "urn:fitzone"]);
try {
    echo $c->calcularCuota(4);
} catch (SoapFault $e) {
    echo "Servicio no disponible";
}
```

**32.** ¿Qué está mal en esta API?

```php
$socio = buscarSocio($_GET["id"]);
if (!$socio) {
    echo json_encode(["error" => "No existe"]);
}
```

## D · Preguntas tipo examen (5 puntos)

**33.** Una API REST de reservas recibe tres peticiones: pedir la reserva 99, que no existe; crear una reserva sin indicar la sala; y crear una reserva correcta.

- a) ¿Qué código devuelves en cada caso?
- b) ¿Cómo distingue el cliente el éxito del error?
- c) Escribe un ejemplo de respuesta de error útil.

**34.** Un proveedor te da el WSDL de un servicio SOAP de envíos.

- a) ¿Qué puedes saber gracias a él antes de programar?
- b) ¿Qué ocurre si envías un texto donde el contrato pide un entero?
- c) ¿Por qué el proveedor no debería cambiar el contrato sin avisar?

**35.** FitZone quiere que su web, una app móvil y una empresa externa consulten las clases disponibles.

- a) ¿Por qué es mejor un servicio web que dar acceso a la base de datos?
- b) ¿Elegirías REST o SOAP? Justifícalo.
- c) ¿Cómo protegerías las operaciones de modificar?

**36.** Analiza este código, que consume una API:

```php
$json = '{"clase":"Yoga","plazas":"0"}';   // respuesta recibida
$d = json_decode($json, true);
if ($d["plazas"]) {
    echo "Hay plazas";
} else {
    echo "Completo";
}
```

- a) ¿Qué muestra y por qué?
- b) ¿Qué tipo tiene `plazas`? ¿Es el que esperarías?
- c) ¿Qué comprobaciones añadirías?

**37.** Un servicio REST gestiona las clases de un gimnasio. Indica para cada operación el método, la URI y el código habitual si va bien:

- a) Ver todas las clases y ver solo la número 4.
- b) Crear una clase y cambiar solo la hora de la número 4.
- c) Borrar la número 4. ¿Qué se responde si después se vuelve a pedir?

**38.** Un cliente recibe esta respuesta al crear una reserva:

```
HTTP/1.1 201 Created
Location: /reservas/58
Content-Type: application/json

{"id": 58, "sala": "Aula 2", "confirmada": false}
```

- a) ¿Qué indica cada una de las tres primeras líneas?
- b) ¿Cómo puede consultar después el cliente esa reserva?
- c) ¿Qué obtiene PHP con `json_decode($cuerpo, true)["confirmada"]`?

**39.** Se recibe este mensaje de un servicio SOAP:

```xml
<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
  <soap:Body>
    <soap:Fault>
      <faultcode>soap:Client</faultcode>
      <faultstring>Referencia no valida</faultstring>
    </soap:Fault>
  </soap:Body>
</soap:Envelope>
```

- a) ¿Es una respuesta correcta o un error? ¿Cómo lo sabes?
- b) ¿Quién ha causado el problema, según `faultcode`?
- c) ¿Cómo lo trata un cliente hecho con `SoapClient`?

**40.** Analiza este servicio:

```php
<?php
$clases = [["id" => 1, "nombre" => "Yoga", "plazas" => 0], ["id" => 2, "nombre" => "Remo", "plazas" => 4]];
$libres = array_filter($clases, fn($c) => $c["plazas"] > 0);
header("Content-Type: application/json");
echo json_encode($libres) . "\n" . json_encode(array_values($libres));
```

- a) ¿Qué hace `array_filter`?
- b) ¿En qué se diferencian las dos líneas de la salida?
- c) ¿Por qué importa para quien consume la API?

**41.** Una API devuelve siempre código 200, incluso cuando hay un error, y añade un campo `"ok": false`.

- a) ¿Qué problema tiene para quien la consume?
- b) ¿Qué códigos usarías para «sin iniciar sesión», «sin permiso» y «fallo de la base de datos»?
- c) ¿Qué no debería aparecer nunca en el mensaje de error?

**42.** Este script recibe los datos para crear un socio en formato JSON:

```php
$datos = json_decode(file_get_contents("php://input"), true);
if (!is_array($datos) || trim($datos["nombre"] ?? "") === "") {
    http_response_code(400);
    exit(json_encode(["error" => "Falta el nombre"]));
}
http_response_code(201);
echo json_encode(["id" => 10, "nombre" => $datos["nombre"]]);
```

- a) ¿Por qué no se usa `$_POST`?
- b) ¿Qué responde si se envía `{"nombre": "Eva"}`? ¿Y si se envía `hola`?
- c) ¿Qué encabezado falta?

**43.** Una empresa ofrece el mismo servicio de dos formas: REST con JSON y SOAP con WSDL.

- a) ¿Cuál elegirías para una app móvil? ¿Por qué?
- b) ¿En qué caso elegirías SOAP?
- c) ¿Qué tienen en común?

**44.** Un cliente SOAP da siempre el error «Servicio no disponible»:

```php
$c = new SoapClient(null, [
    "location" => "http://localhost/servicio.php",
    "uri" => "urn:gimnasio",
]);
try {
    echo $c->obtenerCuota("ana18");
} catch (SoapFault $e) {
    echo "Servicio no disponible";
}
```

- a) Di cuatro causas posibles.
- b) ¿Cómo averiguarías cuál es sin enseñárselo al usuario?
- c) ¿Qué ventaja tendría disponer del WSDL?

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Un servicio REST de una biblioteca debe comunicar el resultado de tres peticiones: consultar un libro que no existe, crear un libro sin título y crear un libro correctamente.

- a) Indica qué código de estado usarías en cada caso y justifícalo.
- b) Explica cómo distingue el consumidor una operación correcta de una errónea y qué información útil incluirías en el error.

**46.** **(Simulacro 1 · Pregunta 2)** El equipo de una agencia de viajes recibe el WSDL de un servicio SOAP y este ejemplo de petición:

```xml
<soap:Envelope
  xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/"
  xmlns:vue="urn:vuelos">
  <soap:Body>
    <vue:consultarVuelo>
      <codigo>IB-204</codigo>
    </vue:consultarVuelo>
  </soap:Body>
</soap:Envelope>
```

- a) Indica qué información permite conocer un WSDL antes de hacer el cliente.
- b) Identifica la operación, el dato que se envía y las etiquetas que delimitan el mensaje.
- c) Explica por qué los dos sistemas deben respetar el mismo contrato.

**47.** **(Simulacro 2 · Pregunta 1)** Un servicio REST de un centro médico recibe tres peticiones: consultar una cita sin haberse identificado, consultar la cita de otro paciente y borrar una cita propia correctamente.

- a) Indica qué código usarías en cada caso y justifícalo.
- b) Explica cómo debe reaccionar el consumidor ante cada uno.

**48.** **(Simulacro 2 · Pregunta 2)** Una empresa de mensajería facilita el WSDL y este ejemplo de **respuesta**:

```xml
<soap:Envelope
  xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/"
  xmlns:env="urn:envios">
  <soap:Body>
    <env:estadoEnvioResponse>
      <estado>En reparto</estado>
      <dias>1</dias>
    </env:estadoEnvioResponse>
  </soap:Body>
</soap:Envelope>
```

- a) ¿Cómo permite el WSDL saber que `dias` es un número?
- b) Identifica a qué operación responde, los datos que devuelve y las etiquetas del mensaje SOAP.
- c) La empresa cambia `estado` por `situacion` sin avisar. ¿Qué ocurre?

**49.** **(Simulacro 3 · Pregunta 1)** Un servicio REST de una tienda recibe tres peticiones: obtener la lista de productos, modificar solo el precio de un producto y pedir algo cuando la base de datos está caída.

- a) Indica el método HTTP de las dos primeras, y el código de estado de las tres. Justifícalo.
- b) Explica qué información debe y qué no debe incluir la respuesta de error.

**50.** **(Simulacro 3 · Pregunta 2)** Un proveedor de energía facilita el WSDL y este ejemplo de petición:

```xml
<soap:Envelope
  xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/"
  xmlns:ene="urn:energia">
  <soap:Header>
    <ene:token>abc-123</ene:token>
  </soap:Header>
  <soap:Body>
    <ene:calcularConsumo>
      <contrato>C-900</contrato>
      <mes>5</mes>
    </ene:calcularConsumo>
  </soap:Body>
</soap:Envelope>
```

- a) Indica qué información permite conocer el WSDL.
- b) Identifica la operación, los datos que se envían, y para qué sirven `Header` y `Body`.
- c) ¿Qué puede ocurrir si se envía `<mes>mayo</mes>` y el contrato pide un entero?

**51.** **(Simulacro 4 · Pregunta 1)** Un servicio REST de un foro recibe tres peticiones: crear un usuario con un nombre que ya existe, enviar un `DELETE` a una dirección que solo admite `GET`, y consultar un mensaje que sí existe.

- a) Indica qué código usarías en cada caso y justifícalo.
- b) Explica qué debe comprobar el consumidor antes de usar el cuerpo de la respuesta.

**52.** **(Simulacro 4 · Pregunta 2)** Una empresa publica su propio servicio SOAP. Un cliente envía este mensaje y recibe siempre un error:

```xml
<soap:Envelope
  xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/"
  xmlns:fac="urn:factura">
  <soap:Body>
    <fac:emitirFactura>
      <cliente>77</cliente>
    </fac:emitirFactura>
  </soap:Body>
</soap:Envelope>
```

El WSDL indica el espacio de nombres `urn:facturas` y los parámetros `cliente` (entero) e `importe` (decimal).

- a) ¿Qué ha aportado aquí el WSDL?
- b) Identifica la operación, el dato enviado y los dos errores del mensaje.
- c) Explica por qué el servidor no puede «adivinar» lo que quería el cliente.
