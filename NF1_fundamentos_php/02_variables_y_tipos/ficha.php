<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ficha socio</title>
</head>

<body>
  <?php

  // Declaracion de variables
  // String
  $nombre = "Marc";
  var_dump($nombre);
  // int
  $edad = 35;
  var_dump($edad);
  // float
  $cuotaMensual = 19.90;
  var_dump($cuotaMensual);
  // boolean
  $cuotaPagada = true; // CamelCase
  var_dump($cuotaPagada);
  // null
  $segundoTelefono = null;
  var_dump($segundoTelefono);

  echo "<br>";
  echo "El socio $nombre tiene $edad años";


  /* Recordatorio
Si ponemos por ejemplo en edad comillas dobles, cambiaremos su valor a String
Las comillas dobles cambian todo a texto */


  ?>
</body>

</html>