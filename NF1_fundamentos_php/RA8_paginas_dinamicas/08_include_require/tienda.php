<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tienda</title>
</head>

<body>


  <?php

  // Incluimos el archivo de funciones
  require_once("includes/funciones.php");


  //Creamos una array con 3 productos de gimnasio (nombre y precio) y muestra cada uno con su precio con IVA formateado

  $productos = [
    ["nombre" => "Barra de pesas", "precio" => 50],
    ["nombre" => "Mancuernas", "precio" => 25],
    ["nombre" => "Banco de abdominales", "precio" => 100],
  ];

  foreach ($productos as $producto) {
    $precioFinal = calcularTotal($producto["precio"]);
    echo "Producto: " . $producto["nombre"] . "<br>";
    echo "Precio: " . formatearPrecio($producto["precio"]) . "<br>";
    echo "Precio con IVA: " . formatearPrecio($precioFinal) . "<br><br>";
  }


  ?>

</body>

</html>