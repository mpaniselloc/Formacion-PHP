<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clases Array</title>
</head>

<body>

  <?php
  // Creamos un array con 4 clases
  $clases = ["Spinning", "Yoga", "Pilates", "Crossfit"];

  echo "<p> La primera clase es " . $clases[0] . "</p>";
  echo "<p> La ultima clase es " . $clases[count($clases) - 1] . "</p>";
  echo "<p> En nuestro gimnasio tenemos un total de " . count($clases) . " clases diferentes</p>";

  // Añadimos Zumba al final del array y luego cambiamos Yoga por Body Pump usando la posicion que tenia Yoga

  $clases[] = "Zumba"; // Se añade en ultima posicion
  $clases[1] = "Body Pump"; //Como sabemos la posicion lo cambiamos, si no superieramos la posicion habria que recorrer el array hasta encontrar la posicion de "Yoga";

  // //Cambiamos Yoga por Body Pump con un For each
  // foreach ($clases as $index => $clase) {
  //   if ($clase === "Yoga") {
  //     $clases[$index] = "Body Pump";
  //   }
  // }

  // Usamos un pre para ver el array y los indices de cada clase
  echo "<pre>";
  print_r($clases);
  echo "</pre>";
  ?>

  <ul>
    <?php
    foreach ($clases as $clase) {
      echo "<li>" . $clase . "</li>";
    }
    ?>
  </ul>


</body>

</html>