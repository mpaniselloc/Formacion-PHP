<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cuenta Atras</title>
</head>

<body>

  <?php
  // cuenta atras con while!!!!

  echo "<h2>While:</h2>";

  $segundos = 10;
  $texto = "";

  while ($segundos > 0) {          // mientras queden segundos (10, 9, ... 1)
    $texto .= $segundos . " · ";  // el acumulador se llena DENTRO
    $segundos--;                  // bajamos 1 → nos acercamos a hacerla false
  }

  $texto .= "¡YA!";
  echo "<p>$texto</p>";            // y se muestra FUERA, una sola vez

  echo "<hr>";

  // Cuenta atras con do while!!!! (empezando en 0)
  // Entra SIN preguntar: da 1 vuelta aunque 0 > 0 sea false
  echo "<h2>Do While (empieza en 0):</h2>";
  $texto = "";
  $segundos = 0;

  do {
    $texto .= $segundos . " · ";
    $segundos--;
  } while ($segundos > 0);   // pregunta DESPUÉS: -1 > 0 → false → sale

  $texto .= "¡YA!";
  echo "<p>$texto</p>";      // 0 · ¡YA!

  echo "<hr>";

  // Cuenta atras con while!!!! (empezando en 0)
  // Pregunta ANTES: 0 > 0 es false → 0 vueltas
  echo "<h2>While (empieza en 0):</h2>";
  $texto = "";
  $segundos = 0;

  while ($segundos > 0) {
    $texto .= $segundos . " · ";
    $segundos--;
  }

  $texto .= "¡YA!";
  echo "<p>$texto</p>";      // ¡YA!



  ?>

</body>

</html>