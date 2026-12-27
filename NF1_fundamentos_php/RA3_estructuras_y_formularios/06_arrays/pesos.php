<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesos</title>
</head>

<body>

  <?php

  $pesos = [60, 65, 70, 62.5, 75];
  $dia = 1;
  $totalKilos = 0;
  $diasDe70 = 0;
  //Nos aseguramos de que el maximo peso sea el primer peso del array
  $maximoPeso = $pesos[0];

  //Recorremos el array y lo mostramos por dias

  foreach ($pesos as $peso) {
    echo "<p> Dia " . $dia . ": " . $peso . "kg</p>";
    $dia++;
    $totalKilos += $peso;

    if ($peso >= 70) {
      $diasDe70++;
    }
  }

  echo "<p> En total has levantado " . $totalKilos . "kg</p>";
  echo "<p> Has levantado 70kg o más " . $diasDe70 . " días</p>";
  echo "<p> La media de peso es " . ($totalKilos / count($pesos)) . "kg </p>";


  // Encontrar el maximo peso
  foreach ($pesos as $peso) {
    if ($peso > $maximoPeso) {
      $maximoPeso = $peso;
    }
  }

  echo "<p> El maximo peso que has levasntado es " . $maximoPeso . "kg </p>";



  ?>

</body>

</html>