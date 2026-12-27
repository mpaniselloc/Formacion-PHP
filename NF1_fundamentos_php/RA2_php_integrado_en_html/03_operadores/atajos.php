<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Atajos</title>
</head>

<body>
  <?php
  // Asistencia al gymnasio
  $asistencia = 0;

  // El socio va al gimnasion 3 veces, lo haremos sumando de 1 en 1
  $asistencia++;
  $asistencia++;
  $asistencia++;

  // Mostrar la asistencia actual de este mes

  echo "<p> El socio ha asistido este mes " . $asistencia . " veces</p>";

  // Creamos la variable actividades y vamos concatenando con .= distintos valores
  $actividades = "Spinning";
  $actividades .= ", Yoga"; // Usamos " , " para que quede separado
  $actividades .= ", Pilates";

  echo "<p>Actividades realizadas: " . $actividades . "</p>";

  ?>

</body>

</html>