<?php
// SIN <!DOCTYPE>, <html>, <head> ni <body>: todo eso ya viene en la cabecera

// Funciones (imprescindibles y una sola vez → require_once)
require_once "includes/funciones.php";

// 1º la variable que usa la cabecera (ANTES del include)
$titulo = "Clases";

// 2º la cabecera
include_once "includes/cabecera.php";

// 3º el contenido propio de esta página
echo "<h2> Estas son nuestras clases!!</h2>";

$clases = [
  ["nombre" => "Yoga", "precio" => 50],
  ["nombre" => "Zumba", "precio" => 25],
  ["nombre" => "Pilates", "precio" => 100],
];

foreach ($clases as $clase) {
  echo "<p>Clase: " . $clase["nombre"] . " · Precio: " . formatearPrecio($clase["precio"]) . "</p>";
}

// 4º el pie (cierra </body> y </html>)
include_once "includes/pie.php";
