# RA9 · Aplicaciones web híbridas

> Contesta en la libreta antes de mirar el [solucionario](../solucionario/RA9.md).

## A · Tipo test

**1.** ¿Qué es una aplicación web híbrida o *mashup*?

- a) La que usa dos navegadores
- b) La que funciona en Windows y en Mac
- c) La que mezcla HTML y CSS
- d) La que combina datos y servicios de varias fuentes para ofrecer algo nuevo

**2.** ¿Qué necesitas para cruzar los datos de dos fuentes?

- a) Un dato común, como un código o identificador
- b) Que las dos sean tuyas
- c) Que las dos usen MariaDB
- d) Que tengan el mismo diseño

**3.** ¿Por qué conviene guardar un código postal como texto?

- a) Porque como número perdería el cero inicial (`08089` pasa a `8089`)
- b) Porque ocupa menos
- c) Porque así va cifrado
- d) Porque PHP no admite números

**4.** ¿Dónde se guarda la clave privada de una API?

- a) En el servidor, en una variable de entorno o un archivo de configuración protegido
- b) En el JavaScript de la página
- c) En la URL de la página
- d) En un campo oculto del formulario

**5.** ¿Qué se hace antes de usar un dato recibido de una API?

- a) Guardarlo directamente
- b) Nada, las API siempre responden bien
- c) Mostrarlo para que lo revise el usuario
- d) Comprobar que ha llegado, que tiene el tipo esperado y que es razonable

**6.** El servicio externo del tiempo no responde. ¿Qué debe hacer la web?

- a) Seguir mostrando sus datos e indicar «Previsión no disponible»
- b) Mostrar una página de error completa
- c) Inventar una temperatura
- d) Quedarse esperando sin límite

**7.** ¿Para qué se pone un tiempo máximo de espera (*timeout*)?

- a) Para limitar los usuarios
- b) Para que la API vaya más rápida
- c) Para que la sesión caduque
- d) Para no dejar la página bloqueada si el servicio externo no contesta

**8.** ¿Qué es una caché en este contexto?

- a) Una clave de acceso
- b) Una copia temporal de la respuesta para no pedirla cada vez
- c) Una copia de seguridad permanente
- d) Un tipo de API

**9.** ¿Qué función de PHP sirve para hacer peticiones HTTP con más control?

- a) `header()`
- b) `curl_exec()` (librería cURL)
- c) `include()`
- d) `mysqli_query()`

**10.** ¿Qué es normalizar los datos de varias fuentes?

- a) Borrarlos
- b) Cifrarlos
- c) Pasarlos a un mismo formato y mismos nombres de campo
- d) Traducirlos al español

**11.** Una API responde `{"lluvia": null}`. ¿Qué significa para tu aplicación?

- a) Que no se sabe si lloverá
- b) Que la API es incorrecta
- c) Que lloverá
- d) Que no lloverá

**12.** Un servicio da el precio en dólares y tu tienda usa euros. ¿Qué haces?

- a) Pedir al usuario que lo calcule
- b) Cambiar el símbolo por €
- c) Sumar directamente
- d) Comprobar la moneda y convertirla antes de sumar

**13.** ¿Por qué una llamada a una API con clave privada se hace desde PHP y no desde JavaScript?

- a) Porque JavaScript no puede pedir JSON
- b) Porque las API solo aceptan PHP
- c) Para que la clave no llegue al navegador
- d) Porque PHP es más moderno

**14.** ¿Qué se consulta en la documentación de una API antes de usarla?

- a) Su base de datos
- b) El nombre de sus programadores
- c) Operaciones, parámetros, formato, credenciales y límites de uso
- d) El código fuente del proveedor

## B · Preguntas cortas

**15.** Pon tres ejemplos de fuentes que puede combinar una aplicación híbrida.

**16.** ¿Qué pasos sigue el servidor para combinar datos locales y externos?

**17.** ¿Qué ventajas e inconvenientes tiene depender de una API externa?

**18.** ¿Qué comprobaciones harías con un campo `importe` recibido de una API?

**19.** ¿Por qué no se copian todos los datos externos en la base de datos local?

**20.** ¿Qué diferencia hay entre un error de conexión, un error HTTP y un error de datos?

**21.** ¿Cómo protegerías una clave de API en un proyecto subido a GitHub?

**22.** Si falla una API, ¿puedes mostrar el último precio que guardaste?

**23.** ¿Qué se revisa cuando no funciona la llamada a un servicio?

**24.** ¿Es lo mismo una aplicación web híbrida que una app móvil híbrida?

## C · Leer y corregir código

**25.** ¿Qué se muestra?

```php
<?php
$actividad = ["id" => 14, "nombre" => "Ruta en bici", "municipio" => "08089"];
$json = '{"municipio_id":"08089","lluvia":false,"temperatura":21}';
$tiempo = json_decode($json, true);
$respuesta = ["actividad" => $actividad["nombre"], "prevision" => null];
if ($tiempo["municipio_id"] === $actividad["municipio"]) {
    $respuesta["prevision"] = ["lluvia" => $tiempo["lluvia"], "temperatura" => $tiempo["temperatura"]];
}
echo json_encode($respuesta);
```

**26.** ¿Qué se muestra?

```php
<?php
$local = "08089";
$externo = 8089;
var_dump($local === $externo);
var_dump(str_pad((string) $externo, 5, "0", STR_PAD_LEFT) === $local);
```

**27.** ¿Qué se muestra?

```php
<?php
$respuestas = ['{"importe": 20}', '{"precio": 20}', '{"importe": "gratis"}', 'Error 500'];
foreach ($respuestas as $json) {
    $datos = json_decode($json, true);
    $importe = $datos["importe"] ?? null;
    echo is_numeric($importe) ? "OK: $importe | " : "No disponible | ";
}
```

**28.** ¿Qué fallo tiene este código?

```php
$json = file_get_contents("https://api.ejemplo.test/precio/5");
$datos = json_decode($json, true);
$total = $datos["importe"] * 1.21;
$db->exec("UPDATE productos SET precio = $total WHERE id = 5");
```

**29.** ¿Qué se muestra?

```php
<?php
function prevision(?array $datos): string {
    if (!isset($datos["lluvia"])) {
        return "Previsión no disponible";
    }
    return $datos["lluvia"] ? "Lloverá" : "No lloverá";
}
echo prevision(["lluvia" => false]) . " | ";
echo prevision([]) . " | ";
echo prevision(null);
```

**30.** ¿Qué problema de seguridad hay?

```html
<script>
  fetch("https://api.ejemplo.test/tiempo?clave=SECRETO123&ciudad=Gava")
</script>
```

**31.** Completa el PHP para pedir unos datos con cURL, con 3 segundos de límite, y comprobar el resultado.

**32.** ¿Qué se muestra?

```php
<?php
$local = [["id" => 1, "nombre" => "Goma"], ["id" => 2, "nombre" => "Remo"]];
$externo = json_decode('[{"producto":1,"stock":7}]', true);
$stock = array_column($externo, "stock", "producto");
foreach ($local as $p) {
    echo $p["nombre"] . ": " . ($stock[$p["id"]] ?? "sin datos") . "<br>";
}
```

## D · Preguntas tipo examen (5 puntos)

**33.** FitZone tiene sus rutas al aire libre en su base de datos. Un servicio externo da la calidad del aire:

```
Local:    id: 3, ruta: "Montjuïc", codigoZona: "0812"
Externo:  {"zona":"0812","indice":42,"unidad":"ICA","actualizado":"2027-01-10"}
```

- a) ¿Con qué dato las relacionas y qué hay que acordar sobre él?
- b) ¿Qué respuesta combinada devolverías?
- c) ¿Qué haces si no hay datos para esa zona?

**34.** Una tienda pide el coste de envío a un transportista que responde `{"coste": 4.95, "moneda": "EUR"}`, aunque a veces da un error 503 o un JSON sin `coste`.

- a) ¿Qué compruebas antes de sumarlo al pedido?
- b) ¿Qué ve el cliente si no hay respuesta?
- c) ¿Cómo evitas guardar un dato incorrecto?

**35.** Diseña una página que muestre las clases de FitZone (base de datos), el tiempo de hoy (API REST) y la disponibilidad de una sala alquilada (servicio SOAP).

- a) ¿Dónde harías la integración y por qué?
- b) ¿Cómo tratarías los errores de cada fuente?
- c) ¿Cómo evitarías que la página fuera lenta?

**36.** Relaciona este módulo entero: un socio reserva una clase desde la web y ve la previsión del tiempo. Explica qué RA interviene en cada paso.

**37.** Una agencia de viajes tiene sus hoteles en su base de datos y consulta la valoración en un servicio externo:

```
Local:    id: 22, hotel: "Mar Azul", codigoExterno: "H-0045"
Externo:  {"codigo":"H-0045","nota":8.7,"opiniones":320}
```

- a) ¿Con qué dato las relacionas? ¿Por qué no usarías el nombre del hotel?
- b) Escribe el JSON combinado que devolverías.
- c) ¿Qué muestras si el servicio no tiene ese hotel?

**38.** Analiza este código, que combina dos fuentes:

```php
<?php
$local = ["nombre" => "Remo", "precio" => 200.0];
$json = '{"moneda":"USD","cambio":0.9}';
$ext = json_decode($json, true);
$cambio = $ext["cambio"] ?? null;
if (is_numeric($cambio) && $cambio > 0) {
    echo $local["nombre"] . ": " . round($local["precio"] / $cambio, 2) . " " . $ext["moneda"];
} else {
    echo $local["nombre"] . ": " . $local["precio"] . " EUR";
}
```

El campo `cambio` indica cuántos euros vale un dólar.

- a) ¿Qué se muestra?
- b) ¿Qué se mostraría si el JSON llegara vacío (`{}`)?
- c) ¿Por qué se comprueba `$cambio > 0`?

**39.** Una web muestra en su portada datos de tres servicios externos. Cuando uno tarda 20 segundos, tarda toda la página.

- a) ¿Por qué ocurre?
- b) Propón tres soluciones.
- c) ¿Qué ve el usuario mientras tanto con cada una?

**40.** Un programador sube a GitHub este archivo:

```php
<?php
define("CLAVE_MAPAS", "abc123privada");
$url = "https://mapas.ejemplo.test/v1?key=" . CLAVE_MAPAS;
```

- a) ¿Qué problema hay, si el PHP no lo ve el navegador?
- b) ¿Basta con borrar la línea y hacer otro commit?
- c) ¿Cómo debería guardarla?

**41.** Una API del tiempo limita las consultas a 100 al día, y tu web recibe 5.000 visitas.

- a) ¿Qué técnica usarías y cómo funciona?
- b) Sigue este código y explica cuándo se llama a la API:

```php
$archivo = __DIR__ . "/cache/tiempo.json";
if (!file_exists($archivo) || time() - filemtime($archivo) > 1800) {
    $json = pedirTiempo();              // llama a la API; null si falla
    if ($json !== null) {
        file_put_contents($archivo, $json);
    }
}
$datos = file_exists($archivo) ? json_decode(file_get_contents($archivo), true) : null;
```

- c) ¿Qué ocurre si la API falla y ya había una copia?

**42.** Se recibe un catálogo de dos proveedores con formatos distintos:

```php
<?php
$a = json_decode('[{"nombre":"Goma","precio":10}]', true);
$b = simplexml_load_string('<items><item><titulo>Banco</titulo><eur>90.50</eur></item></items>');
$catalogo = [];
foreach ($a as $p) {
    $catalogo[] = ["nombre" => $p["nombre"], "precio" => (float) $p["precio"]];
}
foreach ($b->item as $p) {
    $catalogo[] = ["nombre" => (string) $p->titulo, "precio" => (float) $p->eur];
}
echo json_encode($catalogo);
```

- a) ¿En qué se diferencian las dos fuentes?
- b) ¿Qué se muestra?
- c) ¿Cómo se llama este proceso y qué ventaja tiene para la vista?

**43.** Una tienda recibe el stock de un proveedor y lo guarda directamente:

```php
$d = json_decode($respuesta, true);
$db->exec("UPDATE productos SET stock = " . $d["stock"] . " WHERE id = " . $d["id"]);
```

- a) ¿Qué puede pasar si llega `{"id": "1 OR 1=1", "stock": 0}`?
- b) ¿Qué puede pasar si llega un `stock` de -5?
- c) Escribe la versión segura.

**44.** La integración con un servicio de pagos ha dejado de funcionar y el cliente ve una página en blanco.

- a) Ordena los pasos que seguirías para encontrar el fallo.
- b) ¿Qué debería ver el cliente en lugar de una página en blanco?
- c) El servicio no ha respondido a tiempo. ¿Puedes dar el pago por hecho o por fallido?

## E · Simulacros con la forma del examen (5 puntos cada una)

**45.** **(Simulacro 1 · Pregunta 1)** Una web de casas rurales guarda sus alojamientos en una base de datos local. Un servicio externo informa del estado de las carreteras:

```
Base de datos local:
id: 8, casa: "El Molino", codigoPostal: "05110"

Servicio de tráfico (JSON):
{"cp":"05110","corte":true,"motivo":"nieve"}
```

- a) Explica qué dato usarías para relacionar las fuentes y por qué hay que acordar su tipo y formato.
- b) Describe cómo construirías en el servidor una respuesta combinada sin duplicar datos innecesarios.
- c) Indica cómo debería comportarse la web si no hay información de esa zona.

**46.** **(Simulacro 1 · Pregunta 2)** Una tienda obtiene de un proveedor el peso de cada producto para calcular el envío. El proveedor indica que devuelve un JSON con el campo `peso` numérico, pero a veces responde con un error HTTP o con datos incompletos.

- a) Describe qué comprobarías antes de usar el peso.
- b) Explica qué mostraría la tienda si el proveedor no responde y cómo evitarías guardar un dato inválido.
- c) Indica dónde protegerías la clave de acceso al servicio y por qué.

**47.** **(Simulacro 2 · Pregunta 1)** Un club de lectura guarda sus libros en una base de datos local, y un servicio externo ofrece las portadas:

```
Base de datos local:
id: 31, titulo: "La colmena", isbn: "978-84-376-0494-7"

Servicio de portadas (JSON):
{"isbn13":"9788437604947","portada":"https://img.ejemplo.test/7.jpg","paginas":272}
```

- a) ¿Qué dato relaciona las fuentes? ¿Coinciden tal como están? ¿Qué habría que hacer?
- b) Describe la respuesta combinada.
- c) ¿Qué se muestra si no hay portada?

**48.** **(Simulacro 2 · Pregunta 2)** Una web de viajes consulta el cambio de moneda en un servicio externo que debe devolver `{"cambio": 1.08}`:

```php
<?php
function convertir(float $euros, ?string $json): string {
    $d = json_decode($json ?? "", true);
    $cambio = $d["cambio"] ?? null;
    if (!is_numeric($cambio) || $cambio <= 0) {
        return "Cambio no disponible";
    }
    return $euros * $cambio . " USD";
}
echo convertir(100, '{"cambio": 1.08}') . " | ";
echo convertir(100, '{"error": "limite"}') . " | ";
echo convertir(100, null);
```

- a) Indica qué se muestra y qué comprobaciones se hacen.
- b) ¿Qué comprobación importante falta antes de llamar a la función?
- c) Indica dónde guardarías la clave del servicio.

**49.** **(Simulacro 3 · Pregunta 1)** Una inmobiliaria combina sus pisos con un servicio de transporte público:

```
Base de datos local:
id: 77, direccion: "C/ Mayor 3", barrio: 14

Servicio de transporte (JSON):
[{"barrio_id":14,"linea":"L1"},{"barrio_id":9,"linea":"L4"},{"barrio_id":14,"linea":"L5"}]
```

- a) Explica con qué dato relacionas las fuentes y qué debes comprobar sobre él.
- b) Describe cómo obtendrías todas las líneas del piso y la respuesta combinada.
- c) Indica qué harías si no aparece ninguna línea y si el servicio falla.

**50.** **(Simulacro 3 · Pregunta 2)** Una aplicación de recetas guarda en su base de datos las calorías que recibe de un servicio externo. El proveedor promete un campo `calorias` entero, pero a veces llega vacío, como texto o negativo.

- a) Describe qué comprobarías antes de usar el valor.
- b) Explica cómo evitarías que un dato inválido se guardara y qué vería el usuario.
- c) La clave del servicio está escrita en el JavaScript de la página. ¿Qué problema hay y cómo se corrige?

**51.** **(Simulacro 4 · Pregunta 1)** Un ayuntamiento muestra sus conciertos (base de datos local) con las entradas disponibles de una empresa externa:

```
Base de datos local:
id: 5, concierto: "Jazz en el parque", refEntradas: "JZ-05"

Servicio de entradas (JSON):
{"ref":"JZ-05","libres":0,"precio":12,"empresa":"Tickets SA","telefono":"900000000"}
```

- a) Explica qué dato relaciona las fuentes y por qué no usarías `id`.
- b) Describe la respuesta combinada y qué campos dejarías fuera.
- c) Explica la diferencia entre `"libres": 0` y que falte el campo `libres`.

**52.** **(Simulacro 4 · Pregunta 2)** Una web muestra la cotización de una acción. El servicio externo devuelve `{"valor": 34.2, "hora": "2027-01-15T10:00:00"}`, pero a veces tarda mucho o envía un valor antiguo.

- a) Describe qué comprobarías antes de mostrar el valor.
- b) Explica qué haría la web si el servicio tarda demasiado, y cómo usarías una caché sin engañar al usuario.
- c) Indica dónde guardarías la clave privada y qué harías si se publicara por error.
