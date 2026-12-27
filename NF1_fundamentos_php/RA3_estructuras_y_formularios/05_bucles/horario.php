<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Horario</title>
</head>

<body>

  <?php
  // El gimnasio abre de 8 a 21, pero cierra de 14 a 15 para comer

  $disponibles = 0;                        // contador: ANTES del bucle, a 0

  echo "<select name='hora'>";             // sale UNA vez

  for ($h = 8; $h <= 21; $h++) {
    if ($h == 14 || $h == 15) {
      continue;                        // salta esta hora y pasa a la siguiente
    }

    $texto = ($h < 10 ? "0" . $h : $h) . ":00";   // 8 → "08:00", 16 → "16:00"
    echo "<option value='$h'>$texto</option>";     // sale UNA vez POR VUELTA
    $disponibles++;                      // solo llega aquí si NO ha saltado
  }

  echo "</select>";                        // sale UNA vez

  echo "<p>Horas disponibles: $disponibles</p>";
  ?>

</body>

</html>