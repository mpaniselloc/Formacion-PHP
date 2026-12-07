<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscripciones</title>
</head>

<body>

  <?php

  //Creamos una variable con texto
  $texto = "Yoga,Spinning,Pilates,Crossfit";
  // La funcion explode divide un string y crea un array segun el separador seleccionado, en este caso la coma ","
  $actividades = explode(",", $texto);

  // Comprobamos si ofrecemos Pilates y Zumba y mostraremos un mensaje (Usaremos ternario)
  echo "<p>" . (in_array("Pilates", $actividades) ? "Si tenemos Pilates " : "No tenemos Pilates") . "</p>";
  echo "<p>" . (in_array("Zumba", $actividades) ? "Si tenemos Zumba" : "No hay Zumba") . "</p>";

  // Ordenamos el array y luego lo mostraremos con un pre
  echo "<hr>";
  //Ordenamos
  sort($actividades);
  //Lo mostramos
  echo "<pre>";
  print_r($actividades);
  echo "</pre>";

  // Ahora mostraremos en una sola linea usando el implode (LO contrario a explode) separado con |
  echo "<p>Actividades disponibles: " . implode(" | ", $actividades) . "</p>";

  //Copiamos el array de los pesos utilizado en la actividad anterior y calcularemos el total y el maximo.
  echo "<hr>";
  $pesos = [60, 65, 70, 62.5, 75];

  //Calculamos el total
  $totalPesos = array_sum($pesos);
  echo "<p> El total de pesos es: " . $totalPesos . " </p>";
  //Calculamos el maximo
  $maxPesos = max($pesos);
  echo "<p> El peso maximo es: " . $maxPesos . "</p>";


  // Que devuelve un in array si miramos pilates en minisculas?
  echo "<p>" . (in_array("pilates", $actividades) ? "Si tenemos Pilates " : "No tenemos Pilates") . "</p>"; // Devuelve False, porque las mayusculas tambien importan.

  // Que pasaria si hacemos un actividades = sort ($actividades)?
  echo "<hr>";

  $actividades = sort($actividades);

  var_dump($actividades);
  //Devuelve un boolean, porque sort no devuelve el array ordenado, sino que lo ordena y devuelve TRUE o FALSE.



  ?>

</body>

</html>