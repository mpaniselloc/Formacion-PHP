<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ahorro</title>
</head>

<body>

  <?php

  $cuotaAnual = 300;
  $ahorroMensual = 45;
  $ahorrado = 0;
  $meses = 0;

  // Mientras lo ahorrado sea menor que la cuota anual entrará en el bucle
  while ($ahorrado < $cuotaAnual) {
    $ahorrado += $ahorroMensual;
    $meses++;

    echo "<p>Mes " . $meses . ": llevas " . $ahorrado . "€</p>";
  }

  echo "<p> Necesitas " . $meses . " meses. Te sobran " . ($ahorrado - $cuotaAnual) . "€</p>";


  ?>

</body>

</html>