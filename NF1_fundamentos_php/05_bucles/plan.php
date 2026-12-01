<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Plan</title>
</head>

<body>

  <?php

  echo "<h2> Plan For con ternario </h2>";

  for ($i = 1; $i <= 7; $i++) {
    echo "<p> Dia " . $i . ": " . ($i % 2 == 0 ? "Pierna" : "Brazos") . "</p>";
  }

  echo "<hr>";

  echo "<h2>Plan For con If/Else</h2>";

  for ($i = 1; $i <= 7; $i++) {
    if ($i % 2 == 0) {
      echo "<p> Dia " . $i . ": Pierna</p>";
    } else {
      echo "<p> Dia " . $i . ": Brazos</p>";
    }
  }

  echo "<hr>";


  echo "<h2> Plan con While IF/ELSE</h2>";

  $x = 1;

  while ($x <= 7) {
    if ($x % 2 == 0) {
      echo "<p> Dia " . $x . ": Pierna</p>";
    } else {
      echo "<p> Dia " . $x . ": Brazos</p>";
    }
    $x++;
  }

  echo "<hr>";

  echo "<h2>Plan con While ternario</h2>";

  $y = 1;
  while ($y <= 7) {
    echo "<p> Dia " . $y . ": " . ($y % 2 == 0 ? "Pierna" : "Brazos") . "</p>";
    $y++;
  }




  ?>




</body>

</html>