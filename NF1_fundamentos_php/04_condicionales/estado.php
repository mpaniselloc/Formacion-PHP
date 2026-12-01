<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Estado</title>
</head>

<body>

  <?php
  $cuotaPagada = true;
  $asistencias = 1;

  //Operador ternario
  $estado = ($cuotaPagada) ? "Al dia" : "Pendiente";

  echo "<p>Estado de la cuota: " . $estado . "</p>";

  echo "<p>Has venido " . $asistencias . ($asistencias === 1 ? " vez" : " veces") . " este mes</p>";

  ?>

</body>

</html>