# RA9 · Aplicaciones web híbridas — Solucionario

> Respuestas de [preguntas/RA9.md](../preguntas/RA9.md), con la misma numeración.

## A · Tipo test

**1.** ¿Qué es una aplicación web híbrida o *mashup*?

✅ **d)** La que combina datos y servicios de varias fuentes para ofrecer algo nuevo

Por ejemplo, una web de excursiones que une su base de datos con la previsión del tiempo de otro servicio.

**2.** ¿Qué necesitas para cruzar los datos de dos fuentes?

✅ **a)** Un dato común, como un código o identificador

Es como la clave que relaciona dos tablas, pero entre sistemas distintos.

**3.** ¿Por qué conviene guardar un código postal como texto?

✅ **a)** Porque como número perdería el cero inicial (`08089` pasa a `8089`)

Al compararlo con el de la otra fuente ya no coincidiría.

**4.** ¿Dónde se guarda la clave privada de una API?

✅ **a)** En el servidor, en una variable de entorno o un archivo de configuración protegido

Todo lo que llega al navegador lo puede leer el usuario. Tampoco se sube al repositorio.

**5.** ¿Qué se hace antes de usar un dato recibido de una API?

✅ **d)** Comprobar que ha llegado, que tiene el tipo esperado y que es razonable

Una fuente externa puede fallar o cambiar, así que sus datos se validan como los de un formulario.

**6.** El servicio externo del tiempo no responde. ¿Qué debe hacer la web?

✅ **a)** Seguir mostrando sus datos e indicar «Previsión no disponible»

Un fallo de una parte secundaria no debe tumbar toda la aplicación.

**7.** ¿Para qué se pone un tiempo máximo de espera (*timeout*)?

✅ **d)** Para no dejar la página bloqueada si el servicio externo no contesta

Pasado ese tiempo se considera un fallo y se muestra la alternativa.

**8.** ¿Qué es una caché en este contexto?

✅ **b)** Una copia temporal de la respuesta para no pedirla cada vez

Reduce esperas y llamadas. Hay que controlar cuánto tiempo sigue siendo válida.

**9.** ¿Qué función de PHP sirve para hacer peticiones HTTP con más control?

✅ **b)** `curl_exec()` (librería cURL)

Permite método, encabezados y timeout. `file_get_contents()` también puede pedir una URL sencilla.

**10.** ¿Qué es normalizar los datos de varias fuentes?

✅ **c)** Pasarlos a un mismo formato y mismos nombres de campo

Por ejemplo, convertir `municipio_id` y `codigoMunicipio` en un único `codigo`.

**11.** Una API responde `{"lluvia": null}`. ¿Qué significa para tu aplicación?

✅ **a)** Que no se sabe si lloverá

La ausencia de un dato no es un «no». Hay que mostrar que no está disponible.

**12.** Un servicio da el precio en dólares y tu tienda usa euros. ¿Qué haces?

✅ **d)** Comprobar la moneda y convertirla antes de sumar

Dos números solo se pueden combinar si están en la misma unidad.

**13.** ¿Por qué una llamada a una API con clave privada se hace desde PHP y no desde JavaScript?

✅ **c)** Para que la clave no llegue al navegador

El navegador llama a tu PHP, y tu PHP llama al servicio externo con la clave.

**14.** ¿Qué se consulta en la documentación de una API antes de usarla?

✅ **c)** Operaciones, parámetros, formato, credenciales y límites de uso

Los límites importan: si los superas, el servicio puede rechazar tus peticiones (código 429).

## B · Preguntas cortas

**15.** Pon tres ejemplos de fuentes que puede combinar una aplicación híbrida.

- Una **base de datos local** (usuarios, reservas).
- Una **API REST** externa que devuelve JSON (tiempo, mapas, precios).
- Un **servicio SOAP** o un **archivo XML** de un proveedor.

**16.** ¿Qué pasos sigue el servidor para combinar datos locales y externos?

1. Consultar los datos locales.
2. Sacar el identificador que relaciona las dos fuentes.
3. Pedir los datos externos, con timeout.
4. Comprobar el código HTTP, el JSON y los campos.
5. Combinar solo lo necesario.
6. Mostrar el resultado o la alternativa si algo ha fallado.

**17.** ¿Qué ventajas e inconvenientes tiene depender de una API externa?

**Ventajas:** aprovechas datos y funciones que no tienes que crear ni mantener. **Inconvenientes:** puede caerse, ser lenta, cambiar de formato, tener límites o costar dinero.

**18.** ¿Qué comprobaciones harías con un campo `importe` recibido de una API?

- Que la respuesta HTTP sea 2xx y el JSON válido.
- Que el campo exista y sea numérico.
- Que esté dentro de lo razonable (no negativo ni absurdo).
- Que la moneda sea la esperada y el precio esté vigente.

**19.** ¿Por qué no se copian todos los datos externos en la base de datos local?

Ocupan espacio, se quedan anticuados y no hacen falta. Es mejor guardar el identificador que los relaciona y pedirlos cuando se necesiten, o tenerlos un rato en caché.

**20.** ¿Qué diferencia hay entre un error de conexión, un error HTTP y un error de datos?

- **Conexión:** no se llega al servicio (caído, URL mala, timeout).
- **HTTP:** responde, pero con 4xx o 5xx.
- **Datos:** responde 200, pero el JSON está mal o falta un campo.

Conviene distinguirlos para saber dónde buscar el fallo.

**21.** ¿Cómo protegerías una clave de API en un proyecto subido a GitHub?

Guardándola en un archivo como `config.ini` o `.env` incluido en `.gitignore`, o en una variable de entorno. En el repositorio se deja un ejemplo sin valores reales. Si alguna vez se ha subido, hay que **anularla y crear otra**, porque queda en el historial.

**22.** Si falla una API, ¿puedes mostrar el último precio que guardaste?

Sí, si el negocio lo permite y se avisa: «Precio de ayer a las 18:00». Nunca hay que presentarlo como actual.

**23.** ¿Qué se revisa cuando no funciona la llamada a un servicio?

- **Conexión:** URL, servidor, HTTPS, timeout.
- **Contrato:** método y ruta en REST; `location`, `uri` y operación en SOAP.
- **Parámetros:** número, orden y tipo.
- **Respuesta:** código HTTP, formato y campos.

**24.** ¿Es lo mismo una aplicación web híbrida que una app móvil híbrida?

No. En este módulo, **aplicación web híbrida** es la que integra varias fuentes y servicios. Una **app móvil híbrida** es una aplicación de móvil hecha con tecnologías web. Comparten el nombre, pero son cosas distintas.

## C · Leer y corregir código

**25.** ¿Qué se muestra?

**Se envía al navegador:**

```
{"actividad":"Ruta en bici","prevision":{"lluvia":false,"temperatura":21}}
```

Los dos códigos son el mismo texto, así que se combinan. Solo se copian los campos necesarios. Si no coincidieran, `prevision` se quedaría en `null`.

**26.** ¿Qué se muestra?

**Se envía al navegador:**

```
bool(false)
bool(true)
```

La otra fuente envió el código como número y se perdió el cero. `str_pad` lo rellena por la izquierda hasta 5 caracteres: es un ejemplo de **normalizar**.

**27.** ¿Qué se muestra?

**Se envía al navegador:**

```
OK: 20 | No disponible | No disponible | No disponible |
```

- 1: correcto.
- 2: falta el campo `importe`.
- 3: no es un número.
- 4: no es JSON y `json_decode` da `null`. El `??` evita el aviso también en ese caso.

**28.** ¿Qué fallo tiene este código?

No comprueba nada: ni si la petición ha fallado (`$json` sería `false`), ni si el JSON es válido, ni si existe `importe`. Si falta, el cálculo da **0** y se guardaría un precio de 0 €. Hay que validar antes y usar una consulta preparada.

**29.** ¿Qué se muestra?

**Se envía al navegador:**

```
No lloverá | Previsión no disponible | Previsión no disponible
```

`isset()` es `true` con `false` (existe y no es `null`). Si se hubiera usado `empty()`, un «no lloverá» se confundiría con «no hay datos».

**30.** ¿Qué problema de seguridad hay?

La clave privada está en el código que recibe el navegador: cualquiera puede verla y usarla. Se debe llamar a un PHP propio, por ejemplo `fetch("api/tiempo.php?ciudad=Gava")`, y que sea PHP quien añada la clave.

**31.** Completa el PHP para pedir unos datos con cURL, con 3 segundos de límite, y comprobar el resultado.

```php
$ch = curl_init("https://api.ejemplo.test/tiempo/08089");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);   // devolver el texto, no imprimirlo
curl_setopt($ch, CURLOPT_TIMEOUT, 3);             // máximo 3 segundos
$json = curl_exec($ch);
$codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$datos = ($json !== false && $codigo === 200) ? json_decode($json, true) : null;
if ($datos === null) {
    echo "Previsión no disponible";
}
```

**32.** ¿Qué se muestra?

**Se envía al navegador:**

```
Goma: 7<br>Remo: sin datos<br>
```

`array_column` crea un array `[1 => 7]`, con el id como clave, y así es fácil buscar. El Remo no está en la fuente externa, así que se muestra «sin datos» en vez de inventar un 0.

## D · Preguntas tipo examen (5 puntos)

**33.** FitZone tiene sus rutas al aire libre en su base de datos. Un servicio externo da la calidad del aire:

- a) Con el código de zona (`codigoZona` y `zona`). Hay que acordar que sea texto de cuatro caracteres, para no perder el cero, y que signifique la misma zona en los dos sitios.
- b) Solo lo necesario:

```
{"id": 3, "ruta": "Montjuïc", "aire": {"indice": 42, "actualizado": "2027-01-10"}}
```

- c) Mostrar la ruta igualmente, con «Calidad del aire no disponible». No poner 0, porque parecería un dato real.

**34.** Una tienda pide el coste de envío a un transportista que responde `{"coste": 4.95, "moneda": "EUR"}`, aunque a veces da un error 503 o un JSON sin `coste`.

- a) Que la petición haya terminado con un 2xx, que el JSON sea válido, que `coste` exista, sea numérico y no negativo, y que `moneda` sea `EUR`.
- b) «No podemos calcular el envío ahora mismo». No se debe terminar la compra con un envío de 0 €.
- c) Validando **antes** del `INSERT` y sin guardar nada si falla. Una restricción en la tabla (`NOT NULL`, `CHECK (coste >= 0)`) sirve de última barrera.

**35.** Diseña una página que muestre las clases de FitZone (base de datos), el tiempo de hoy (API REST) y la disponibilidad de una sala alquilada (servicio SOAP).

- a) En el **servidor**: PHP puede hablar con las tres fuentes, guarda las claves y entrega a la vista un único resultado.
- b) Por separado, con un `try … catch` para cada una (`PDOException`, error HTTP o JSON, `SoapFault`). Si falla el tiempo o la sala, se muestra el resto con «No disponible».
- c) Con un timeout corto, guardando en caché el tiempo durante un rato, o cargando esas partes después con `fetch`.

**36.** Relaciona este módulo entero: un socio reserva una clase desde la web y ve la previsión del tiempo. Explica qué RA interviene en cada paso.

- **RA1:** el navegador envía una petición HTTP y el servidor responde.
- **RA2 y RA3:** PHP recibe el formulario, lo valida y genera HTML.
- **RA4:** la sesión dice quién es el socio y si tiene permiso.
- **RA5:** el controlador coordina, el modelo trabaja con los datos y la vista los muestra.
- **RA6:** la reserva se guarda con una consulta preparada y una transacción.
- **RA7:** el tiempo viene de un servicio web en JSON.
- **RA8:** las plazas se actualizan con `fetch` sin recargar.
- **RA9:** la página combina la reserva propia con la previsión externa.

**37.** Una agencia de viajes tiene sus hoteles en su base de datos y consulta la valoración en un servicio externo:

- a) Con `codigoExterno` y `codigo`. El nombre puede repetirse o escribirse de otra forma («Hotel Mar Azul»).
- b) Con lo necesario:

```
{"id": 22, "hotel": "Mar Azul", "valoracion": {"nota": 8.7, "opiniones": 320}}
```

- c) El hotel igualmente, con «Sin valoración». Un 0 parecería una nota muy mala.

**38.** Analiza este código, que combina dos fuentes:

**Se envía al navegador:**

```
Remo: 222.22 USD
```

- a) `Remo: 222.22 USD` (200 / 0.9, redondeado).
- b) `Remo: 200 EUR`: si falta el cambio, se muestra el precio propio.
- c) Porque dividir entre 0 da un error (`DivisionByZeroError`) y un cambio negativo no tiene sentido.

**39.** Una web muestra en su portada datos de tres servicios externos. Cuando uno tarda 20 segundos, tarda toda la página.

- a) PHP espera a cada servicio antes de terminar de generar la página.
- b) Poner un **timeout** corto, usar **caché**, o cargar esos datos después con **`fetch`**.
- c) Timeout: la página, con «No disponible» en esa parte. Caché: la última copia, con su fecha. `fetch`: la página al momento y «Cargando…» en ese bloque.

**40.** Un programador sube a GitHub este archivo:

- a) Cualquiera con acceso al repositorio puede leer la clave y usarla a su nombre, con el coste o los límites correspondientes.
- b) No: sigue en el historial. Hay que **anular la clave** en el proveedor y crear otra.
- c) En una variable de entorno o en un `config.ini` incluido en `.gitignore`, y leerla con `getenv()` o `parse_ini_file()`.

**41.** Una API del tiempo limita las consultas a 100 al día, y tu web recibe 5.000 visitas.

- a) Una **caché**: se guarda la respuesta y se reutiliza durante un tiempo.
- b) Solo si no hay copia o si tiene más de 1.800 segundos (30 minutos). Son unas 48 llamadas al día como mucho.
- c) Se usa la copia antigua. Conviene indicar de qué hora es. Si no hubiera copia, `$datos` sería `null` y se mostraría «No disponible».

**42.** Se recibe un catálogo de dos proveedores con formatos distintos:

**Se envía al navegador:**

```
[{"nombre":"Goma","precio":10},{"nombre":"Banco","precio":90.5}]
```

- a) Una es JSON y la otra XML, y los campos se llaman distinto (`nombre`/`titulo`, `precio`/`eur`).
- b) Una sola lista con los dos productos y los mismos campos. `json_encode` escribe el `10.0` como `10`.
- c) **Normalizar**. La vista recorre una única lista sin saber de dónde viene cada producto.

**43.** Una tienda recibe el stock de un proveedor y lo guarda directamente:

- a) Es una **inyección SQL**: la condición siempre se cumple y todos los productos quedan con stock 0.
- b) Se guardaría un stock imposible.
- c) Validando y con una consulta preparada:

```php
$d = json_decode($respuesta, true);
$id = filter_var($d["id"] ?? null, FILTER_VALIDATE_INT);
$stock = filter_var($d["stock"] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]);
if ($id === false || $stock === false) {
    error_log("Datos de stock no válidos");
} else {
    $stmt = $db->prepare("UPDATE productos SET stock = :s WHERE id = :id");
    $stmt->execute(["s" => $stock, "id" => $id]);
}
```

Los datos de otro servicio también son datos externos.

**44.** La integración con un servicio de pagos ha dejado de funcionar y el cliente ve una página en blanco.

- a) 1) Mirar el registro de errores. 2) Comprobar la conexión: URL, HTTPS, timeout. 3) Mirar el código HTTP. 4) Revisar los parámetros y la clave. 5) Ver si el proveedor ha cambiado el formato.
- b) «No hemos podido completar el pago. Inténtalo más tarde», conservando su pedido.
- c) Ninguna de las dos: no se sabe. Se deja **pendiente** y se consulta el estado al proveedor antes de repetir el cobro, para no cobrar dos veces.

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Una web de casas rurales guarda sus alojamientos en una base de datos local. Un servicio externo informa del estado de las carreteras:

- a) El código postal: `codigoPostal` en local y `cp` en el servicio. Conviene acordar que sea una **cadena de cinco caracteres**. Si una fuente lo tratara como número, `05110` pasaría a `5110` y no coincidirían.
- b) El servidor recupera la casa, obtiene su código postal, consulta el servicio, valida el JSON y une solo los campos que necesita:

```
{
  "id": 8,
  "casa": "El Molino",
  "trafico": {"corte": true, "motivo": "nieve"}
}
```

No hace falta guardar los datos de tráfico en la base de datos: cambian continuamente.

- c) Mostrar la casa con normalidad y «Información de tráfico no disponible». No hay que indicar que la carretera está abierta: no se sabe.

**Idea clave:** la falta de un dato no es lo mismo que un «no».

**46.** **(Simulacro 1 · Pregunta 2)** Una tienda obtiene de un proveedor el peso de cada producto para calcular el envío. El proveedor indica que devuelve un JSON con el campo `peso` numérico, pero a veces responde con un error HTTP o con datos incompletos.

- a) Que la petición termine sin error de conexión, que el código sea 2xx, que el cuerpo sea JSON válido, que exista `peso`, que sea numérico y mayor que 0, y que la unidad (kilos o gramos) sea la esperada.
- b) «No se puede calcular el envío en este momento», sin inventar un importe. El servidor valida **antes** de insertar o actualizar, y si el dato no es válido no guarda nada. Se puede usar el último peso válido.
- c) En el servidor, en una variable de entorno o en un archivo de configuración no público y fuera del repositorio. En JavaScript o en el HTML, cualquier usuario podría leerla y usarla.

**Idea clave:** los datos de un servicio externo se validan igual que los de un formulario.

**47.** **(Simulacro 2 · Pregunta 1)** Un club de lectura guarda sus libros en una base de datos local, y un servicio externo ofrece las portadas:

- a) El ISBN. No coinciden como texto: uno lleva guiones y el otro no. Hay que **normalizarlos** antes de comparar:

```php
$isbn = str_replace("-", "", $libro["isbn"]);   // "9788437604947"
```

- b) El servidor lee el libro, normaliza el ISBN, consulta el servicio, valida la respuesta y añade solo la portada:

```
{"id": 31, "titulo": "La colmena", "portada": "https://img.ejemplo.test/7.jpg"}
```

- c) El libro con una imagen genérica o el texto «Sin portada». La lista debe seguir funcionando.

**Idea clave:** antes de cruzar dos fuentes hay que poner el dato común en el mismo formato.

**48.** **(Simulacro 2 · Pregunta 2)** Una web de viajes consulta el cambio de moneda en un servicio externo que debe devolver `{"cambio": 1.08}`:

**Se envía al navegador:**

```
108 USD | Cambio no disponible | Cambio no disponible
```

- a) `108 USD | Cambio no disponible | Cambio no disponible`. Se comprueba que el campo exista (`??`), que sea numérico y que sea mayor que 0. `null` representa una petición fallida.
- b) El **código de estado HTTP**: un 500 o un 429 no deben tratarse como una respuesta válida. También conviene poner un tiempo máximo de espera.
- c) En el servidor, en una variable de entorno o un archivo de configuración protegido, nunca en el código enviado al navegador.

**Idea clave:** si falta un dato esencial, no se calcula: se informa.

**49.** **(Simulacro 3 · Pregunta 1)** Una inmobiliaria combina sus pisos con un servicio de transporte público:

- a) Con el barrio: `barrio` y `barrio_id`. Los dos son enteros. Hay que comprobar que las dos fuentes usen la **misma numeración**: que el 14 sea el mismo barrio en las dos.
- b) El servicio devuelve una lista, así que se recorre y se guardan las que coinciden:

```php
$lineas = [];
foreach ($transporte as $t) {
    if ($t["barrio_id"] === $piso["barrio"]) {
        $lineas[] = $t["linea"];
    }
}
```

La respuesta sería `{"id": 77, "direccion": "C/ Mayor 3", "lineas": ["L1", "L5"]}`.

- c) Son casos distintos. Si el servicio responde y no hay ninguna: «Sin líneas en este barrio». Si falla: «Información de transporte no disponible». En los dos, el piso se sigue mostrando.

**Idea clave:** «no hay datos» y «no he podido consultarlos» no deben mostrarse igual.

**50.** **(Simulacro 3 · Pregunta 2)** Una aplicación de recetas guarda en su base de datos las calorías que recibe de un servicio externo. El proveedor promete un campo `calorias` entero, pero a veces llega vacío, como texto o negativo.

- a) Que la respuesta sea 2xx y JSON válido, que exista `calorias` y que sea un entero de 0 o más, dentro de un límite razonable:

```php
$cal = filter_var($datos["calorias"] ?? null, FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 0, "max_range" => 5000]]);
```

- b) Guardando solo si `$cal !== false`, con una consulta preparada, y con una restricción `CHECK` como última barrera. Si no es válido, se conserva el anterior o se muestra «Calorías no disponibles».
- c) Cualquiera puede copiarla y gastar el límite de uso o el dinero de la cuenta. Hay que anularla, crear otra y guardarla en el servidor. JavaScript llamará a un PHP propio, y será ese PHP quien llame al servicio.

**Idea clave:** se comprueba con `!== false` porque 0 calorías es un valor válido.

**51.** **(Simulacro 4 · Pregunta 1)** Un ayuntamiento muestra sus conciertos (base de datos local) con las entradas disponibles de una empresa externa:

- a) La referencia: `refEntradas` y `ref`. El `id` 5 solo tiene sentido en la base de datos del ayuntamiento; en la otra empresa podría ser otro concierto.
- b) Solo los campos que la página muestra. La empresa y el teléfono se dejan fuera si no se usan:

```
{"id": 5, "concierto": "Jazz en el parque", "entradas": {"libres": 0, "precio": 12}}
```

- c) `0` es un dato válido: «Agotadas». Si falta el campo, no se sabe: «Disponibilidad no disponible en este momento». En PHP hay que comprobarlo con `isset()` y no con `empty()`, porque `empty(0)` es verdadero y confundiría los dos casos.

**Idea clave:** cada fuente tiene sus propios `id`; para unirlas hace falta una referencia común.

**52.** **(Simulacro 4 · Pregunta 2)** Una web muestra la cotización de una acción. El servicio externo devuelve `{"valor": 34.2, "hora": "2027-01-15T10:00:00"}`, pero a veces tarda mucho o envía un valor antiguo.

- a) Que la respuesta sea 2xx y JSON válido; que `valor` exista, sea numérico y mayor que 0; y que `hora` exista y sea reciente. Un valor correcto pero antiguo puede no servir.
- b) Con un tiempo máximo de espera de pocos segundos. Si se supera, se muestra «Cotización no disponible» o el último valor guardado, **indicando su hora**: «34,2 € (a las 10:00)». Los datos inválidos no se guardan en la caché.
- c) En el servidor, en una variable de entorno o un archivo de configuración protegido y fuera del repositorio. Si se publica, hay que anularla en el proveedor y crear una nueva: borrarla del código no basta, porque queda en el historial.

**Idea clave:** un dato también debe estar **vigente**, no solo bien escrito.
