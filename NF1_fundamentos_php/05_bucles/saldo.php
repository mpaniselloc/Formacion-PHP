<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Saldo</title>
</head>

<body>

  <?php
  //Un socio tiene 100€ de saldo en su tarjeta y quiere reservar hasta 10 clases de 15€ cada una.

  $saldo = 100;
  $precioClase = 15;
  //Contador de reservas de clase
  $reservas = 0;

  for ($i = 1; $i <= 10; $i++) {
    if ($saldo >= $precioClase) {
      $saldo -= $precioClase;
      echo "<p> Clase " . $i . ": Reservada. Te quedan " . $saldo . "€</p>";
      $reservas++;
    } else {
      echo "<p>Clase " . $i . ": saldo insuficiente, te quedan " . $saldo . "€</p>";
      // Cuando no se cumple la condicion if, salimos con el break.
      break;
    }
  }
  echo "<p> Has reservado " . $reservas . " clases</p>";
  ?>

</body>

</html>