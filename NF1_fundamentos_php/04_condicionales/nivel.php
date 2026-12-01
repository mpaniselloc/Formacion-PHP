<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nivel</title>
</head>

<body>

  <?php

  $asistencias = 0;

  if ($asistencias == 0) {
    echo "<p> Inactivo </p>";
  } else if ($asistencias >= 1 && $asistencias <= 7) {
    echo "<p> Ocasional </p>";
  } else if ($asistencias >= 8 && $asistencias <= 15) {
    echo "<p> Habitual </p>";
  } else {
    echo "<p> Fanatico </p>";
  }



  // Reto: intenta que ninguna condición lleve &&. Recuerda lo que acabas de ver: si PHP llega a un elseif, ya sabe que lo de arriba fue false.

  if ($asistencias == 0) {
    echo "<p> Inactivo </p>";
  } else if ($asistencias <= 7) {
    echo "<p> Ocasional </p>";
  } else if ($asistencias <= 15) {
    echo "<p> Habitual </p>";
  } else {
    echo "<p> Fanatico </p>";
  }

  ?>

</body>

</html>