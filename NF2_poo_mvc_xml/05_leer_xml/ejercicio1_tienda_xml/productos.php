<?php

$xml = simplexml_load_file("productos.xml");


if ($xml === false) {
  echo "<p> No se ha podido cargar los productos</p>";
} else {
  echo "<table border='1'>";
  echo "<tr><th>Id</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Promocion</th></tr>";

  $totalProductos = 0;
  $enPromocion = 0;

  foreach ($xml->producto as $producto) {
    $totalProductos++;
    echo "<tr>";
    //Mostamos el id, tiene que ir con [] porque es un atributo
    echo "<td>" . $producto["id"] . "</td>";
    echo "<td>" . htmlspecialchars($producto->nombre) . "</td>";
    echo "<td>" . htmlspecialchars($producto->categoria) . "</td>";
    echo "<td>" . number_format((float) $producto->precio, 2, ",", ".") . " €</td>";
    // Mostramos la promocion
    if ((string) $producto->promocion === "si") { // Convertimos el valor a string para asegurar
      $rebajado = (float) $producto->precio * 0.70; // Aplicamos un 30% de descuento. Añadimos el float para que haga la operacion
      echo "<td> -30 % " . number_format($rebajado, 2, ",", ".") . " €</td>";
      $enPromocion++;
    } else {
      echo "<td>Sin oferta</td>";
    }
    echo "</tr>";
  }
  echo "</table>";

  echo "El total de los productos en nuestro catalago es de " . $totalProductos . " y los productos en promocion es de " . $enPromocion;
}


//EXPERIMENTOS!!!!!!

//a) Comparar la promoción SIN (string): $producto->promocion === "si"
// Respuesta: no sale ningún producto en promoción. Los 8 salen "Sin oferta"
// y el total dice "en promoción 0", aunque en el XML hay 3 con "si". No da
// ningún error: simplemente la comparación es siempre false. Lo que devuelve
// $producto->promocion es un OBJETO (SimpleXMLElement), no un texto, y ===
// exige el mismo tipo: un objeto nunca es === a un string. Con (string)
// delante se convierte en el texto "si" y la comparación funciona.

//b) Cambiar el nombre del archivo por uno que no existe (productoss.xml)
// Respuesta: sale
//   Warning: simplexml_load_file(): I/O warning : failed to load external
//   entity "productoss.xml"
// y después nuestro mensaje "No se ha podido cargar los productos".
// simplexml_load_file devuelve false cuando no puede leer el archivo, y
// nuestro if ($xml === false) lo detecta, así que la página no se rompe:
// no se intenta recorrer nada.

//c) Borrar un </nombre> del XML
// Respuesta: el XML queda MAL FORMADO y sale:
//   Warning: simplexml_load_file(): parser error : Opening and ending tag
//   mismatch: nombre line 4 and producto
// (y otros avisos que señalan dónde está el fallo). Además devuelve false,
// así que también sale "No se ha podido cargar los productos". Basta con UNA
// etiqueta sin cerrar para que no se pueda leer NADA del archivo: SimpleXML
// no lee "lo que puede", rechaza el archivo entero. El aviso dice la línea
// (line 4) donde se abrió la etiqueta que no se cerró.

//d) Escribir $xml->productos->producto en el foreach
// Respuesta: sale la cabecera de la tabla vacía y
//   Warning: foreach() argument must be of type array|object, null given
// y el total dice 0 productos. $xml YA ES el elemento raíz <productos>, así
// que $xml->productos busca un <productos> DENTRO de <productos>, que no
// existe. Hay que empezar desde dentro de la raíz: $xml->producto.

//PREGUNTAS!!!!!!

//1) ¿Qué diferencia hay entre $producto->nombre y $producto["id"]?
// Respuesta: nombre es un ELEMENTO hijo (<nombre>...</nombre>, una etiqueta
// dentro de <producto>), y los elementos se leen con la flecha ->. id es un
// ATRIBUTO (id="1", escrito dentro de la propia etiqueta <producto id="1">),
// y los atributos se leen con corchetes, como si fuera un array.

//2) ¿Por qué hace falta (string) para comparar, si con echo se ve bien?
// Respuesta: porque SimpleXML no devuelve textos, devuelve objetos
// (SimpleXMLElement). echo convierte el objeto en texto automáticamente, por
// eso se ve "si". Pero === compara también el TIPO, y un objeto nunca es
// igual a un string (experimento a: 0 en promoción). Con (string) lo
// convertimos en texto antes de comparar. Por lo mismo usamos (float) para
// number_format y para multiplicar el precio.

//3) En una aplicación MVC, ¿en qué parte iría la lectura del XML? ¿Por qué?
// Respuesta: en el MODELO, porque el modelo es el que se encarga de los DATOS:
// de dónde salen y cómo se entregan. El modelo leería el XML y crearía un
// objeto Producto por cada <producto>. Así el controlador y la vista no saben
// que los datos vienen de un XML: si mañana vienen de una base de datos, solo
// cambia el modelo. Es justo lo que haremos en el ejercicio 2.
