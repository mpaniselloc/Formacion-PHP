<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acceso</title>
</head>

<body>

  <?php

  $edad = 65;
  $cuotaPagada = true;
  $sancionado = false;

  //Puede entrar si tiene la cuota pagada y no esta sancionado
  $puedeEntrar = $cuotaPagada && !$sancionado;
  var_dump($puedeEntrar);

  // Tiene descuento si es joven (de 15 a 20, ambos incluidos) o senior (más de 60)
  $tieneDescuento = ($edad >= 15 && $edad <= 20) || $edad > 60;
  var_dump($tieneDescuento);


  ?>
</body>

</html>