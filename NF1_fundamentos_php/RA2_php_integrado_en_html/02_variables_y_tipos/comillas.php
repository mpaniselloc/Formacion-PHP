<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Comillas</title>
</head>

<body>

  <?php
  // primer valor de la variable
  $actividad = "Spinning";
  // Y lo mostramos, aquí se leen las variables y con comillas dobles
  echo "<p> Hoy toca $actividad </p>";

  // Con comillas simples mostramos el texto tal cual esta escrito
  echo '<p> Hoy toca $actividad </p>';


  // Cambiamos el valor de la variable sin necesidad de crear una nueva
  $actividad = "Yoga";
  // Y lo mostramos con el cambio
  echo "<p> Hoy toca $actividad </p>";




  ?>

</body>

</html>