<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Avisos</title>
</head>

<body>

  <?php
  // Cuando un socio para la tarjeta, le muestra avisos, creamos las variables necesarias

  $cuotaPagada = false;
  $asistencias = 0;
  $edad = 65;


  /* Avisos que pueden salir:

  1. Si no tiene la cuota pagada -> "Tienes la cuota pendiente"
  2. Si sus asistencias son 0 -> "Este mes no has venido, te esperamos!"
  3. Si tiene mas de 60 años -> "Recuerda que tienes un descuento senior"

  */

  if (!$cuotaPagada) { // $cuotaPagada ya es bool: ! = "no pagada"
    echo "<p> Tienes la cuota pendiente </p>";
  }

  if ($asistencias == 0) {
    echo "<p> Este mes no has venido, te esperamos! </p>";
  }

  if ($edad > 60) {
    echo "<p> Recuerda que tienes un descuento senior </p>";
  }

  echo "<hr>";


  // Si convertimos esto mismo en una cadena de if/ else if: Solo aparecera la primera condicion que se cumpla, el resto del bloque no se lee!!!.

  if (!$cuotaPagada) { // $cuotaPagada ya es bool: ! = "no pagada"
    echo "<p> Tienes la cuota pendiente </p>";
  } else if ($asistencias == 0) {
    echo "<p> Este mes no has venido, te esperamos! </p>";
  } else if ($edad > 60) {
    echo "<p> Recuerda que tienes un descuento senior </p>";
  }





  ?>

</body>

</html>