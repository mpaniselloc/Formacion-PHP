<?php
session_start();


?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Otra Pagina</title>
</head>

<body>

  <h1>Otra Pagina</h1>

  <?php

  if (isset($_SESSION["visitas"])) {
    echo "<p> EN contador.php llevas " . $_SESSION["visitas"] . " visitas </p>";
  } else {
    echo "<p> No has visitado contador.php </p>";
  }
  ?>

  <p><a href="contador.php">Volver a contador.php</a></p>

</body>

</html>