<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perfil</title>
</head>

<body>
  <?php
  $nombre = "Marc";
  $apodo = null;
  // $telefono NO se crea a propósito

  // El ?? va entre paréntesis para que se aplique SOLO a la variable
  echo "<p>" . ($nombre ?? "Anónimo") . "</p>";
  echo "<p>" . ($apodo ?? "Sin apodo") . "</p>";
  echo "<p>" . ($telefono ?? "Sin teléfono") . "</p>";

  // Experimento: usar una variable que no existe SIN ??
  echo $telefono;
  echo "<p>¿Sigue la página después del Warning?</p>";
  ?>

</body>

</html>