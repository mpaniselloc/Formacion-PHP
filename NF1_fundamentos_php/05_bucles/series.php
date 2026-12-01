<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Series</title>
</head>

<body>

  <?php
  $serie = 1;
  $totalSeries = 4;
  $repeticiones = 12;

  $totalRepeticiones = 0;

  while ($serie <= $totalSeries) {
    echo "<p> Serie " . $serie . " de " . $totalSeries . " completadas</p>";
    $totalRepeticiones += $repeticiones;
    $serie++;
  }

  echo "<p> Ejercicio completado!! Has hecho " . $totalRepeticiones . " repeticiones</p>";
  // Aqui ahora serie vale 5 por lo que no entraria en el bucle, esto es simplemente para que se vea que equivale ahora la variable serie
  var_dump($serie);

  ?>

</body>

</html>