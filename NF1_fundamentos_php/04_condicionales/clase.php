<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clase</title>
</head>

<body>

  <?php

  $dia = "miercoles";

  switch ($dia) {
    case "lunes":
    case "miercoles":
      echo "<p> Spinning </p>";
      break;
    case "martes":
      echo "<p> Yoga </p>";
      break;
    case "jueves":
      echo "<p> Pilates </p>";
      break;
    case "viernes":
      echo "<p> Zumba </p>";
      break;
    default:
      echo "<p> Gimnasio Cerrado </p>";
      break;
  }

  ?>

</body>

</html>