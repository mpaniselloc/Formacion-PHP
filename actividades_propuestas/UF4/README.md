# Actividades propuestas · UF4 (JSON y servicios web)

Actividades para practicar lo de **NF4**. El archivo `planes.json` ya está hecho (son los datos).

## Actividad 1 · De array a JSON
En `actividad1.php`, crea un array asociativo con los datos de un socio (nombre, edad, plan, y un array de días de entreno) y muéstralo como JSON con `json_encode` (usa `JSON_PRETTY_PRINT` y `JSON_UNESCAPED_UNICODE`, dentro de un `<pre>`).

## Actividad 2 · Leer un JSON
En `actividad2.php`, lee `planes.json` con `file_get_contents` + `json_decode(..., true)` y muestra los planes en una tabla (nombre, precio, y las actividades incluidas separadas por comas).

## Actividad 3 · Un servicio REST sencillo
`servicio_planes.php` devuelve `planes.json` como respuesta JSON (con la cabecera `Content-Type: application/json`). Si recibe `?nombre=premium`, devuelve **solo ese plan**; si no existe, devuelve `{"error": "Plan no encontrado"}` con el código **404** (`http_response_code(404)`).

## Actividad 4 · Cliente del servicio REST
`cliente_planes.php` tiene un formulario con el nombre de un plan. Al enviarlo, llama a `servicio_planes.php?nombre=...` con `file_get_contents` (URL completa de localhost), decodifica el JSON y muestra el plan o el mensaje de error.

## Actividad 5 · Cliente SOAP
En `actividad5.php`, con `SoapClient`, usa el servicio público de información de países:
`http://webservices.oorsprong.org/websamples.countryinfo/CountryInfoService.wso?WSDL`
- Llama a `CapitalCity(['sCountryISOCode' => 'ES'])` y muestra la capital de España.
- Haz un formulario con un código ISO de país (`FR`, `IT`, `PT`…) que muestre su capital.
- Mete las llamadas en un `try / catch` y muestra el error si el servicio falla.
