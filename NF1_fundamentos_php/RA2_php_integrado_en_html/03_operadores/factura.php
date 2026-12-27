<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Factura</title>
</head>

<body>
  <?php
  // nombre del socio
  $socio = "Marc";
  //precio batido
  $precioBatido = 3.50;
  //cantidad
  $cantidad = 4;

  // Calculamos el total, precio por cantidad
  $total = $precioBatido * $cantidad;

  //Mostramos con concatenacion
  echo "<p>" . $socio . " ha comprado " . $cantidad . " batidos. Total: " . $total . "€</p>";

  // El socio tiene un descuento de 2 euros, envez de crear una variable de descuento usaremos operadores  de asignacion
  $total -= 2;
  echo "<p>" . $socio . " tiene un descuento de 2 euros. Total: " . $total . "€</p>";

  // Esto es un BONUS, mostrar si la cantidad es par o impar

  if ($cantidad % 2 == 0) {
    echo "<p>La cantidad comprada es par!</p>";
  } else {
    echo "<p>La cantidad comprada es impar</p>";
  }

  ?>

</body>

</html>