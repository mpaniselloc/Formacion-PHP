<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Operadores de comparación</title>
</head>

<body>
  <?php

  $edad = 17;
  $edadTexto = "17";

  var_dump($edad == $edadTexto); // True, mira el valor solo, no el tipo
  var_dump($edad === $edadTexto); // False, distinto tipo (int y string)
  var_dump($edad != $edadTexto); // False, son iguales
  var_dump($edad !== $edadTexto); // True, son distinto tipo
  var_dump($edad >= 18); // False, 17 no es mayor que 18
  var_dump($edad >= 15 && $edad <= 20); // True, edad es mayor que 15 y menor o igual que 20
  var_dump($edad < 15 || $edad > 60);  // False, no es menor de 15 ni mayor de 60
  var_dump(!($edad >= 18)); //True, no es mayor ni igual a 18

  ?>

</body>

</html>